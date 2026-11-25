<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Langganan;
use App\Models\PaketLangganan;
use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Throwable;

class LanggananController extends Controller
{
    /**
     * Menampilkan halaman Langganan Saya.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $paketSemester1 = PaketLangganan::getPaketSemester1();
        $paketSemester2 = PaketLangganan::getPaketSemester2();
        $semuaPaket = PaketLangganan::aktif()->with('semester')->get();

        $activeSubSemesterIds = $user->getActiveSubscribedSemesterIds();

        $activeSubSem1 = $paketSemester1
            ? $user->getActiveSubscription($paketSemester1->semester_id)
            : null;

        $activeSubSem2 = $paketSemester2
            ? $user->getActiveSubscription($paketSemester2->semester_id)
            : null;

        $latestEndSem1 = $paketSemester1
            ? $user->getLatestSubscriptionEndDate($paketSemester1->semester_id)
            : null;

        $latestEndSem2 = $paketSemester2
            ? $user->getLatestSubscriptionEndDate($paketSemester2->semester_id)
            : null;

        $riwayatLangganan = Langganan::with([
                'paketLangganan.semester',
                'pembayarans',
            ])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('guru.langganan.index', compact(
            'user',
            'paketSemester1',
            'paketSemester2',
            'semuaPaket',
            'activeSubSemesterIds',
            'activeSubSem1',
            'activeSubSem2',
            'latestEndSem1',
            'latestEndSem2',
            'riwayatLangganan'
        ));
    }

    /**
     * Membuat transaksi paket langganan melalui Midtrans.
     */
    public function store(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'paket_langganan_id' => [
                'required',
                'integer',
                'exists:paket_langganans,id',
            ],
        ], [
            'paket_langganan_id.required' =>
                'Silakan pilih paket langganan terlebih dahulu.',
        ]);

        $paket = PaketLangganan::aktif()
            ->with('semester')
            ->findOrFail($request->paket_langganan_id);

        // Periksa aturan perpanjangan H-7.
        if (! $user->canRenewSemester($paket->semester_id)) {
            $sisaHari = $user->getSisaHariSemester($paket->semester_id);

            return redirect()
                ->route('guru.langganan.index')
                ->with(
                    'error',
                    "Paket {$paket->nama} masih aktif ({$sisaHari} hari tersisa). "
                    . 'Perpanjangan hanya dapat dilakukan mulai H-7.'
                );
        }

        // Nominal harus berasal dari database.
        $jumlah = (int) round((float) $paket->harga);

        if ($jumlah < 1) {
            return redirect()
                ->route('guru.langganan.index')
                ->with('error', 'Harga paket tidak valid.');
        }

        // Konfigurasi Midtrans Sandbox.
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // Cegah pembuatan transaksi ganda untuk paket yang sama.
        $pendingPayment = Pembayaran::where(
                'status',
                Pembayaran::STATUS_MENUNGGU
            )
            ->whereHas('langganan', function ($query) use ($user, $paket) {
                $query->where('user_id', $user->id)
                    ->where('paket_langganan_id', $paket->id);
            })
            ->latest()
            ->first();

        if ($pendingPayment && $pendingPayment->snap_token) {
            return view('guru.langganan.checkout', [
                'pembayaran' => $pendingPayment,
                'paket' => $paket,
                'snapToken' => $pendingPayment->snap_token,
                'clientKey' => config('services.midtrans.client_key'),
            ]);
        }

        // Hitung periode langganan.
        $latestEndDate = $user->getLatestSubscriptionEndDate(
            $paket->semester_id
        );

        if ($latestEndDate && $latestEndDate->gte(Carbon::today())) {
            $tanggalMulai = $latestEndDate->copy()->addDay();
        } else {
            $tanggalMulai = Carbon::today();
        }

        $tanggalBerakhir = $tanggalMulai->copy()
            ->addMonths($paket->durasi_bulan ?? 12);

        $orderId = 'SDLC-' . $user->id . '-' . Str::uuid();

        try {
            // Buat data langganan dan pembayaran.
            $pembayaran = DB::transaction(function () use (
                $user,
                $paket,
                $tanggalMulai,
                $tanggalBerakhir,
                $jumlah,
                $orderId
            ) {
                $langganan = Langganan::create([
                    'user_id' => $user->id,
                    'paket_langganan_id' => $paket->id,
                    'tanggal_mulai' => $tanggalMulai->toDateString(),
                    'tanggal_berakhir' => $tanggalBerakhir->toDateString(),
                    'status' => Langganan::STATUS_AKTIF,
                ]);

                return Pembayaran::create([
                    'langganan_id' => $langganan->id,
                    'metode_pembayaran' => 'Midtrans Snap',
                    'jumlah' => $jumlah,
                    'tanggal_pembayaran' => now(),
                    'status' => Pembayaran::STATUS_MENUNGGU,
                    'order_id' => $orderId,
                ]);
            });

            // Buat Snap Token.
            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $jumlah,
                ],
                'customer_details' => [
                    'first_name' => $user->nama ?: 'Guru',
                    'email' => $user->email,
                ],
                'item_details' => [
                    [
                        'id' => (string) $paket->id,
                        'price' => $jumlah,
                        'quantity' => 1,
                        'name' => $paket->nama,
                    ],
                ],
            ];

            $snapToken = Snap::getSnapToken($params);

            $pembayaran->update([
                'snap_token' => $snapToken,
            ]);

            return view('guru.langganan.checkout', [
                'pembayaran' => $pembayaran,
                'paket' => $paket,
                'snapToken' => $snapToken,
                'clientKey' => config('services.midtrans.client_key'),
            ]);

        } catch (Throwable $e) {
            Log::error('Midtrans checkout gagal', [
                'order_id' => $orderId,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            if (isset($pembayaran)) {
                $pembayaran->update([
                    'status' => Pembayaran::STATUS_GAGAL,
                ]);

                $pembayaran->langganan()->update([
                    'status' => Langganan::STATUS_DIBATALKAN,
                ]);
            }

            return redirect()
                ->route('guru.langganan.index')
                ->with(
                    'error',
                    'Checkout belum dapat dibuat. Silakan coba kembali.'
                );
        }
    }
}
