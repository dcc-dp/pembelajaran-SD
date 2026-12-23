@extends('guru.layouts.guru')

@section('title', 'Profil Saya')

@section('content')
@php
    $hasActiveSub = $user->hasActiveSubscription();
    $totalUnduhan = $user->riwayatUnduhan()->count();
    $joinedAt = $user->created_at ? $user->created_at->translatedFormat('M Y') : '-';
    $hasFoto = $user->has_foto;
    $roleName = $user->roles->first()?->name ?? 'Guru';
@endphp

<div class="pf-page">

    {{-- Header & Breadcrumb --}}
    <div class="pf-header mb-4">
        <nav aria-label="breadcrumb" class="pf-breadcrumb mb-2">
            <a href="{{ route('guru.dashboard.index') }}">Dashboard</a>
            <i class="ti ti-chevron-right"></i>
            <span>Profil Saya</span>
        </nav>
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-2">
            <div>
                <h1 class="pf-title mb-1">Profil Saya</h1>
                <p class="pf-subtitle mb-0">Kelola foto, informasi pribadi, dan keamanan akun Anda.</p>
            </div>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('photo-updated'))
        <div class="alert alert-success alert-dismissible fade show pf-alert mb-4" role="alert">
            <i class="ti ti-circle-check fs-3 me-2"></i>
            <span>{{ session('photo-updated') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if(session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show pf-alert mb-4" role="alert">
            <i class="ti ti-circle-check fs-3 me-2"></i>
            <span>Informasi pribadi Anda berhasil diperbarui.</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if(session('status') === 'password-updated')
        <div class="alert alert-success alert-dismissible fade show pf-alert mb-4" role="alert">
            <i class="ti ti-shield-check fs-3 me-2"></i>
            <span>Kata sandi akun Anda berhasil diperbarui.</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @error('foto')
        <div class="alert alert-danger alert-dismissible fade show pf-alert mb-4" role="alert">
            <i class="ti ti-alert-circle fs-3 me-2"></i>
            <span>{{ $message }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @enderror

    {{-- Hero Card --}}
    <div class="pf-hero mb-4">
        <div class="pf-hero-banner">
            <i class="ti ti-school pf-banner-cap" aria-hidden="true"></i>
        </div>

        <div class="pf-hero-body">
            <div class="pf-hero-main">
                {{-- Avatar --}}
                <div class="pf-avatar-wrap">
                    <div class="pf-avatar {{ $hasFoto ? '' : 'pf-avatar-empty' }}" id="profileAvatarBox">
                        @if($hasFoto)
                            <img
                                src="{{ $user->foto_url }}"
                                alt="Foto Profil {{ $user->nama }}"
                                id="profilePreview"
                            >
                        @else
                            <i class="ti ti-user" id="profileEmptyIcon" aria-hidden="true"></i>
                            <img src="" alt="Preview Foto Profil" id="profilePreview" class="d-none">
                        @endif
                    </div>

                    <form
                        action="{{ route('profile.photo.update') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        id="photoUploadForm"
                    >
                        @csrf
                        <label
                            for="foto"
                            class="pf-avatar-fab"
                            title="{{ $hasFoto ? 'Ganti Foto Profil' : 'Upload Foto Profil' }}"
                        >
                            <i class="ti ti-camera"></i>
                        </label>
                        <input
                            type="file"
                            name="foto"
                            id="foto"
                            accept="image/jpeg,image/png,image/webp"
                            hidden
                        >
                    </form>
                </div>

                {{-- User Info --}}
                <div class="pf-hero-info">
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                        <h2 class="pf-user-name mb-0">{{ $user->nama }}</h2>
                        <span class="pf-role-pill">
                            <i class="ti ti-school"></i>
                            {{ $roleName }}
                        </span>
                    </div>

                    <div class="pf-meta-row">
                        <span class="pf-meta-item">
                            <i class="ti ti-mail"></i>
                            {{ $user->email }}
                        </span>
                        <span class="pf-meta-dot d-none d-sm-inline"></span>
                        <span class="pf-meta-item">
                            <i class="ti ti-building"></i>
                            {{ $user->nama_sekolah ?: 'Nama sekolah belum diisi' }}
                        </span>
                        @if($user->no_hp)
                            <span class="pf-meta-dot d-none d-sm-inline"></span>
                            <span class="pf-meta-item">
                                <i class="ti ti-phone"></i>
                                {{ $user->no_hp }}
                            </span>
                        @endif
                    </div>

                    {{-- Photo Actions --}}
                    <div class="pf-photo-actions mt-3">
                        <label for="foto" class="pf-btn-outline-sm mb-0">
                            <i class="ti ti-upload"></i>
                            <span>{{ $hasFoto ? 'Ganti Foto' : 'Upload Foto' }}</span>
                        </label>

                        @if($hasFoto)
                            <form action="{{ route('profile.photo.destroy') }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto profil Anda?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="pf-btn-ghost-danger-sm">
                                    <i class="ti ti-trash"></i>
                                    <span>Hapus Foto</span>
                                </button>
                            </form>
                        @endif

                        <span class="pf-photo-hint">JPG, PNG, WEBP · maks. 2 MB</span>
                    </div>
                </div>
            </div>

            {{-- Subscription Status & CTA --}}
            <div class="pf-hero-aside">
                <div class="pf-sub-status {{ $hasActiveSub ? 'is-active' : 'is-inactive' }}">
                    <span class="pf-sub-dot"></span>
                    <div>
                        <div class="pf-sub-label">Status Langganan</div>
                        <div class="pf-sub-text">{{ $hasActiveSub ? 'Aktif' : 'Belum Aktif' }}</div>
                    </div>
                </div>

                <a href="{{ route('guru.langganan.index') }}" class="pf-btn-pkg">
                    <i class="ti ti-crown"></i>
                    <span>{{ $hasActiveSub ? 'Kelola Paket' : 'Lihat Paket' }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Ringkasan Akun (Full-width compact strip) --}}
    <div class="pf-card mb-4">
        <div class="pf-card-head pf-card-head-compact">
            <div class="pf-card-icon orange">
                <i class="ti ti-chart-bar"></i>
            </div>
            <div>
                <h3 class="pf-card-title">Ringkasan Akun</h3>
                <p class="pf-card-desc">Aktivitas dan status keanggotaan Anda.</p>
            </div>
        </div>

        <div class="pf-stats-grid">
            <div class="pf-stat-box">
                <div class="pf-stat-icon red mb-0">
                    <i class="ti ti-download"></i>
                </div>
                <div>
                    <div class="pf-stat-val">{{ number_format($totalUnduhan) }}</div>
                    <div class="pf-stat-lbl">Total Unduhan</div>
                </div>
            </div>

            <div class="pf-stat-box">
                <div class="pf-stat-icon slate mb-0">
                    <i class="ti ti-calendar-event"></i>
                </div>
                <div>
                    <div class="pf-stat-val pf-stat-val-sm">{{ $joinedAt }}</div>
                    <div class="pf-stat-lbl">Bergabung Sejak</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Grid (Balanced side-by-side) --}}
    <div class="row g-4 align-items-stretch">

        {{-- Left Column: Informasi Pribadi --}}
        <div class="col-lg-7">
            <div class="pf-card h-100">
                <div class="pf-card-head">
                    <div class="pf-card-icon red">
                        <i class="ti ti-id"></i>
                    </div>
                    <div>
                        <h3 class="pf-card-title">Informasi Pribadi</h3>
                        <p class="pf-card-desc">Pastikan data diri dan asal sekolah Anda selalu akurat.</p>
                    </div>
                </div>
                <div class="pf-card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </div>

        {{-- Right Column: Keamanan Akun --}}
        <div class="col-lg-5">
            <div class="pf-card h-100">
                <div class="pf-card-head">
                    <div class="pf-card-icon green">
                        <i class="ti ti-shield-lock"></i>
                    </div>
                    <div>
                        <h3 class="pf-card-title">Keamanan Akun</h3>
                        <p class="pf-card-desc">Ganti kata sandi secara berkala untuk menjaga keamanan.</p>
                    </div>
                </div>
                <div class="pf-card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('styles')
<style>
.pf-page {
    padding-bottom: 2.5rem;
    color: var(--guru-text-main, #0f172a);
}

/* Header */
.pf-breadcrumb {
    display: flex;
    align-items: center;
    gap: 0.45rem;
    font-size: 0.8rem;
    color: var(--guru-text-muted, #64748b);
}
.pf-breadcrumb a {
    color: var(--guru-text-muted, #64748b);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.15s ease;
}
.pf-breadcrumb a:hover {
    color: var(--guru-primary, #b7131a);
}
.pf-breadcrumb i {
    font-size: 0.85rem;
    color: #cbd5e1;
}
.pf-breadcrumb span {
    color: var(--guru-primary, #b7131a);
    font-weight: 700;
}
.pf-title {
    font-size: 1.65rem;
    font-weight: 800;
    letter-spacing: -0.025em;
    color: var(--guru-text-main, #0f172a);
}
.pf-subtitle {
    font-size: 0.875rem;
    color: var(--guru-text-muted, #64748b);
}

/* Alerts */
.pf-alert {
    border: none;
    border-radius: 14px;
    padding: 0.9rem 1.15rem;
    display: flex;
    align-items: center;
    font-size: 0.875rem;
    font-weight: 600;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
}

/* Hero Card */
.pf-hero {
    background: #ffffff;
    border: 1px solid #eef2f6;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.05);
}
.pf-hero-banner {
    height: 124px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding-right: 2.5rem;
    background: linear-gradient(120deg, #880d14 0%, #b7131a 48%, #e11d48 100%);
}

.pf-banner-cap {
    font-size: 4.5rem;
    line-height: 1;
    color: rgba(255, 255, 255, 0.9);
    display: inline-block;
    transform-origin: center bottom;
    animation: pfCapFloat 3.6s ease-in-out infinite;
    transition: transform 0.25s ease, color 0.25s ease;
    filter: drop-shadow(0 6px 12px rgba(76, 5, 25, 0.25));
    user-select: none;
    cursor: default;
}

.pf-hero-banner:hover .pf-banner-cap {
    color: #ffffff;
    animation-duration: 1.8s;
}

@keyframes pfCapFloat {
    0%, 100% {
        transform: translateY(0) rotate(-6deg);
    }
    50% {
        transform: translateY(-10px) rotate(6deg);
    }
}

@media (prefers-reduced-motion: reduce) {
    .pf-banner-cap {
        animation: none;
    }
}

.pf-hero-body {
    padding: 0 2rem 1.75rem 2rem;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1.5rem;
    flex-wrap: wrap;
}
.pf-hero-main {
    display: flex;
    align-items: flex-start;
    gap: 1.35rem;
    flex: 1 1 420px;
    min-width: 0;
}

/* Avatar */
.pf-avatar-wrap {
    position: relative;
    margin-top: -54px;
    flex-shrink: 0;
}
.pf-avatar {
    width: 112px;
    height: 112px;
    border-radius: 50%;
    border: 5px solid #ffffff;
    overflow: hidden;
    background: #f1f5f9;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
    display: flex;
    align-items: center;
    justify-content: center;
}
.pf-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.pf-avatar-empty {
    background: linear-gradient(145deg, #f8fafc 0%, #e2e8f0 100%);
    color: #94a3b8;
    font-size: 3rem;
}
.pf-avatar-fab {
    position: absolute;
    right: 2px;
    bottom: 4px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--guru-primary, #b7131a);
    color: #ffffff;
    border: 3px solid #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(183, 19, 26, 0.35);
    transition: transform 0.18s ease, background-color 0.18s ease;
    margin: 0;
}
.pf-avatar-fab:hover {
    background: var(--guru-primary-hover, #9c0f15);
    transform: scale(1.07);
}

/* Hero Info */
.pf-hero-info {
    padding-top: 1rem;
    min-width: 0;
}
.pf-user-name {
    font-size: 1.4rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--guru-text-main, #0f172a);
}
.pf-role-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.25rem 0.7rem;
    border-radius: 9999px;
    background: #fef2f2;
    color: var(--guru-primary, #b7131a);
    border: 1px solid #fecaca;
    font-size: 0.725rem;
    font-weight: 700;
}
.pf-meta-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.45rem 0.75rem;
    margin-top: 0.35rem;
    font-size: 0.84rem;
    color: var(--guru-text-muted, #64748b);
}
.pf-meta-item {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}
.pf-meta-item i {
    color: #94a3b8;
    font-size: 1rem;
}
.pf-meta-dot {
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: #cbd5e1;
}

/* Photo Action Buttons */
.pf-photo-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.55rem;
}
.pf-btn-outline-sm {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.42rem 0.9rem;
    border-radius: 9999px;
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--guru-primary, #b7131a);
    background: #fff5f5;
    border: 1px solid #fecaca;
    cursor: pointer;
    transition: all 0.18s ease;
}
.pf-btn-outline-sm:hover {
    background: var(--guru-primary, #b7131a);
    border-color: var(--guru-primary, #b7131a);
    color: #ffffff;
}
.pf-btn-ghost-danger-sm {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.42rem 0.85rem;
    border-radius: 9999px;
    font-size: 0.78rem;
    font-weight: 600;
    color: #64748b;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    cursor: pointer;
    transition: all 0.18s ease;
}
.pf-btn-ghost-danger-sm:hover {
    color: #dc2626;
    background: #fef2f2;
    border-color: #fecaca;
}
.pf-photo-hint {
    font-size: 0.73rem;
    color: #94a3b8;
}

/* Hero Right Aside */
.pf-hero-aside {
    padding-top: 1rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}
.pf-sub-status {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.55rem 0.95rem;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
}
.pf-sub-status.is-active {
    background: #ecfdf5;
    border-color: #a7f3d0;
}
.pf-sub-status.is-inactive {
    background: #fffbeb;
    border-color: #fde68a;
}
.pf-sub-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    flex-shrink: 0;
}
.pf-sub-status.is-active .pf-sub-dot {
    background: #10b981;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.2);
}
.pf-sub-status.is-inactive .pf-sub-dot {
    background: #f59e0b;
    box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.2);
}
.pf-sub-label {
    font-size: 0.67rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    line-height: 1.1;
}
.pf-sub-text {
    font-size: 0.82rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
}
.pf-btn-pkg {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.68rem 1.2rem;
    border-radius: 9999px;
    background: var(--guru-primary, #b7131a);
    color: #ffffff;
    font-size: 0.825rem;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(183, 19, 26, 0.26);
    transition: all 0.18s ease;
}
.pf-btn-pkg:hover {
    background: var(--guru-primary-hover, #9c0f15);
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(183, 19, 26, 0.34);
}

/* Section Cards */
.pf-card {
    background: #ffffff;
    border: 1px solid #eef2f6;
    border-radius: 20px;
    padding: 1.5rem 1.65rem;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.038);
}
.pf-card-head {
    display: flex;
    align-items: center;
    gap: 0.9rem;
    padding-bottom: 1.1rem;
    margin-bottom: 1.25rem;
    border-bottom: 1px solid #f1f5f9;
}
.pf-card-icon {
    width: 44px;
    height: 44px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    flex-shrink: 0;
}
.pf-card-icon.red { background: #fef2f2; color: #b7131a; }
.pf-card-icon.orange { background: #fff7ed; color: #ea580c; }
.pf-card-icon.green { background: #f0fdf4; color: #16a34a; }
.pf-card-title {
    font-size: 1rem;
    font-weight: 800;
    color: var(--guru-text-main, #0f172a);
    margin: 0 0 0.15rem 0;
}
.pf-card-desc {
    font-size: 0.8rem;
    color: var(--guru-text-muted, #64748b);
    margin: 0;
}

/* Forms */
.pf-label {
    display: block;
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--guru-text-secondary, #475569);
    margin-bottom: 0.42rem;
}
.pf-input-group {
    position: relative;
}
.pf-input-icon {
    position: absolute;
    left: 0.9rem;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 1.1rem;
    pointer-events: none;
}
.pf-input {
    height: 44px;
    padding: 0.55rem 0.95rem 0.55rem 2.55rem;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    font-size: 0.875rem;
    color: var(--guru-text-main, #0f172a);
    transition: all 0.18s ease;
}
.pf-input-pw {
    padding-right: 2.6rem;
}
.pf-input:focus {
    background: #ffffff;
    border-color: var(--guru-primary, #b7131a);
    box-shadow: 0 0 0 3px rgba(183, 19, 26, 0.1);
}
.pf-input.is-invalid {
    border-color: #dc2626;
    background-image: none;
}
.pf-pw-toggle {
    position: absolute;
    right: 0.55rem;
    top: 50%;
    transform: translateY(-50%);
    width: 32px;
    height: 32px;
    border: none;
    background: transparent;
    color: #94a3b8;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: color 0.15s ease, background-color 0.15s ease;
}
.pf-pw-toggle:hover {
    color: var(--guru-text-main, #0f172a);
    background: #e2e8f0;
}
.pf-error {
    margin-top: 0.35rem;
    font-size: 0.77rem;
    font-weight: 600;
    color: #dc2626;
}
.pf-readonly-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 0.5rem;
    min-height: 44px;
    padding: 0.55rem 0.9rem;
    border-radius: 12px;
    border: 1px dashed #cbd5e1;
    background: #f8fafc;
}
.pf-readonly-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.8rem;
    font-weight: 700;
    color: #334155;
}
.pf-security-tip {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    padding: 0.7rem 0.85rem;
    border-radius: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    font-size: 0.76rem;
    color: #64748b;
    line-height: 1.45;
}
.pf-security-tip i {
    color: #0284c7;
    font-size: 1rem;
    margin-top: 1px;
    flex-shrink: 0;
}
.pf-form-footer {
    margin-top: 1.35rem;
    padding-top: 1.15rem;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.75rem;
}
.pf-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    padding: 0.65rem 1.35rem;
    border-radius: 12px;
    border: none;
    background: var(--guru-primary, #b7131a);
    color: #ffffff;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(183, 19, 26, 0.24);
    transition: all 0.18s ease;
}
.pf-btn-primary:hover {
    background: var(--guru-primary-hover, #9c0f15);
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(183, 19, 26, 0.32);
}
.pf-saved-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.8rem;
    font-weight: 700;
    color: #059669;
    background: #ecfdf5;
    padding: 0.35rem 0.75rem;
    border-radius: 9999px;
}

/* Stats Grid */
.pf-card-head-compact {
    padding-bottom: 0.9rem;
    margin-bottom: 1rem;
}
.pf-stats-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
}
.pf-stat-box {
    background: #f8fafc;
    border: 1px solid #eef2f6;
    border-radius: 15px;
    padding: 0.95rem 1.2rem;
    display: flex;
    align-items: center;
    gap: 0.95rem;
    transition: transform 0.18s ease, box-shadow 0.18s ease;
}
.pf-stat-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.05);
}
@media (max-width: 575.98px) {
    .pf-stats-grid {
        grid-template-columns: 1fr;
    }
}
.pf-stat-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    margin-bottom: 0.65rem;
}
.pf-stat-icon.red { background: #fef2f2; color: #b7131a; }
.pf-stat-icon.slate { background: #e2e8f0; color: #475569; }
.pf-stat-val {
    font-size: 1.45rem;
    font-weight: 800;
    color: var(--guru-text-main, #0f172a);
    line-height: 1.15;
    margin-bottom: 0.2rem;
}
.pf-stat-val-sm {
    font-size: 1.15rem;
    padding-top: 0.2rem;
}
.pf-stat-lbl {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--guru-text-muted, #64748b);
}

/* Responsive */
@media (max-width: 767.98px) {
    .pf-hero-banner {
        height: 92px;
    }
    .pf-hero-body {
        padding: 0 1.25rem 1.35rem 1.25rem;
    }
    .pf-hero-main {
        flex-direction: column;
        gap: 0.65rem;
    }
    .pf-avatar-wrap {
        margin-top: -46px;
    }
    .pf-avatar {
        width: 92px;
        height: 92px;
        font-size: 2.4rem;
    }
    .pf-hero-info {
        padding-top: 0.25rem;
    }
    .pf-hero-aside {
        width: 100%;
        padding-top: 0.25rem;
        justify-content: space-between;
    }
    .pf-card {
        padding: 1.25rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Upload foto profil dengan preview instan lalu submit otomatis
    const fotoInput = document.getElementById('foto');
    const photoForm = document.getElementById('photoUploadForm');
    const previewImg = document.getElementById('profilePreview');
    const emptyIcon = document.getElementById('profileEmptyIcon');
    const avatarBox = document.getElementById('profileAvatarBox');

    if (fotoInput && photoForm) {
        fotoInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            if (previewImg) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    previewImg.src = ev.target.result;
                    previewImg.classList.remove('d-none');
                    if (emptyIcon) emptyIcon.classList.add('d-none');
                    if (avatarBox) avatarBox.classList.remove('pf-avatar-empty');
                    photoForm.submit();
                };
                reader.readAsDataURL(file);
            } else {
                photoForm.submit();
            }
        });
    }

    // Toggle tampil/sembunyi kata sandi
    document.querySelectorAll('.pf-pw-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = btn.querySelector('i');
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            if (icon) {
                icon.className = isPassword ? 'ti ti-eye-off' : 'ti ti-eye';
            }
        });
    });
});
</script>
@endpush
