<form method="post" action="{{ route('password.update') }}" class="pf-form">
    @csrf
    @method('put')

    <div class="d-flex flex-column gap-3">
        {{-- Password Saat Ini --}}
        <div>
            <label for="update_password_current_password" class="pf-label">
                Kata Sandi Saat Ini
            </label>
            <div class="pf-input-group">
                <i class="ti ti-lock pf-input-icon"></i>
                <input
                    id="update_password_current_password"
                    name="current_password"
                    type="password"
                    class="form-control pf-input pf-input-pw @if($errors->updatePassword->has('current_password')) is-invalid @endif"
                    placeholder="Masukkan kata sandi saat ini"
                    autocomplete="current-password"
                >
                <button type="button" class="pf-pw-toggle" data-target="update_password_current_password" aria-label="Tampilkan atau sembunyikan kata sandi">
                    <i class="ti ti-eye"></i>
                </button>
            </div>
            @foreach ($errors->updatePassword->get('current_password') as $message)
                <div class="pf-error">{{ $message }}</div>
            @endforeach
        </div>

        {{-- Password Baru --}}
        <div>
            <label for="update_password_password" class="pf-label">
                Kata Sandi Baru
            </label>
            <div class="pf-input-group">
                <i class="ti ti-key pf-input-icon"></i>
                <input
                    id="update_password_password"
                    name="password"
                    type="password"
                    class="form-control pf-input pf-input-pw @if($errors->updatePassword->has('password')) is-invalid @endif"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                >
                <button type="button" class="pf-pw-toggle" data-target="update_password_password" aria-label="Tampilkan atau sembunyikan kata sandi">
                    <i class="ti ti-eye"></i>
                </button>
            </div>
            @foreach ($errors->updatePassword->get('password') as $message)
                <div class="pf-error">{{ $message }}</div>
            @endforeach
        </div>

        {{-- Konfirmasi Password Baru --}}
        <div>
            <label for="update_password_password_confirmation" class="pf-label">
                Konfirmasi Kata Sandi Baru
            </label>
            <div class="pf-input-group">
                <i class="ti ti-shield-check pf-input-icon"></i>
                <input
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    class="form-control pf-input pf-input-pw @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif"
                    placeholder="Ulangi kata sandi baru"
                    autocomplete="new-password"
                >
                <button type="button" class="pf-pw-toggle" data-target="update_password_password_confirmation" aria-label="Tampilkan atau sembunyikan kata sandi">
                    <i class="ti ti-eye"></i>
                </button>
            </div>
            @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                <div class="pf-error">{{ $message }}</div>
            @endforeach
        </div>

        <div class="pf-security-tip">
            <i class="ti ti-info-circle"></i>
            <span>Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol agar akun lebih aman.</span>
        </div>
    </div>

    <div class="pf-form-footer">
        <button type="submit" class="pf-btn-primary">
            <i class="ti ti-lock-check"></i>
            <span>Perbarui Kata Sandi</span>
        </button>

        @if (session('status') === 'password-updated')
            <span class="pf-saved-pill">
                <i class="ti ti-circle-check"></i>
                Kata sandi diperbarui
            </span>
        @endif
    </div>
</form>
