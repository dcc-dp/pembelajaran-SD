<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Langganan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Throwable;

class MidtransController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Membuat Snap Token berdasarkan pembayaran.
     */
    public function createTransaction(Request $request)
    {
        $request->validate([
            'pembayaran_id' => ['required', 'integer', 'exists:pembayaran,id'],
        ]);

        $pembayaran = Pembayaran::with('langganan.paketLangganan')
            ->findOrFail($request->pembayaran_id);

        if ($pembayaran->status !== Pembayaran::STATUS_MENUNGGU) {
            return response()->json([
                'message' => 'Pembayaran tidak dapat diproses.',
            ], 422);
        }

        if (! $pembayaran->langganan ||
            $pembayaran->langganan->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        if ($pembayaran->snap_token) {
            return response()->json([
                'success' => true,
                'snap_token' => $pembayaran->snap_token,
            ]);
        }

        try {
            $paket = $pembayaran->langganan->paketLangganan;

            $params = [
                'transaction_details' => [
                    'order_id' => $pembayaran->order_id,
                    'gross_amount' => (int) round((float) $pembayaran->jumlah),
                ],
                'item_details' => [
                    [
                        'id' => (string) $paket->id,
                        'price' => (int) round((float) $pembayaran->jumlah),
                        'quantity' => 1,
                        'name' => $paket->nama,
                    ],
                ],
                'customer_details' => [
                    'first_name' => $pembayaran->langganan->user->nama,
                    'email' => $pembayaran->langganan->user->email,
                ],
            ];

            $token = Snap::getSnapToken($params);

            $pembayaran->update([
                'snap_token' => $token,
            ]);

            return response()->json([
                'success' => true,
                'snap_token' => $token,
            ]);

        } catch (Throwable $e) {
            Log::error('Gagal membuat Snap Token', [
                'pembayaran_id' => $pembayaran->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal membuat pembayaran.',
            ], 500);
        }
    }

    /**
     * Menerima notifikasi pembayaran dari Midtrans.
     */
    public function notification(Request $request)
    {
        try {
            $notification = new Notification();

            $orderId = $notification->order_id;
            $statusCode = $notification->status_code;
            $grossAmount = $notification->gross_amount;
            $signatureKey = $notification->signature_key;

            // Verifikasi signature secara manual.
            $expectedSignature = hash(
                'sha512',
                $orderId . $statusCode . $grossAmount . config('services.midtrans.server_key')
            );

            if (! hash_equals($expectedSignature, $signatureKey)) {
                Log::warning('Signature Midtrans tidak valid.', [
                    'order_id' => $orderId,
                ]);

                return response()->json([
                    'message' => 'Signature tidak valid.',
                ], 403);
            }

            $pembayaran = Pembayaran::where('order_id', $orderId)
                ->firstOrFail();

            if ((float) $grossAmount !== (float) $pembayaran->jumlah) {
                return response()->json([
                    'message' => 'Nominal transaksi tidak sesuai.',
                ], 422);
            }

            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status ?? null;

            DB::transaction(function () use (
                $pembayaran,
                $notification,
                $transactionStatus,
                $fraudStatus
            ) {
                $pembayaran = Pembayaran::whereKey($pembayaran->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pembayaran->status === Pembayaran::STATUS_BERHASIL) {
                    return;
                }

                if (
                    $transactionStatus === 'settlement' ||
                    ($transactionStatus === 'capture' && $fraudStatus === 'accept')
                ) {
                    $pembayaran->update([
                        'status' => Pembayaran::STATUS_BERHASIL,
                        'transaction_id' => $notification->transaction_id,
                        'payment_type' => $notification->payment_type,
                        'paid_at' => now(),
                    ]);

                    $langganan = $pembayaran->langganan;

                    if ($langganan) {
                        $langganan->update([
                            'status' => Langganan::STATUS_AKTIF,
                        ]);
                    }

                } elseif (in_array($transactionStatus, [
                    'deny',
                    'cancel',
                    'expire',
                    'failure',
                ], true)) {
                    $pembayaran->update([
                        'status' => Pembayaran::STATUS_GAGAL,
                        'transaction_id' => $notification->transaction_id,
                        'payment_type' => $notification->payment_type,
                    ]);

                    $langganan = $pembayaran->langganan;

                    if ($langganan) {
                        $langganan->update([
                            'status' => Langganan::STATUS_DIBATALKAN,
                        ]);
                    }
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Notifikasi berhasil diproses.',
            ]);

        } catch (Throwable $e) {
            Log::error('Webhook Midtrans Error', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal memproses notifikasi.',
            ], 500);
        }
    }
}
