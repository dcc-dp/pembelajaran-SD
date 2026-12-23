@extends('guru.layouts.guru')

@section('title', 'Dashboard Guru')

@section('content')
<div class="d-flex flex-column gap-4">


    <div class="row g-4 align-items-stretch">

        <div class="col-lg-8">
            <div class="guru-hero-card h-100 d-flex flex-column justify-content-center">
                <div class="row align-items-center g-4">
                    <div class="col-md-7">
                        <h2 class="guru-hero-title mb-1">
                            Selamat Datang, {{ auth()->user()?->nama }}
                        </h2>
                        <div class="guru-hero-school">
                            {{ auth()->user()?->nama_sekolah ?? "SMP 1 Kota Bogor" }}
                        </div>
                        <p class="guru-hero-quote">
                            "Pendidikan adalah senjata paling mematikan di dunia, karena dengan pendidikan, Anda dapat mengubah dunia." – Nelson Mandela
                        </p>
                        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                            <a href="{{ route('guru.repository.index') }}" class="btn-hero-solid">
                                <i class="ti ti-compass fs-3"></i>
                                <span>Jelajahi Repository</span>
                            </a>
                        </div>
                    </div>

                    <div class="col-md-5 d-none d-md-flex justify-content-center justify-content-lg-end">
                        <div class="guru-hero-feature-box text-center w-100">
                            <div class="guru-hero-feature-icon-wrap">
                                <i class="ti ti-school" style="font-size: 3.1rem; color: #dc2626;"></i>
                            </div>
                            <div class="fw-bold text-dark" style="font-size: 0.95rem;">Perangkat Ajar SD</div>
                            <div class="text-secondary mt-1" style="font-size: 0.78rem;">Kurikulum Merdeka & K13</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="guru-sub-card">
                <div>
                    <div class="guru-sub-header">
                        <div>
                            <div class="guru-sub-title">SD Learning Center</div>
                            <div class="guru-sub-title" style="color: #1a73e8;">Akses Pembelajaran</div>
                        </div>
                        <div>
                            @if($hasAnyActiveSub ?? false)
                                <span class="guru-sub-badge-active">
                                    <span class="guru-sub-status-dot" style="background-color: #16a34a;"></span>
                                    <span>Aktif</span>
                                </span>
                            @else
                                <span class="guru-sub-badge-inactive">
                                    <span class="guru-sub-status-dot" style="background-color: #94a3b8;"></span>
                                    <span>Nonaktif</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-secondary fw-medium mb-2" style="font-size: 0.84rem;">Cakupan Paket Anda:</div>
                        <div class="d-flex flex-column gap-2">
                            <div class="guru-sub-pkg-row">
                                <span class="d-inline-flex align-items-center gap-2 fw-semibold text-dark" style="font-size: 0.85rem;">
                                    <i class="ti ti-calendar fs-3" style="color: #1a73e8;"></i>
                                    <span>Semester 1</span>
                                </span>
                                @if($activeSubSem1)
                                    <span class="guru-sub-pkg-pill active">
                                        Aktif (s.d {{ \Carbon\Carbon::parse($activeSubSem1->tanggal_berakhir)->format('d M Y') }})
                                    </span>
                                @else
                                    <span class="guru-sub-pkg-pill inactive">Belum Aktif</span>
                                @endif
                            </div>

                            <div class="guru-sub-pkg-row">
                                <span class="d-inline-flex align-items-center gap-2 fw-semibold text-dark" style="font-size: 0.85rem;">
                                    <i class="ti ti-calendar fs-3" style="color: #1a73e8;"></i>
                                    <span>Semester 2</span>
                                </span>
                                @if($activeSubSem2)
                                    <span class="guru-sub-pkg-pill active">
                                        Aktif (s.d {{ \Carbon\Carbon::parse($activeSubSem2->tanggal_berakhir)->format('d M Y') }})
                                    </span>
                                @else
                                    <span class="guru-sub-pkg-pill inactive">Belum Aktif</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if(($sisaHari ?? 0) > 0)
                        @php
                            $persenSisa = min(100, max(6, (int) round(($sisaHari / 365) * 100)));
                        @endphp
                        <div class="pt-3 mt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-secondary fw-medium" style="font-size: 0.84rem;">Sisa Waktu Langganan</span>
                                <span class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $sisaHari }} Hari lagi</span>
                            </div>
                            <div class="guru-progress-bar-custom">
                                <div class="guru-progress-fill" style="width: {{ $persenSisa }}%;"></div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-4">
                    <a href="{{ route('guru.langganan.index') }}" class="btn-sub-renew">
                        <i class="ti ti-refresh fs-3"></i>
                        <span>Kelola / Perpanjang Langganan</span>
                    </a>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-3">

        {{-- Stat 1: Total Repository --}}
        <div class="col-sm-6 col-lg-3">
            <div class="guru-stat-card">
                <div class="guru-stat-icon red">
                    <i class="ti ti-folders"></i>
                </div>
                <div>
                    <div class="guru-stat-label">Total Repository</div>
                    <div class="guru-stat-value">{{ number_format($totalRepository ?? 0) }}</div>
                </div>
            </div>
        </div>

        {{-- Stat 2: Total Unduhan --}}
        <div class="col-sm-6 col-lg-3">
            <div class="guru-stat-card">
                <div class="guru-stat-icon orange">
                    <i class="ti ti-download"></i>
                </div>
                <div>
                    <div class="guru-stat-label">Total Unduhan</div>
                    <div class="guru-stat-value">{{ number_format($totalUnduhan ?? 0) }}</div>
                </div>
            </div>
        </div>

        {{-- Stat 3: Status Langganan --}}
        <div class="col-sm-6 col-lg-3">
            <div class="guru-stat-card">
                <div class="guru-stat-icon green">
                    <i class="ti ti-credit-card"></i>
                </div>
                <div>
                    <div class="guru-stat-label">Status Langganan</div>
                    <div class="guru-stat-value {{ ($hasAnyActiveSub ?? false) ? 'text-success' : 'text-danger' }}" style="font-size: 1.35rem;">
                        {{ ($hasAnyActiveSub ?? false) ? 'Aktif' : 'Tidak Aktif' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Stat 4: Sisa Masa Langganan --}}
        <div class="col-sm-6 col-lg-3">
            <div class="guru-stat-card">
                <div class="guru-stat-icon slate">
                    <i class="ti ti-clock"></i>
                </div>
                <div>
                    <div class="guru-stat-label">Sisa Masa Langganan</div>
                    <div class="guru-stat-value">{{ ($sisaHari ?? 0) > 0 ? $sisaHari . ' Hari' : '-' }}</div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
