
@extends('guru.layouts.guru')

@section('title', 'Profil Saya')

@section('content')
<div class="profile-page">

    {{-- HEADER --}}
    <div class="profile-heading mb-4">
        <div class="profile-breadcrumb">
            Dashboard <span>›</span> <strong>Profil Saya</strong>
        </div>

        <h2>Profil Saya</h2>
        <p>Kelola informasi akun dan data pribadi Anda.</p>
    </div>


    {{-- IDENTITAS GURU --}}
    <div class="profile-identity-card profile-hero-card mb-4">

        {{-- BANNER MERAH --}}
        <div class="profile-hero-banner"></div>

        <div class="profile-hero-content">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div class="d-flex align-items-center gap-3 flex-wrap">

                    {{-- FOTO PROFIL --}}
                    <div class="profile-photo-wrapper profile-photo-wrapper-hero">

                        <div class="profile-avatar profile-avatar-hero">
                            <img
                                src="{{ $user->foto_url }}"
                                alt="Foto Profil"
                                id="profilePreview"
                            >
                        </div>

                        {{-- FORM GANTI FOTO --}}
                        <form
                            action="{{ route('profile.photo.update') }}"
                            method="POST"
                            enctype="multipart/form-data"
                            class="photo-upload-form photo-upload-form-hero"
                        >
                            @csrf

                            <label
                                for="foto"
                                class="btn-change-photo btn-change-photo-hero"
                                title="Ganti Foto"
                            >
                                <i class="ti ti-camera"></i>
                            </label>

                            <input
                                type="file"
                                name="foto"
                                id="foto"
                                accept="image/jpeg,image/png,image/webp"
                                hidden
                                onchange="this.form.submit()"
                            >
                        </form>

                    </div>


                    {{-- INFORMASI GURU --}}
                    <div class="profile-hero-info">

                        <h3>{{ $user->nama }}</h3>

                        <div class="d-flex align-items-center gap-2 flex-wrap mb-2">

                            <span class="profile-role">
                                <i class="ti ti-school"></i>
                                Guru
                            </span>

                            <span class="profile-email-inline">
                                <i class="ti ti-mail"></i>
                                {{ $user->email }}
                            </span>

                        </div>

                        <div class="profile-school-line">
                            <i class="ti ti-building"></i>
                            {{ $user->nama_sekolah ?: 'Nama sekolah belum diisi' }}
                        </div>

                        @error('foto')
                            <small class="text-danger d-block mt-2">
                                {{ $message }}
                            </small>
                        @enderror

                        @if(session('photo-updated'))
                            <small class="text-success d-block mt-2">
                                {{ session('photo-updated') }}
                            </small>
                        @endif

                    </div>

                </div>


                {{-- STATUS LANGGANAN DAN PAKET --}}
                <div class="d-flex align-items-center gap-2 flex-wrap">

                    @if($user->hasActiveSubscription())

                        <span class="profile-status-badge active">
                            <i class="ti ti-point-filled"></i>
                            Langganan aktif
                        </span>

                    @else

                        <span class="profile-status-badge inactive">
                            <i class="ti ti-point-filled"></i>
                            Langganan tidak aktif
                        </span>

                    @endif

                    <a
                        href="{{ route('guru.langganan.index') }}"
                        class="btn-lihat-paket"
                    >
                        Lihat paket
                    </a>

                </div>

            </div>

        </div>

    </div>


    {{-- KONTEN PROFIL --}}
    <div class="row g-4 align-items-start">


        {{-- INFORMASI PRIBADI --}}
        <div class="col-lg-7">

            <div class="profile-card">

                <div class="profile-card-heading">

                    <div class="profile-heading-icon">
                        <i class="ti ti-user-circle"></i>
                    </div>

                    <div>
                        <h3>Informasi Pribadi</h3>
                        <p>Perbarui informasi akun Anda.</p>
                    </div>

                </div>

                <div class="profile-card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>

            </div>

        </div>


        {{-- KEAMANAN AKUN --}}
        <div class="col-lg-5">

            <div class="profile-card">

                <div class="profile-card-heading">

                    <div class="profile-heading-icon">
                        <i class="ti ti-shield-lock"></i>
                    </div>

                    <div>
                        <h3>Keamanan Akun</h3>
                        <p>Perbarui kata sandi akun Anda.</p>
                    </div>

                </div>

                <div class="profile-card-body">
                    @include('profile.partials.update-password-form')
                </div>

            </div>


            {{-- STATISTIK PENGAJAR --}}
            <div class="profile-card mt-4">

                <div class="profile-card-heading">

                    <div class="profile-heading-icon">
                        <i class="ti ti-chart-bar"></i>
                    </div>

                    <div>
                        <h3>Statistik Pengajar</h3>
                        <p>Ringkasan aktivitas akun Anda.</p>
                    </div>

                </div>


                <div class="profile-stat-grid">

                    {{-- TOTAL UNDUHAN --}}
                    <div class="profile-stat-item">

                        <div class="stat-icon">
                            <i class="ti ti-download"></i>
                        </div>

                        <span>Total Unduhan</span>

                        <strong>
                            {{ $user->riwayatUnduhan()->count() }}
                        </strong>

                    </div>


                    {{-- TAHUN BERGABUNG --}}
                    <div class="profile-stat-item">

                        <div class="stat-icon">
                            <i class="ti ti-calendar"></i>
                        </div>

                        <span>Tahun Bergabung</span>

                        <strong>
                            {{ $user->created_at?->format('Y') ?? '-' }}
                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection


