@extends('guru.layouts.guru')

@section('title', 'Repository Pembelajaran')

@push('styles')
<style>
    /* ==========================================================================
       Repository Pembelajaran — Clean Layout with Vibrant Thematic Colors
       ========================================================================== */
    .repo-tabs {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        border-bottom: 1px solid #e5e7eb;
        overflow-x: auto;
        scrollbar-width: none;
    }

    .repo-tabs::-webkit-scrollbar {
        display: none;
    }

    .repo-tab-link {
        position: relative;
        padding: 0.65rem 0.1rem;
        font-size: 0.88rem;
        font-weight: 600;
        color: #6b7280;
        text-decoration: none;
        white-space: nowrap;
        transition: color 0.15s ease;
    }

    .repo-tab-link:hover {
        color: #111827;
    }

    .repo-tab-link.active {
        color: #b72b22;
    }

    .repo-tab-link.active::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 2px;
        background: #b72b22;
        border-radius: 2px 2px 0 0;
    }

    .repo-filter-input,
    .repo-filter-select {
        background-color: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 0.86rem;
        color: #111827;
        height: 40px;
    }

    .repo-filter-input:focus,
    .repo-filter-select:focus {
        border-color: #b72b22;
        box-shadow: 0 0 0 3px rgba(183, 43, 34, 0.1);
    }

    .repo-pill-list {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .repo-pill-btn {
        display: inline-flex;
        align-items: center;
        padding: 0.4rem 0.95rem;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 600;
        color: #374151;
        background: #ffffff;
        border: 1px solid #d1d5db;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .repo-pill-btn:hover {
        border-color: #9ca3af;
        color: #111827;
        background: #f9fafb;
    }

    .repo-pill-btn.active {
        background: #b72b22;
        border-color: #b72b22;
        color: #ffffff;
    }

    /* Clean Card keeping colorful covers */
    .repo-item-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .repo-item-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
    }

    .repo-item-body {
        padding: 1.05rem 1.15rem 1.15rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .repo-item-meta {
        font-size: 0.78rem;
        color: #6b7280;
        margin-bottom: 0.4rem;
        line-height: 1.4;
    }

    .repo-item-title {
        font-size: 0.96rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.4;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .repo-item-title a {
        color: inherit;
        text-decoration: none;
    }

    .repo-item-title a:hover {
        color: #b72b22;
    }

    .repo-item-actions {
        margin-top: auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.6rem;
    }

    .btn-repo-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.55rem 0.75rem;
        font-size: 0.84rem;
        font-weight: 600;
        color: #111827;
        background: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        text-decoration: none;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-repo-outline:hover {
        background: #f9fafb;
        border-color: #9ca3af;
        color: #111827;
    }

    .btn-repo-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.55rem 0.75rem;
        font-size: 0.84rem;
        font-weight: 600;
        color: #ffffff;
        background: #b72b22;
        border: 1px solid #b72b22;
        border-radius: 8px;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }

    .btn-repo-primary:hover {
        background: #991b1b;
        border-color: #991b1b;
        color: #ffffff;
    }

    .btn-repo-warning {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.55rem 0.75rem;
        font-size: 0.84rem;
        font-weight: 600;
        color: #92400e;
        background: #fef3c7;
        border: 1px solid #fde68a;
        border-radius: 8px;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }

    .btn-repo-warning:hover {
        background: #fde68a;
        color: #78350f;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column gap-3">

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

    {{-- Page Header --}}
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 1.55rem; color: #111827; letter-spacing: -0.02em;">
            Repository Pembelajaran
        </h1>
        <p class="mb-0" style="font-size: 0.88rem; color: #6b7280;">
            Modul ajar, RPP, LKPD, dan administrasi guru.
        </p>
    </div>

    {{-- Tabs Semester & Akses --}}
    <div class="repo-tabs">
        <a href="{{ request()->fullUrlWithQuery(['semester_id' => null, 'akses' => null, 'page' => 1]) }}"
           class="repo-tab-link {{ !request('semester_id') && request('akses') !== 'milik_saya' ? 'active' : '' }}">
            Semua semester ({{ $totalTersedia }})
        </a>

        @foreach($semesters as $sem)
            <a href="{{ request()->fullUrlWithQuery(['semester_id' => $sem->id, 'akses' => null, 'page' => 1]) }}"
               class="repo-tab-link {{ request('semester_id') == $sem->id && request('akses') !== 'milik_saya' ? 'active' : '' }}">
                {{ $sem->nama }}
            </a>
        @endforeach

        <a href="{{ request()->fullUrlWithQuery(['akses' => request('akses') === 'milik_saya' ? null : 'milik_saya', 'page' => 1]) }}"
           class="repo-tab-link {{ request('akses') === 'milik_saya' ? 'active' : '' }}">
            Akses saya ({{ $totalAksesSaya }})
        </a>
    </div>

    {{-- Search & Dropdown Filters --}}
    <form method="GET" action="{{ route('guru.repository.index') }}" id="guru-repo-filter-form">
        @if(request('akses'))
            <input type="hidden" name="akses" value="{{ request('akses') }}">
        @endif
        @if(request('semester_id'))
            <input type="hidden" name="semester_id" value="{{ request('semester_id') }}">
        @endif

        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-6">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control repo-filter-input"
                    placeholder="Cari judul, topik, atau kata kunci"
                >
            </div>

            <div class="col-6 col-md-2">
                <select name="kelas_id" class="form-select repo-filter-select" onchange="this.form.submit()">
                    <option value="">Semua kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <select name="mata_pelajaran_id" class="form-select repo-filter-select" onchange="this.form.submit()">
                    <option value="">Semua mapel</option>
                    @foreach($mataPelajarans as $mapel)
                        <option value="{{ $mapel->id }}" {{ request('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                            {{ $mapel->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-2">
                <select name="jenis_dokumen_id" class="form-select repo-filter-select" onchange="this.form.submit()">
                    <option value="">Semua jenis</option>
                    @foreach($jenisDokumens as $jenis)
                        <option value="{{ $jenis->id }}" {{ request('jenis_dokumen_id') == $jenis->id ? 'selected' : '' }}>
                            {{ $jenis->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    {{-- Quick Filter Pills Jenis Perangkat Ajar --}}
    @if($jenisDokumens->count() > 0)
        <div class="repo-pill-list">
            <a href="{{ request()->fullUrlWithQuery(['jenis_dokumen_id' => null, 'page' => 1]) }}"
               class="repo-pill-btn {{ !request('jenis_dokumen_id') ? 'active' : '' }}">
                Semua
            </a>
            @foreach($jenisDokumens as $jenis)
                <a href="{{ request()->fullUrlWithQuery(['jenis_dokumen_id' => $jenis->id, 'page' => 1]) }}"
                   class="repo-pill-btn {{ request('jenis_dokumen_id') == $jenis->id ? 'active' : '' }}">
                    {{ $jenis->nama }}
                </a>
            @endforeach
        </div>
    @endif

    {{-- Count & Reset --}}
    <div class="d-flex align-items-center justify-content-between pt-1">
        <div style="font-size: 0.84rem; color: #6b7280;">
            {{ $repositories->total() }} materi
        </div>

        @if(request()->hasAny(['search', 'kelas_id', 'semester_id', 'mata_pelajaran_id', 'jenis_dokumen_id', 'akses']))
            <a href="{{ route('guru.repository.index') }}"
               class="text-danger small fw-semibold text-decoration-none d-inline-flex align-items-center gap-1">
                <i class="ti ti-x"></i> Reset filter
            </a>
        @endif
    </div>

    {{-- Grid Materi Pembelajaran --}}
    @if($repositories->count() > 0)
        <div class="row g-4">
            @foreach($repositories as $item)
                @php
                    $isSubscribed = in_array($item->semester_id, $activeSubscribedSemesterIds) || auth()->user()->hasRole('Super Admin');
                    $canAccess = ($item->akses === 'gratis') || $isSubscribed;
                    $ext = strtolower($item->tipe_file ?? pathinfo($item->nama_file, PATHINFO_EXTENSION));
                    $formatClass = match($ext) {
                        'pdf' => 'badge-doc-pdf',
                        'doc', 'docx' => 'badge-doc-word',
                        'ppt', 'pptx' => 'badge-doc-ppt',
                        default => 'badge-doc-pdf',
                    };
                    $formatLabel = strtoupper($ext ?: 'PDF');
                @endphp
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="repo-item-card">

                        {{-- Cover Berwarna (Tetap Mempertahankan Warna & Cover Tematik) --}}
                        @if($item->sampul_url)
                            <div class="guru-card-cover has-image" style="height: 175px;">
                                <img src="{{ $item->sampul_url }}" alt="{{ $item->judul }}" class="guru-card-img-cover">
                                <div class="guru-card-img-overlay"></div>
                                <div class="guru-cover-top">
                                    <span class="badge-doc-format {{ $formatClass }}">
                                        <i class="ti ti-file-text me-1"></i> {{ $formatLabel }}
                                    </span>

                                    @if($item->akses === 'gratis')
                                        <span class="badge-sub-status free">
                                            <i class="ti ti-lock-open"></i> Gratis
                                        </span>
                                    @elseif($isSubscribed)
                                        <span class="badge-sub-status active">
                                            <i class="ti ti-circle-check"></i> Akses Aktif
                                        </span>
                                    @else
                                        <span class="badge-sub-status locked">
                                            <i class="ti ti-lock"></i> Perlu Langganan
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="guru-card-cover" style="height: 175px; background: {{ $item->thematic_theme['gradient'] }};">
                                <div class="preview-thematic-pattern"></div>
                                <div class="guru-cover-top">
                                    <span class="badge-doc-format {{ $formatClass }}">
                                        <i class="ti ti-file-text me-1"></i> {{ $formatLabel }}
                                    </span>

                                    @if($item->akses === 'gratis')
                                        <span class="badge-sub-status free">
                                            <i class="ti ti-lock-open"></i> Gratis
                                        </span>
                                    @elseif($isSubscribed)
                                        <span class="badge-sub-status active">
                                            <i class="ti ti-circle-check"></i> Akses Aktif
                                        </span>
                                    @else
                                        <span class="badge-sub-status locked">
                                            <i class="ti ti-lock"></i> Perlu Langganan
                                        </span>
                                    @endif
                                </div>

                                <div class="guru-thematic-center">
                                    <div class="guru-thematic-icon-box">
                                        <i class="{{ $item->thematic_theme['icon'] }}"></i>
                                    </div>
                                    <span class="guru-thematic-mapel-pill">
                                        {{ $item->mataPelajaran?->nama ?? 'Perangkat Ajar' }}
                                    </span>
                                </div>
                            </div>
                        @endif

                        {{-- Card Body Minimalis & Rapi --}}
                        <div class="repo-item-body">
                            <div class="repo-item-meta">
                                {{ $item->mataPelajaran?->nama ?? 'Umum' }}
                                &middot; {{ $item->kelas?->nama ?? 'Semua Kelas' }}
                                &middot; {{ $item->semester?->nama ?? 'Semester 1' }}
                                &middot; {{ $formatLabel }}
                            </div>

                            <h3 class="repo-item-title">
                                <a href="{{ route('guru.repository.show', $item) }}">
                                    {{ $item->judul }}
                                </a>
                            </h3>

                            <div class="repo-item-actions">
                                @if($canAccess)
                                    <a href="{{ route('guru.repository.show', $item) }}" class="btn-repo-outline">
                                        Baca Materi
                                    </a>
                                    <a href="{{ route('guru.repository.show', [$item, 'print' => 1]) }}" class="btn-repo-primary" title="Cetak Dokumen Langsung">
                                        <i class="ti ti-printer"></i> Cetak
                                    </a>
                                @else
                                    <a href="{{ route('guru.repository.show', $item) }}" class="btn-repo-outline">
                                        Pratinjau
                                    </a>
                                    <a href="{{ route('guru.langganan.index') }}" class="btn-repo-warning">
                                        <i class="ti ti-lock"></i> Langganan
                                    </a>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination Nav --}}
        @if($repositories->hasPages())
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-3">
                <div style="font-size: 0.82rem; color: #6b7280;">
                    Menampilkan {{ $repositories->firstItem() }}–{{ $repositories->lastItem() }} dari {{ $repositories->total() }} materi
                </div>
                <div>
                    {{ $repositories->links() }}
                </div>
            </div>
        @endif
    @else
        <div class="bg-white rounded-3 p-5 text-center border my-2">
            <div class="avatar avatar-lg rounded-circle bg-light text-secondary mb-3 mx-auto">
                <i class="ti ti-folder-off fs-2 text-muted"></i>
            </div>
            <h3 class="fw-bold text-dark mb-1" style="font-size: 1.05rem;">Materi Tidak Ditemukan</h3>
            <p class="text-secondary small mb-3" style="max-width: 380px; margin: 0 auto;">
                Tidak ada dokumen yang cocok dengan filter atau kata kunci yang Anda masukkan.
            </p>
            <a href="{{ route('guru.repository.index') }}" class="btn-repo-outline d-inline-flex px-4">
                Reset filter
            </a>
        </div>
    @endif

</div>
@endsection
