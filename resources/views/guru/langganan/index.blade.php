@extends('guru.layouts.guru')

@section('title', 'Langganan Saya')

@push('styles')
<style>
    /* ==========================================================================
       Langganan Saya — Clean Card Layout
       ========================================================================== */
    .sub-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
        overflow: hidden;
    }

    .sub-card-pad {
        padding: 1.4rem 1.5rem;
    }

    .sub-card-title {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 1rem;
    }

    /* Selectable Inner Package Cards */
    .paket-row {
        padding: 0.9rem 1.15rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        transition: all 0.18s ease;
    }

    .paket-row.is-clickable {
        cursor: pointer;
    }

    .paket-row.is-clickable:hover {
        border-color: #cbd5e1;
        background: #fcfcfd;
    }

    .paket-row.is-selected {
        background: #fff5f5;
        border: 1.5px solid #c81e25;
    }

    .paket-row-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    .paket-row-icon.sem1 {
        background: #fee2e2;
        color: #c81e25;
    }

    .paket-row-icon.sem2 {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .paket-row-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.18rem;
    }

    .paket-row-status {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .paket-row-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        display: inline-block;
    }

    .paket-class-pill {
        background: #f1f5f9;
        color: #475569;
        font-size: 0.76rem;
        font-weight: 600;
        padding: 0.28rem 0.75rem;
        border-radius: 999px;
        white-space: nowrap;
    }

    .paket-check-circle {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: transparent;
        font-size: 0.85rem;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }

    .paket-row.is-selected .paket-check-circle {
        border-color: #c81e25;
        background: #c81e25;
        color: #ffffff;
    }

    .paket-check-circle.is-active-done {
        border-color: #16a34a;
        background: #dcfce7;
        color: #15803d;
    }

    .btn-minimal-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.45rem 0.95rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: #111827;
        background: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
        white-space: nowrap;
    }

    .btn-minimal-outline:hover {
        background: #f9fafb;
        border-color: #9ca3af;
        color: #111827;
    }

    .btn-minimal-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.78rem 1.25rem;
        font-size: 0.9rem;
        font-weight: 700;
        color: #ffffff;
        background: #c81e25;
        border: none;
        border-radius: 10px;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s ease;
        white-space: nowrap;
    }

    .btn-minimal-primary:hover:not(:disabled) {
        background: #a9161c;
        color: #ffffff;
    }

    .btn-minimal-primary:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }

    /* Summary Card */
    .summary-divider {
        height: 1px;
        background: #f1f5f9;
        margin: 0.9rem 0;
    }

    /* Transaction Table */
    .history-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .history-table thead th {
        padding: 0.8rem 1.5rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: #64748b;
        background: #f8fafc;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
        text-transform: none;
        letter-spacing: 0;
        white-space: nowrap;
    }

    .history-table tbody td {
        padding: 0.95rem 1.5rem;
        font-size: 0.86rem;
        color: #0f172a;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        white-space: nowrap;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.24rem 0.78rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pill.success {
        background: #dcfce7;
        color: #15803d;
    }

    .status-pill.warning {
        background: #fef3c7;
        color: #b45309;
    }

    .status-pill.danger {
        background: #fee2e2;
        color: #b91c1c;
    }

    /* Clean Pagination */
    .sub-pagination {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .sub-page-btn {
        min-width: 34px;
        height: 34px;
        padding: 0 0.55rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
        font-size: 0.82rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .sub-page-btn:hover:not(.is-disabled):not(.is-active) {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
    }

    .sub-page-btn.is-active {
        background: #c81e25;
        border-color: #c81e25;
        color: #ffffff;
    }

    .sub-page-btn.is-disabled {
        opacity: 0.45;
        pointer-events: none;
    }

    .history-table tbody tr:last-child td {
        border-bottom: none;
    }

    .history-table tbody tr:hover td {
        background: #fafafa;
    }

    .status-text-success {
        color: #15803d;
        font-weight: 600;
    }

    .status-text-warning {
        color: #b45309;
        font-weight: 600;
    }

    .status-text-danger {
        color: #b91c1c;
        font-weight: 600;
    }

    .link-detail-minimal {
        background: transparent;
        border: none;
        padding: 0;
        font-size: 0.85rem;
        font-weight: 600;
        color: #b72b22;
        text-decoration: underline;
        text-underline-offset: 2px;
        cursor: pointer;
    }

    .link-detail-minimal:hover {
        color: #7f1d1d;
    }

    /* Minimalist Native Dialog Modal */
    dialog.minimal-modal {
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 1.5rem 1.65rem;
        width: calc(100% - 2rem);
        max-width: 430px;
        background: #ffffff;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
        margin: auto;
        opacity: 0;
        transform: translateY(8px) scale(0.98);
        transition: opacity 0.2s ease, transform 0.2s ease, overlay 0.2s allow-discrete, display 0.2s allow-discrete;
    }

    dialog.minimal-modal[open] {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    @starting-style {
        dialog.minimal-modal[open] {
            opacity: 0;
            transform: translateY(8px) scale(0.98);
        }
    }

    dialog.minimal-modal::backdrop {
        background: rgba(15, 23, 42, 0.42);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
    }

    .minimal-modal-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 0.2rem;
    }

    .minimal-modal-sub {
        font-size: 0.85rem;
        color: #6b7280;
        margin-bottom: 0;
    }

    .minimal-modal-divider {
        height: 1px;
        background: #e5e7eb;
        margin: 1.1rem 0;
    }

    .minimal-modal-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.65rem;
        margin-top: 1.5rem;
    }

    .detail-kv-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.45rem 0;
        font-size: 0.86rem;
    }

    @media (max-width: 575.98px) {
        .paket-row {
            flex-direction: column;
            align-items: flex-start;
        }

        .minimal-modal-footer {
            flex-direction: column-reverse;
        }

        .minimal-modal-footer > * {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
@php
    $availablePakets = $semuaPaket->filter(fn($p) => $user->canRenewSemester($p->semester_id));
    $defaultPaket = $availablePakets->first() ?? $semuaPaket->first();
    $selectedPaketId = old('paket_langganan_id', $defaultPaket?->id);
    $defaultSemLabel = $defaultPaket?->semester?->nama ?? 'Semester 1';
@endphp

<div class="d-flex flex-column gap-4">

    {{-- Header --}}
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 1.5rem; color: #111827; letter-spacing: -0.02em;">
            Langganan Saya
        </h1>
        <p class="mb-0" style="font-size: 0.88rem; color: #6b7280;">
            Kelola paket dan riwayat pembayaran Anda.
        </p>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="p-3 bg-success-subtle border border-success-subtle rounded-3 d-flex align-items-center gap-2">
            <i class="ti ti-circle-check fs-2 text-success flex-shrink-0"></i>
            <div class="fw-semibold text-dark small">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="p-3 bg-danger-subtle border border-danger-subtle rounded-3 d-flex align-items-center gap-2">
            <i class="ti ti-alert-triangle fs-2 text-danger flex-shrink-0"></i>
            <div class="fw-semibold text-dark small">{{ session('error') }}</div>
        </div>
    @endif

    {{-- Paket & Ringkasan --}}
    <form id="formPembelianPaket" action="{{ route('guru.langganan.store') }}" method="POST">
        @csrf

        <select name="paket_langganan_id" id="paket_select" class="d-none" required>
            @foreach($semuaPaket as $p)
                @php
                    $semNama = $p->semester?->nama ?? 'Semester';
                @endphp
                <option
                    value="{{ $p->id }}"
                    data-nama="Paket {{ $semNama }}"
                    data-semester="{{ $semNama }}"
                    data-harga-formatted="Rp {{ number_format($p->harga, 0, ',', '.') }}"
                    data-durasi="{{ $p->durasi_bulan }} bulan"
                    @selected($selectedPaketId == $p->id)
                >
                    {{ $p->nama }}
                </option>
            @endforeach
        </select>

        <div class="row g-4 align-items-stretch" id="form-langganan">
            {{-- Kolom Kiri: Pilih Paket --}}
            <div class="col-lg-8">
                <div class="sub-card sub-card-pad h-100 d-flex flex-column">
                    <div class="sub-card-title">Pilih Paket</div>

                    <div class="d-flex flex-column gap-3 flex-grow-1 justify-content-center">
                        @foreach($semuaPaket as $p)
                            @php
                                $canBuy = $user->canRenewSemester($p->semester_id);
                                $sisaHariPaket = $user->getSisaHariSemester($p->semester_id);
                                $latestEndPaket = $user->getLatestSubscriptionEndDate($p->semester_id);
                                $isSelected = $canBuy && ($selectedPaketId == $p->id);
                                $semNama = $p->semester?->nama ?? 'Semester';
                                $isSem2Row = $paketSemester2 && $p->id === $paketSemester2->id;
                            @endphp

                            <div
                                class="paket-row {{ $canBuy ? 'is-clickable' : '' }} {{ $isSelected ? 'is-selected' : '' }}"
                                data-paket-id="{{ $p->id }}"
                                data-can-buy="{{ $canBuy ? '1' : '0' }}"
                                @if($canBuy)
                                    onclick="selectPaket({{ $p->id }})"
                                    role="button"
                                    tabindex="0"
                                    onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();selectPaket({{ $p->id }});}"
                                @endif
                            >
                                <div class="d-flex align-items-center gap-3">
                                    <div class="paket-row-icon {{ $isSem2Row ? 'sem2' : 'sem1' }}">
                                        <i class="ti {{ $isSem2Row ? 'ti-books' : 'ti-book-2' }}"></i>
                                    </div>
                                    <div>
                                        <div class="paket-row-title">{{ $semNama }} · Kelas 1–6 SD</div>
                                        @if(! $canBuy && $latestEndPaket)
                                            <div class="paket-row-status" style="color: #16a34a;">
                                                <span class="paket-row-dot"></span>
                                                <span>Aktif</span>
                                                <span class="fw-normal text-secondary ms-1">(s.d {{ $latestEndPaket->translatedFormat('j M Y') }})</span>
                                            </div>
                                        @elseif($sisaHariPaket > 0 && $sisaHariPaket <= \App\Models\Langganan::BATAS_HARI_PERPANJANG)
                                            <div class="paket-row-status" style="color: #d97706;">
                                                <span class="paket-row-dot"></span>
                                                <span>Perpanjangan H-{{ $sisaHariPaket }}</span>
                                            </div>
                                        @else
                                            <div class="paket-row-status" style="color: #94a3b8;">
                                                <span class="paket-row-dot"></span>
                                                <span>Belum Aktif</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                    <span class="paket-class-pill d-none d-sm-inline-block">Kelas 1–6 SD</span>

                                    @if(! $canBuy)
                                        <a href="{{ route('guru.repository.index', ['semester_id' => $p->semester_id]) }}" class="btn-minimal-outline" title="Buka Materi">
                                            Buka Materi
                                        </a>
                                    @else
                                        <span class="paket-check-circle" aria-hidden="true">
                                            <i class="ti ti-check"></i>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @error('paket_langganan_id')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
            </div>

            {{-- Kolom Kanan: Ringkasan Pembayaran --}}
            <div class="col-lg-4">
                <div class="sub-card sub-card-pad h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="sub-card-title">Ringkasan Pembayaran</div>

                        @if($availablePakets->isNotEmpty())
                            <div class="d-flex align-items-center justify-content-between gap-2" style="font-size: 0.88rem;">
                                <span style="color: #475569;" id="summary-paket-label">
                                    {{ $defaultSemLabel }}, {{ $defaultPaket?->durasi_bulan ?? 12 }} bulan
                                </span>
                                <span style="color: #0f172a; font-weight: 600;" id="summary-paket-subtotal">
                                    Rp {{ number_format($defaultPaket?->harga ?? 150000, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="summary-divider"></div>

                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="fw-bold" style="font-size: 0.98rem; color: #0f172a;">Total</span>
                                <span class="fw-bold" style="font-size: 1.25rem; color: #0f172a; letter-spacing: -0.02em;" id="summary-paket-harga">
                                    Rp {{ number_format($defaultPaket?->harga ?? 150000, 0, ',', '.') }}
                                </span>
                            </div>
                        @else
                            <p class="mb-0" style="font-size: 0.85rem; color: #64748b; line-height: 1.55;">
                                Semua paket semester Anda sedang aktif. Perpanjangan dibuka mulai H-7 sebelum masa aktif berakhir.
                            </p>
                        @endif
                    </div>

                    <div class="pt-3 mt-2">
                        @if($availablePakets->isNotEmpty())
                            <button type="button" id="btnBukaKonfirmasi" onclick="bukaModalKonfirmasi()" class="btn-minimal-primary w-100">
                                Bayar Sekarang
                            </button>
                        @else
                            <a href="{{ route('guru.repository.index') }}" class="btn-minimal-outline w-100 py-2">
                                Buka Materi
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>

    {{-- Riwayat Transaksi --}}
    <div class="sub-card">
        <div class="px-4 pt-4 pb-3 fw-bold" style="font-size: 1rem; color: #0f172a;">
            Riwayat Transaksi
        </div>

        <div class="table-responsive">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Paket</th>
                        <th>Tanggal Pesan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatLangganan as $item)
                        @php
                            $pembayaran = $item->pembayarans->last();
                            $orderId = $pembayaran?->order_id ?? ('INV-' . ($pembayaran?->created_at?->format('Ymd') ?? date('Ymd')) . '-' . str_pad($pembayaran?->id ?? $item->id, 4, '0', STR_PAD_LEFT));
                            $statusBayar = $pembayaran?->status ?? 'menunggu';
                            $semNamaItem = $item->paketLangganan?->semester?->nama ?? ($item->paketLangganan?->nama ?? 'Paket');
                            $tanggalPesan = $pembayaran?->tanggal_pembayaran
                                ? \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->translatedFormat('j M Y')
                                : ($item->created_at?->translatedFormat('j M Y') ?? '-');
                            $totalBayarFormatted = 'Rp ' . number_format($pembayaran?->jumlah ?? $item->paketLangganan?->harga ?? 150000, 0, ',', '.');
                            $statusLanggananLabel = ($item->isAktif() && $statusBayar === 'berhasil')
                                ? 'Aktif'
                                : ($item->tanggal_berakhir?->lt(now()) ? 'Berakhir' : 'Menunggu pembayaran');

                            $detailPayload = [
                                'order_id' => $orderId,
                                'paket_nama' => 'Paket ' . $semNamaItem,
                                'durasi' => ($item->paketLangganan?->durasi_bulan ?? 12) . ' bulan',
                                'metode' => $pembayaran?->metode_pembayaran ?? 'Midtrans',
                                'tanggal' => $tanggalPesan,
                                'total' => $totalBayarFormatted,
                                'status' => $statusBayar,
                                'periode' => ($item->tanggal_mulai?->translatedFormat('j M Y') ?? '-') . ' s/d ' . ($item->tanggal_berakhir?->translatedFormat('j M Y') ?? '-'),
                                'status_langganan' => $statusLanggananLabel,
                                'snap_token' => ($statusBayar === 'menunggu') ? ($pembayaran?->snap_token ?? null) : null,
                                'check_status_url' => ($pembayaran && \Illuminate\Support\Facades\Route::has('guru.langganan.check-status'))
                                    ? route('guru.langganan.check-status', $pembayaran->id)
                                    : null,
                            ];
                        @endphp
                        <tr>
                            <td>{{ $orderId }}</td>
                            <td>{{ $semNamaItem }}</td>
                            <td>{{ $tanggalPesan }}</td>
                            <td>{{ $totalBayarFormatted }}</td>
                            <td>
                                @if($statusBayar === 'berhasil')
                                    <span class="status-pill success">Berhasil</span>
                                @elseif($statusBayar === 'gagal')
                                    <span class="status-pill danger">Gagal</span>
                                @else
                                    <span class="status-pill warning">Menunggu</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <button
                                    type="button"
                                    class="link-detail-minimal"
                                    onclick='bukaModalDetail(@json($detailPayload))'
                                >
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5" style="color: #64748b;">
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($riwayatLangganan->hasPages())
            <div class="px-4 py-3 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <div style="font-size: 0.82rem; color: #64748b;">
                    Menampilkan {{ $riwayatLangganan->firstItem() }}–{{ $riwayatLangganan->lastItem() }} dari {{ $riwayatLangganan->total() }} transaksi
                </div>

                <nav class="sub-pagination" aria-label="Navigasi halaman transaksi">
                    <a href="{{ $riwayatLangganan->previousPageUrl() ?? '#' }}"
                       class="sub-page-btn {{ $riwayatLangganan->onFirstPage() ? 'is-disabled' : '' }}"
                       aria-label="Sebelumnya">
                        <i class="ti ti-chevron-left"></i>
                    </a>

                    @foreach($riwayatLangganan->getUrlRange(1, $riwayatLangganan->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                           class="sub-page-btn {{ $page === $riwayatLangganan->currentPage() ? 'is-active' : '' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    <a href="{{ $riwayatLangganan->nextPageUrl() ?? '#' }}"
                       class="sub-page-btn {{ ! $riwayatLangganan->hasMorePages() ? 'is-disabled' : '' }}"
                       aria-label="Berikutnya">
                        <i class="ti ti-chevron-right"></i>
                    </a>
                </nav>
            </div>
        @endif
    </div>

</div>

{{-- ==========================================================================
     MODAL 1: KONFIRMASI PEMBAYARAN
     ========================================================================== --}}
<dialog id="modalKonfirmasiPembayaran" class="minimal-modal" aria-labelledby="modalKonfirmasiTitle">
    <div>
        <h3 id="modalKonfirmasiTitle" class="minimal-modal-title">Konfirmasi pembayaran</h3>
        <p class="minimal-modal-sub">Periksa pesanan Anda.</p>
    </div>

    <div class="minimal-modal-divider"></div>

    <div class="d-flex align-items-start justify-content-between gap-3">
        <div>
            <div class="fw-bold" id="modal-paket-nama" style="font-size: 0.94rem; color: #111827;">
                Paket {{ $defaultSemLabel }}
            </div>
            <div id="modal-paket-sub" style="font-size: 0.84rem; color: #6b7280; margin-top: 0.15rem;">
                Kelas 1–6 SD, aktif {{ $defaultPaket?->durasi_bulan ?? 12 }} bulan
            </div>
        </div>
        <div id="modal-paket-harga" style="font-size: 0.94rem; color: #111827; font-weight: 500; white-space: nowrap;">
            Rp {{ number_format($defaultPaket?->harga ?? 150000, 0, ',', '.') }}
        </div>
    </div>

    <div class="minimal-modal-divider"></div>

    <div class="d-flex align-items-center justify-content-between mb-2" style="font-size: 0.88rem;">
        <span style="color: #6b7280;">Biaya layanan</span>
        <span style="color: #4b5563;">Gratis</span>
    </div>

    <div class="d-flex align-items-center justify-content-between">
        <span class="fw-bold" style="font-size: 1rem; color: #111827;">Total</span>
        <span class="fw-bold" id="modal-total" style="font-size: 1.1rem; color: #111827;">
            Rp {{ number_format($defaultPaket?->harga ?? 150000, 0, ',', '.') }}
        </span>
    </div>

    <div class="minimal-modal-footer">
        <button type="button" class="btn-minimal-outline" onclick="tutupModalKonfirmasi()">
            Kembali
        </button>
        <button type="button" id="btnLanjutkanPembayaran" class="btn-minimal-primary" onclick="prosesPembayaran()">
            <span id="textLanjutkan">Lanjutkan pembayaran</span>
        </button>
    </div>
</dialog>

{{-- ==========================================================================
     MODAL 2: DETAIL TRANSAKSI
     ========================================================================== --}}
<dialog id="modalDetailPembayaran" class="minimal-modal" aria-labelledby="modalDetailTitle">
    <div>
        <h3 id="modalDetailTitle" class="minimal-modal-title">Detail transaksi</h3>
        <p class="minimal-modal-sub" id="detail-header-id">-</p>
    </div>

    <div class="minimal-modal-divider"></div>

    <div class="detail-kv-row">
        <span style="color: #6b7280;">Paket</span>
        <span class="fw-semibold" style="color: #111827;" id="detail-paket-nama">-</span>
    </div>
    <div class="detail-kv-row">
        <span style="color: #6b7280;">Tanggal pesan</span>
        <span style="color: #111827;" id="detail-tanggal">-</span>
    </div>
    <div class="detail-kv-row">
        <span style="color: #6b7280;">Periode akses</span>
        <span style="color: #111827;" id="detail-periode">-</span>
    </div>
    <div class="detail-kv-row">
        <span style="color: #6b7280;">Metode</span>
        <span style="color: #111827;" id="detail-metode">-</span>
    </div>
    <div class="detail-kv-row">
        <span style="color: #6b7280;">Status pembayaran</span>
        <span id="detail-status">-</span>
    </div>

    <div class="minimal-modal-divider"></div>

    <div class="d-flex align-items-center justify-content-between">
        <span class="fw-bold" style="font-size: 0.96rem; color: #111827;">Total</span>
        <span class="fw-bold" style="font-size: 1.08rem; color: #111827;" id="detail-total">-</span>
    </div>

    <div class="minimal-modal-footer" id="detail-modal-footer">
        <button type="button" class="btn-minimal-outline" onclick="tutupModalDetail()">
            Tutup
        </button>
    </div>
</dialog>

<script>
let isSubmittingPayment = false;

function getSelectedPaketOption() {
    const select = document.getElementById('paket_select');
    if (!select || select.selectedIndex < 0) return null;
    return select.options[select.selectedIndex];
}

function selectPaket(paketId) {
    if (!paketId) return;

    const targetRow = document.querySelector('.paket-row[data-paket-id="' + paketId + '"]');
    if (targetRow && targetRow.dataset.canBuy === '0') {
        return;
    }

    const select = document.getElementById('paket_select');
    if (select) {
        select.value = paketId;
        const opt = getSelectedPaketOption();
        if (opt) {
            const labelEl = document.getElementById('summary-paket-label');
            const subtotalEl = document.getElementById('summary-paket-subtotal');
            const hargaEl = document.getElementById('summary-paket-harga');

            if (labelEl) labelEl.textContent = opt.dataset.semester + ', ' + opt.dataset.durasi;
            if (subtotalEl) subtotalEl.textContent = opt.dataset.hargaFormatted;
            if (hargaEl) hargaEl.textContent = opt.dataset.hargaFormatted;
        }
    }

    document.querySelectorAll('.paket-row').forEach(function (row) {
        if (row.dataset.canBuy === '0') return;
        const isTarget = parseInt(row.dataset.paketId, 10) === parseInt(paketId, 10);
        row.classList.toggle('is-selected', isTarget);

        const selLabel = row.querySelector('[data-selected-label]');
        const pickBtn = row.querySelector('[data-pick-btn]');
        if (selLabel) selLabel.style.display = isTarget ? '' : 'none';
        if (pickBtn) pickBtn.style.display = isTarget ? 'none' : '';
    });
}

function bukaModalKonfirmasi() {
    const opt = getSelectedPaketOption();
    if (!opt) return;

    document.getElementById('modal-paket-nama').textContent = opt.dataset.nama;
    document.getElementById('modal-paket-sub').textContent = 'Kelas 1–6 SD, aktif ' + opt.dataset.durasi;
    document.getElementById('modal-paket-harga').textContent = opt.dataset.hargaFormatted;
    document.getElementById('modal-total').textContent = opt.dataset.hargaFormatted;

    const modal = document.getElementById('modalKonfirmasiPembayaran');
    if (modal && !modal.open) {
        modal.showModal();
    }
}

function tutupModalKonfirmasi() {
    if (isSubmittingPayment) return;
    const modal = document.getElementById('modalKonfirmasiPembayaran');
    if (modal && modal.open) {
        modal.close();
    }
}

function prosesPembayaran() {
    if (isSubmittingPayment) return;
    isSubmittingPayment = true;

    const btn = document.getElementById('btnLanjutkanPembayaran');
    const textEl = document.getElementById('textLanjutkan');

    if (btn) btn.disabled = true;
    if (textEl) textEl.textContent = 'Memproses...';

    const form = document.getElementById('formPembelianPaket');
    if (form) {
        form.submit();
    }
}

function bukaModalDetail(data) {
    document.getElementById('detail-header-id').textContent = data.order_id;
    document.getElementById('detail-paket-nama').textContent = data.paket_nama + ' · Kelas 1–6 SD';
    document.getElementById('detail-tanggal').textContent = data.tanggal;
    document.getElementById('detail-periode').textContent = data.periode;
    document.getElementById('detail-metode').textContent = data.metode;
    document.getElementById('detail-total').textContent = data.total;

    const statusEl = document.getElementById('detail-status');
    if (data.status === 'berhasil') {
        statusEl.textContent = 'Berhasil';
        statusEl.className = 'status-text-success';
    } else if (data.status === 'gagal') {
        statusEl.textContent = 'Gagal';
        statusEl.className = 'status-text-danger';
    } else {
        statusEl.textContent = 'Menunggu';
        statusEl.className = 'status-text-warning';
    }

    const footer = document.getElementById('detail-modal-footer');
    let footerHtml = '<button type="button" class="btn-minimal-outline" onclick="tutupModalDetail()">Tutup</button>';
    if (data.status === 'menunggu' && data.snap_token && data.check_status_url) {
        footerHtml += '<button type="button" class="btn-minimal-primary" onclick="tutupModalDetail(); bukaPopupMidtrans(\'' + data.snap_token + '\', \'' + data.check_status_url + '\')">Bayar sekarang</button>';
    }
    footer.innerHTML = footerHtml;

    const modal = document.getElementById('modalDetailPembayaran');
    if (modal && !modal.open) {
        modal.showModal();
    }
}

function tutupModalDetail() {
    const modal = document.getElementById('modalDetailPembayaran');
    if (modal && modal.open) {
        modal.close();
    }
}

function bukaPopupMidtrans(snapToken, checkStatusUrl) {
    if (!window.snap) {
        alert('Layanan pembayaran sedang dimuat, silakan coba beberapa saat lagi.');
        return;
    }

    window.snap.pay(snapToken, {
        onSuccess: function () {
            if (checkStatusUrl) window.location.href = checkStatusUrl;
        },
        onPending: function () {
            if (checkStatusUrl) window.location.href = checkStatusUrl;
        },
        onError: function () {
            if (checkStatusUrl) window.location.href = checkStatusUrl;
        },
        onClose: function () {}
    });
}

['modalKonfirmasiPembayaran', 'modalDetailPembayaran'].forEach(function (id) {
    const dlg = document.getElementById(id);
    if (!dlg) return;
    dlg.addEventListener('click', function (e) {
        if (e.target === dlg) {
            if (id === 'modalKonfirmasiPembayaran') {
                tutupModalKonfirmasi();
            } else {
                tutupModalDetail();
            }
        }
    });
});
</script>

@php
    $midtransClientKey = config('services.midtrans.client_key');
    $midtransSnapJsUrl = config('services.midtrans.is_production')
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js';
@endphp

@if($midtransClientKey)
    <script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
@endif

@if(session('snap_token') && session('pembayaran_id') && \Illuminate\Support\Facades\Route::has('guru.langganan.check-status'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            bukaPopupMidtrans(
                @json(session('snap_token')),
                @json(route('guru.langganan.check-status', session('pembayaran_id')))
            );
        });
    </script>
@endif
@endsection