{{-- ==========================================
     CSS HALAMAN PROFIL
========================================== --}}

@push('styles')

<style>

/* ==========================================
   HALAMAN PROFIL
========================================== */

.profile-page {
    padding-bottom: 35px;
    color: #263449;
}


/* ==========================================
   HEADER
========================================== */

.profile-breadcrumb {
    font-size: 12px;
    color: #929bad;
    margin-bottom: 12px;
}

.profile-breadcrumb span {
    margin: 0 7px;
}

.profile-breadcrumb strong {
    color: #bd1722;
    font-weight: 600;
}

.profile-heading h2 {
    font-size: 25px;
    font-weight: 750;
    color: #263449;
    margin-bottom: 5px;
}

.profile-heading p {
    color: #929bad;
    font-size: 13px;
    margin: 0;
}


/* ==========================================
   KARTU IDENTITAS GURU
========================================== */

.profile-identity-card {
    background: #fff;
    border: 1px solid #edf0f4;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 4px 18px rgba(31,41,55,.035);
}


/* ==========================================
   BANNER PROFIL
========================================== */

.profile-hero-card {
    padding: 0;
    overflow: hidden;
    border-radius: 18px;
}

.profile-hero-banner {
    height: 92px;

    background: linear-gradient(
        90deg,
        #c91517 0%,
        #ef2b3a 55%,
        #ff4f7a 100%
    );
}

.profile-hero-content {
    background: #fff;
    padding: 22px 24px 18px;
    position: relative;
}


/* ==========================================
   FOTO PROFIL
========================================== */

.profile-photo-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex-shrink: 0;
}

.profile-photo-wrapper-hero {
    position: relative;
    margin-top: -55px;
}

.profile-avatar {
    width: 85px;
    height: 85px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid #f5eeee;
    flex-shrink: 0;
}

.profile-avatar-hero {
    width: 84px;
    height: 84px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid #fff;
    background: #f7f7f7;
    box-shadow: 0 4px 12px rgba(0,0,0,.08);
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}


/* ==========================================
   TOMBOL GANTI FOTO
========================================== */

.photo-upload-form {
    margin: 0;
    text-align: center;
}

.photo-upload-form-hero {
    position: absolute;
    right: -8px;
    bottom: 8px;
    margin: 0;
}

.btn-change-photo {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-top: 10px;
    padding: 8px 13px;
    border-radius: 8px;
    background: #fff0f0;
    color: #bd1722;
    border: 1px solid #f3d4d6;
    font-size: 11px;
    font-weight: 650;
    cursor: pointer;
    transition: .2s;
}

.btn-change-photo:hover {
    background: #bd1722;
    color: #fff;
}

.btn-change-photo-hero {
    width: 29px;
    height: 29px;
    border-radius: 50%;
    background: #c91c1c;
    color: #fff;
    border: 2px solid #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    cursor: pointer;
    transition: .2s;
    margin: 0;
    padding: 0;
}

.btn-change-photo-hero:hover {
    background: #a91515;
    color: #fff;
}


/* ==========================================
   INFORMASI GURU
========================================== */

.profile-hero-info h3 {
    font-size: 19px;
    font-weight: 750;
    margin-bottom: 5px;
    color: #263449;
}

