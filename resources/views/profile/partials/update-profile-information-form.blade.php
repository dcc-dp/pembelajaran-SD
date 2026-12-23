<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}" class="pf-form">
    @csrf
    @method('patch')

    <div class="row g-3">
        {{-- Nama Lengkap --}}
        <div class="col-12">
            <label for="nama" class="pf-label">
                Nama Lengkap <span class="text-danger">*</span>
            </label>
            <div class="pf-input-group">
                <i class="ti ti-user pf-input-icon"></i>
                <input
                    id="nama"
                    name="nama"
                    type="text"
                    class="form-control pf-input @error('nama') is-invalid @enderror"
                    value="{{ old('nama', $user->nama) }}"
                    placeholder="Masukkan nama lengkap Anda"
                    required
                    autocomplete="name"
                >
            </div>
            @error('nama')
                <div class="pf-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="col-md-6">
            <label for="email" class="pf-label">
                Alamat Email <span class="text-danger">*</span>
            </label>
            <div class="pf-input-group">
                <i class="ti ti-mail pf-input-icon"></i>
                <input
                    id="email"
                    name="email"
                    type="email"
                    class="form-control pf-input @error('email') is-invalid @enderror"
                    value="{{ old('email', $user->email) }}"
                    placeholder="nama@email.com"
                    required
                    autocomplete="username"
                >
            </div>
            @error('email')
                <div class="pf-error">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 small text-secondary">
                    Email Anda belum diverifikasi.
                    <button form="send-verification" class="btn btn-link p-0 align-baseline small text-decoration-underline">
                        Kirim ulang email verifikasi
                    </button>
                    @if (session('status') === 'verification-link-sent')
                        <div class="text-success mt-1 fw-medium">
                            Tautan verifikasi baru telah dikirim ke email Anda.
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- No. HP --}}
        <div class="col-md-6">
            <label for="no_hp" class="pf-label">
                No. HP / WhatsApp <span class="text-danger">*</span>
            </label>
            <div class="pf-input-group">
                <i class="ti ti-phone pf-input-icon"></i>
                <input
                    id="no_hp"
                    name="no_hp"
                    type="text"
                    class="form-control pf-input @error('no_hp') is-invalid @enderror"
                    value="{{ old('no_hp', $user->no_hp) }}"
                    placeholder="08xxxxxxxxxx"
                    required
                    autocomplete="tel"
                >
            </div>
            @error('no_hp')
                <div class="pf-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Nama Sekolah --}}
        <div class="col-12">
            <label for="nama_sekolah" class="pf-label">
                Nama Sekolah <span class="text-danger">*</span>
            </label>
            <div class="pf-input-group">
                <i class="ti ti-building pf-input-icon"></i>
                <input
                    id="nama_sekolah"
                    name="nama_sekolah"
                    type="text"
                    class="form-control pf-input @error('nama_sekolah') is-invalid @enderror"
                    value="{{ old('nama_sekolah', $user->nama_sekolah) }}"
                    placeholder="Contoh: SDN 01 Menteng"
                    required
                    autocomplete="organization"
                >
            </div>
            @error('nama_sekolah')
                <div class="pf-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Role (Read-only) --}}
        <div class="col-12">
            <label class="pf-label">Peran Akun</label>
            <div class="pf-readonly-box">
                <span class="pf-readonly-badge">
                    <i class="ti ti-school"></i>
                    {{ $user->roles->first()?->name ?? 'Guru' }}
                </span>
                <span class="text-secondary small">Ditetapkan secara otomatis oleh sistem.</span>
            </div>
        </div>
    </div>

    <div class="pf-form-footer">
        <button type="submit" class="pf-btn-primary">
            <i class="ti ti-device-floppy"></i>
            <span>Simpan Perubahan</span>
        </button>

        @if (session('status') === 'profile-updated')
            <span class="pf-saved-pill">
                <i class="ti ti-circle-check"></i>
                Perubahan tersimpan
            </span>
        @endif
    </div>
</form>
