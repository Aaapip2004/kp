<x-layouts.app>
    <x-slot name="title">
        Tambah Pengguna Baru
    </x-slot>

    <h1 class="h3 mb-4 text-gray-800">Tambah Pengguna Baru</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-user-plus me-2"></i>Formulir Pengguna Baru
            </h6>
        </div>
        <div class="card-body">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="post" action="{{ route('admin.register.store') }}" class="mt-4">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">{{ __('Nama') }}</label>
                    <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required autofocus autocomplete="name">
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('Email') }}</label>
                    <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autocomplete="username">
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <div class="input-group">
                        <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="fas fa-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    <!-- Password Strength Meter -->
                    <div class="mt-2">
                        <div class="progress" style="height: 5px;">
                            <div id="password-strength-bar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <small id="password-strength-text" class="form-text"></small>
                    </div>
                </div>

                <div class="mb-3 p-3 border rounded bg-light">
                    <small class="text-muted">{{ __('Kata sandi harus memenuhi kriteria berikut:') }}</small>
                    <ul class="list-unstyled mt-2 small">
                        <li id="length" class="text-danger"><i class="fas fa-times-circle me-2"></i> {{ __('Minimal 8 karakter') }}</li>
                        <li id="uppercase" class="text-danger"><i class="fas fa-times-circle me-2"></i> {{ __('Setidaknya satu huruf besar') }}</li>
                        <li id="lowercase" class="text-danger"><i class="fas fa-times-circle me-2"></i> {{ __('Setidaknya satu huruf kecil') }}</li>
                        <li id="number" class="text-danger"><i class="fas fa-times-circle me-2"></i> {{ __('Setidaknya satu angka') }}</li>
                        <li id="symbol" class="text-danger"><i class="fas fa-times-circle me-2"></i> {{ __('Setidaknya satu simbol') }}</li>
                    </ul>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">{{ __('Konfirmasi Password') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-control @error('password_confirmation') is-invalid @enderror" required autocomplete="new-password">
                    @error('password_confirmation')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>{{ __('Buat Akun') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Slot untuk script JS kustom --}}
    <x-slot name="scripts">
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const passwordInput = document.getElementById('password');
                const togglePasswordBtn = document.getElementById('togglePassword');
                const togglePasswordIcon = document.getElementById('togglePasswordIcon');
                
                // Elemen untuk strength meter
                const strengthBar = document.getElementById('password-strength-bar');
                const strengthText = document.getElementById('password-strength-text');

                // Fungsi untuk menampilkan/menyembunyikan password
                togglePasswordBtn.addEventListener('click', function () {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    togglePasswordIcon.classList.toggle('fa-eye');
                    togglePasswordIcon.classList.toggle('fa-eye-slash');
                });

                // Objek validator
                const validators = {
                    length: (value) => value.length >= 8,
                    uppercase: (value) => /[A-Z]/.test(value),
                    lowercase: (value) => /[a-z]/.test(value),
                    number: (value) => /[0-9]/.test(value),
                    symbol: (value) => /[^A-Za-z0-9]/.test(value),
                };

                // Fungsi untuk mengupdate strength meter
                const updateStrengthMeter = (password) => {
                    let score = 0;
                    if (validators.length(password)) score++;
                    if (validators.uppercase(password)) score++;
                    if (validators.lowercase(password)) score++;
                    if (validators.number(password)) score++;
                    if (validators.symbol(password)) score++;

                    const width = (score / 5) * 100;
                    let colorClass = 'bg-danger'; // Default: Lemah
                    let text = 'Lemah';

                    if (score >= 4) {
                        colorClass = 'bg-success'; // Kuat
                        text = 'Kuat';
                    } else if (score >= 2) {
                        colorClass = 'bg-warning'; // Sedang
                        text = 'Sedang';
                    }

                    if (password.length === 0) {
                        strengthBar.style.width = '0%';
                        strengthText.textContent = '';
                        return;
                    }
                    
                    strengthBar.style.width = `${width}%`;
                    strengthBar.className = 'progress-bar'; // Reset kelas
                    strengthBar.classList.add(colorClass);
                    
                    strengthText.textContent = `Kekuatan: ${text}`;
                    if (score >= 4) {
                        strengthText.className = 'form-text text-success small';
                    } else if (score >= 2) {
                        strengthText.className = 'form-text text-warning small';
                    } else {
                        strengthText.className = 'form-text text-danger small';
                    }
                };

                // Event listener untuk validasi & strength meter
                passwordInput.addEventListener('keyup', function () {
                    const password = this.value;

                    // Update checklist validasi
                    for (const key in validators) {
                        const requirementLi = document.getElementById(key);
                        const icon = requirementLi.querySelector('i');
                        
                        if (validators[key](password)) {
                            requirementLi.classList.remove('text-danger');
                            requirementLi.classList.add('text-success');
                            icon.classList.remove('fa-times-circle');
                            icon.classList.add('fa-check-circle');
                        } else {
                            requirementLi.classList.remove('text-success');
                            requirementLi.classList.add('text-danger');
                            icon.classList.remove('fa-check-circle');
                            icon.classList.add('fa-times-circle');
                        }
                    }

                    // Update strength meter
                    updateStrengthMeter(password);
                });
            });
        </script>s
    </x-slot>
</x-layouts.app>

