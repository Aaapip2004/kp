<section>
    <header>
        <h5 class="fw-bold fs-5 mb-1">
            {{ __('Keamanan') }}
        </h5>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="update_password_current_password" class="form-label">{{ __('Kata Sandi Saat Ini') }}</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password" required>
            </div>
            @error('current_password', 'updatePassword')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="update_password_password" class="form-label">{{ __('Kata Sandi Baru') }}</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password" required>
                <button class="btn btn-outline-secondary" type="button" id="toggleNewPassword">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('password', 'updatePassword')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <small class="text-muted">{{ __('Kata sandi harus memiliki:') }}</small>
            <ul class="list-unstyled mt-2">
                <li id="update-uppercase" class="text-danger"><i class="bi bi-x-circle-fill me-2"></i> {{ __('Huruf besar') }}</li>
                <li id="update-lowercase" class="text-danger"><i class="bi bi-x-circle-fill me-2"></i> {{ __('Huruf kecil') }}</li>
                <li id="update-number" class="text-danger"><i class="bi bi-x-circle-fill me-2"></i> {{ __('Angka') }}</li>
                <li id="update-symbol" class="text-danger"><i class="bi bi-x-circle-fill me-2"></i> {{ __('Simbol') }}</li>
                <li id="update-length" class="text-danger"><i class="bi bi-x-circle-fill me-2"></i> {{ __('Minimal 8 karakter') }}</li>
            </ul>
        </div>

        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label">{{ __('Konfirmasi Kata Sandi') }}</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-lock-open"></i></span>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" required>
                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('password_confirmation', 'updatePassword')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex align-items-center gap-4">
            <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>

            @if (session('status') === 'password-updated')
                <p class="text-success mt-2 mb-0">{{ __('Berhasil disimpan.') }}</p>
            @endif
        </div>
    </form>
</section>

<script>
    // Membungkus skrip dalam DOMContentLoaded untuk memastikan elemen ada saat dieksekusi.
    document.addEventListener('DOMContentLoaded', function () {
        
        // ===========================================
        // 1. TOGGLE PASSWORD LOGIC
        // ===========================================
        const toggleNewPassword = document.getElementById('toggleNewPassword');
        const newPasswordInput = document.getElementById('update_password_password');

        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPasswordInput = document.getElementById('update_password_password_confirmation');

        const togglePassword = (toggleButton, inputElement) => {
            if (toggleButton && inputElement) {
                toggleButton.addEventListener('click', function () {
                    const type = inputElement.getAttribute('type') === 'password' ? 'text' : 'password';
                    inputElement.setAttribute('type', type);
                    this.querySelector('i').classList.toggle('bi-eye');
                    this.querySelector('i').classList.toggle('bi-eye-slash');
                });
            }
        };

        togglePassword(toggleNewPassword, newPasswordInput);
        togglePassword(toggleConfirmPassword, confirmPasswordInput);

        // ===========================================
        // 2. PASSWORD STRENGTH INDICATOR LOGIC
        // ===========================================
        
        const passwordInput = document.getElementById('update_password_password');
        const uppercase = document.getElementById('update-uppercase');
        const lowercase = document.getElementById('update-lowercase');
        const number = document.getElementById('update-number');
        const symbol = document.getElementById('update-symbol');
        const length = document.getElementById('update-length');

        const indicators = { uppercase, lowercase, number, symbol, length };

        const toggleClass = (element, condition) => {
            if (!element) return;
            const icon = element.querySelector('i');
            element.classList.toggle('text-danger', !condition);
            element.classList.toggle('text-success', condition);
            icon.classList.toggle('bi-x-circle-fill', !condition);
            icon.classList.toggle('bi-check-circle-fill', condition);
        };

        if (passwordInput) {
            passwordInput.addEventListener('keyup', function() {
                const value = passwordInput.value;

                toggleClass(indicators.uppercase, /[A-Z]/.test(value));
                toggleClass(indicators.lowercase, /[a-z]/.test(value));
                toggleClass(indicators.number, /[0-9]/.test(value));
                toggleClass(indicators.symbol, /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?~`]/.test(value));
                toggleClass(indicators.length, value.length >= 8);
            });
        }
 });
</script>
