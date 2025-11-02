<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>PT Samudera Rejeki Perkasa</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}"> 
        <style>
            .sidebar {
                width: 280px;
                min-width: 280px;
            }

            @media (max-width: 991.98px) {
                .sidebar {
                    width: 100%;
                    min-width: 100%;
                }
            }
                .mobile-header-logo {
                width: 32px; /* Lebar tetap */
                height: 32px; /* Tinggi tetap */
                object-fit: contain; /* Penting: agar gambar tidak terdistorsi dan proporsinya terjaga */
                /* Jika Anda ingin logo terlihat bulat, tambahkan: */
                /* border-radius: 50%; */
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="d-flex min-vh-100 bg-light">
            <x-layouts.navigation />

            <div class="w-100 d-lg-none p-3 shadow-sm bg-white fixed-top">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ url('/') }}" class="text-decoration-none text-dark d-flex align-items-center">
                        <img src="{{ asset('image/foto-2.png') }}" alt="Logo PT. Samudera Rejeki Perkasa" class="me-2 mobile-header-logo">
                        <span class="fs-6 fw-bold">PT SRP</span>
                    </a>
                    
                    <button class="btn btn-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                </div>
            </div>

            <main class="flex-grow-1 overflow-auto" style="padding-top: 1.5rem !important;"> 
                <div class="container px-4">
                    @isset($header)
                        <header class="bg-white shadow-sm mb-4 rounded">
                            <div class="py-4 px-4">
                                {{ $header }}
                            </div>
                        </header>
                    @endisset
                    {{ $slot }}
                </div>
            </main>
        </div>

        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.querySelector('i').classList.toggle('bi-eye');
            this.querySelector('i').classList.toggle('bi-eye-slash');
        });

        // Fungsionalitas Indikator Kata Sandi
        const passwordInput = document.getElementById('password');
        const uppercase = document.getElementById('uppercase');
        const lowercase = document.getElementById('lowercase');
        const number = document.getElementById('number');
        const symbol = document.getElementById('symbol');
        const length = document.getElementById('length');

        passwordInput.addEventListener('keyup', function() {
            const value = passwordInput.value;

            // Huruf besar
            if (/[A-Z]/.test(value)) {
                uppercase.classList.remove('text-danger');
                uppercase.classList.add('text-success');
                uppercase.querySelector('i').classList.remove('bi-x-circle-fill');
                uppercase.querySelector('i').classList.add('bi-check-circle-fill');
            } else {
                uppercase.classList.remove('text-success');
                uppercase.classList.add('text-danger');
                uppercase.querySelector('i').classList.remove('bi-check-circle-fill');
                uppercase.querySelector('i').classList.add('bi-x-circle-fill');
            }

            // Huruf kecil
            if (/[a-z]/.test(value)) {
                lowercase.classList.remove('text-danger');
                lowercase.classList.add('text-success');
                lowercase.querySelector('i').classList.remove('bi-x-circle-fill');
                lowercase.querySelector('i').classList.add('bi-check-circle-fill');
            } else {
                lowercase.classList.remove('text-success');
                lowercase.classList.add('text-danger');
                lowercase.querySelector('i').classList.remove('bi-check-circle-fill');
                lowercase.querySelector('i').classList.add('bi-x-circle-fill');
            }

            // Angka
            if (/[0-9]/.test(value)) {
                number.classList.remove('text-danger');
                number.classList.add('text-success');
                number.querySelector('i').classList.remove('bi-x-circle-fill');
                number.querySelector('i').classList.add('bi-check-circle-fill');
            } else {
                number.classList.remove('text-success');
                number.classList.add('text-danger');
                number.querySelector('i').classList.remove('bi-check-circle-fill');
                number.querySelector('i').classList.add('bi-x-circle-fill');
            }

            // Simbol
            if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?~`]/.test(value)) {
                symbol.classList.remove('text-danger');
                symbol.classList.add('text-success');
                symbol.querySelector('i').classList.remove('bi-x-circle-fill');
                symbol.querySelector('i').classList.add('bi-check-circle-fill');
            } else {
                symbol.classList.remove('text-success');
                symbol.classList.add('text-danger');
                symbol.querySelector('i').classList.remove('bi-check-circle-fill');
                symbol.querySelector('i').classList.add('bi-x-circle-fill');
            }
            
            // Panjang Minimal
            if (value.length >= 8) {
                length.classList.remove('text-danger');
                length.classList.add('text-success');
                length.querySelector('i').classList.remove('bi-x-circle-fill');
                length.querySelector('i').classList.add('bi-check-circle-fill');
            } else {
                length.classList.remove('text-success');
                length.classList.add('text-danger');
                length.querySelector('i').classList.remove('bi-check-circle-fill');
                length.querySelector('i').classList.add('bi-x-circle-fill');
            }
        });
    </script>
  </body>
</html>