.profile-role {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #fff2e9;
    color: #bd6b35;
    border-radius: 20px;
    padding: 5px 11px;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 7px;
}

.profile-email-inline {
    font-size: 12px;
    color: #6b7280;
}

.profile-school-line {
    font-size: 12px;
    color: #6b7280;
}

.profile-email-inline i,
.profile-school-line i {
    margin-right: 4px;
}


/* ==========================================
   STATUS LANGGANAN
========================================== */

.profile-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 12px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.profile-status-badge.active {
    background: #eafaf1;
    color: #15965b;
}

.profile-status-badge.inactive {
    background: #fff7df;
    color: #b98200;
}


/* ==========================================
   TOMBOL LIHAT PAKET
========================================== */

.btn-lihat-paket {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #c91c1c;
    color: #fff;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
}

.btn-lihat-paket:hover {
    background: #a91515;
    color: #fff;
    text-decoration: none;
}


/* ==========================================
   KARTU KONTEN
========================================== */

.profile-card {
    background: #fff;
    border: 1px solid #edf0f4;
    border-radius: 16px;
    padding: 22px;
    box-shadow: 0 4px 18px rgba(31,41,55,.035);
}

.profile-card-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid #f0f1f4;
    padding-bottom: 16px;
    margin-bottom: 20px;
}

.profile-heading-icon {
    width: 39px;
    height: 39px;
    border-radius: 11px;
    background: #fff0f0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #bd1722;
    font-size: 20px;
    flex-shrink: 0;
}

.profile-card-heading h3 {
    font-size: 14px;
    font-weight: 750;
    margin: 0 0 4px;
    color: #344054;
}

.profile-card-heading p {
    font-size: 11px;
    color: #929bad;
    margin: 0;
}


/* ==========================================
   FORM PROFIL
========================================== */

.profile-card-body section header h2 {
    display: none;
}

.profile-card-body section header p {
    font-size: 12px;
    color: #8993a4;
    margin-bottom: 18px;
}

.profile-card-body form {
    margin-top: 0 !important;
}

.profile-card-body form > div {
    margin-bottom: 17px;
}

.profile-card-body label {
    display: block;
    font-size: 12px;
    font-weight: 650;
    color: #667085;
    margin-bottom: 7px;
}

.profile-card-body input {
    width: 100%;
    min-height: 42px;
    border: 1px solid #e2e6ed;
    border-radius: 9px;
    padding: 10px 12px;
    font-size: 12px;
    color: #344054;
    background: #fff;
    box-shadow: none;
}

.profile-card-body input:focus {
    border-color: #bd1722;
    outline: none;
    box-shadow: 0 0 0 3px rgba(189,23,34,.08);
}

.profile-card-body button[type="submit"] {
    background: #bd1722;
    border: 1px solid #bd1722;
    color: #fff;
    padding: 10px 19px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 650;
    cursor: pointer;
}

.profile-card-body button[type="submit"]:hover {
    background: #a9121c;
}

.profile-card-body .text-green-600 {
    color: #15965b;
    font-size: 12px;
}


/* ==========================================
   STATISTIK PENGAJAR
========================================== */

.profile-stat-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.profile-stat-item {
    background: #fafbfc;
    border: 1px solid #edf0f4;
    border-radius: 11px;
    padding: 14px;
}

.stat-icon {
    color: #bd1722;
    font-size: 20px;
    margin-bottom: 8px;
}

.profile-stat-item span {
    display: block;
    color: #929bad;
    font-size: 11px;
    margin-bottom: 7px;
}

.profile-stat-item strong {
    color: #263449;
    font-size: 21px;
    font-weight: 750;
}


/* ==========================================
   RESPONSIVE
========================================== */

@media(max-width: 767px) {

    .profile-heading h2 {
        font-size: 22px;
    }

    .profile-hero-banner {
        height: 75px;
    }

    .profile-hero-content {
        padding: 20px 16px;
    }

    .profile-hero-content > .d-flex {
        align-items: flex-start !important;
    }

    .profile-photo-wrapper-hero {
        margin-top: -48px;
    }

    .profile-identity-card {
        padding: 0;
    }

    .profile-card {
        padding: 17px;
    }

    .profile-status-badge {
        margin-top: 10px;
    }

    .profile-stat-grid {
        grid-template-columns: 1fr 1fr;
    }

}

</style>

@endpush
