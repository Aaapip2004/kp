<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>PT Samudera Rejeki Perkasa</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

<style>
    /* Custom CSS for the login page */
    body {
        /* GANTI PATH INI DENGAN NAMA FILE FOTO ANDA */
        background: url('{{ asset('image/foto-1.png') }}'); 
        
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed; /* Menambahkan efek keren agar gambar tidak bergerak saat scroll */
    }
    .login-container {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding-top: 6rem;
        padding-bottom: 6rem;
    }
    .login-box-glass {
        backdrop-filter: blur(10px);
        background-color: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        /* Warna teks gelap agar terbaca di atas background semi-terang */
        color: #333; 
    }
    
    /* OVERRIDE: Memastikan semua teks di dalam kotak gelap */
    .text-gray-600, .form-label, .form-check-label { 
        color: #333 !important;
    }

    /* --- CSS Kustom untuk Ikon Mata (Tanpa Input Group) --- */
    .password-container {
        position: relative;
    }
    .password-toggle-btn {
        position: absolute;
        top: 50%; /* Posisikan di tengah secara vertikal */
        right: 0.75rem; /* Jarak dari tepi kanan */
        transform: translateY(-50%); /* Penyesuaian tengah vertikal yang akurat */
        cursor: pointer;
        border: none;
        background: none;
        padding: 0;
        color: #6c757d; /* Warna ikon Bootstrap default */
    }
</style>
</head>
<body class="font-sans antialiased">
    <div class="login-container">
        <div class="w-full sm:max-w-md px-6 py-4 overflow-hidden sm:rounded-lg login-box-glass">
            {{ $slot }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        @push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password'); 
        const icon = togglePassword ? togglePassword.querySelector('i') : null;

        if (togglePassword && passwordInput && icon) {
            togglePassword.addEventListener('click', function (e) {
                e.preventDefault(); 
                
                // Toggle tipe input
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
    
                // Ganti ikon Bootstrap
                if (type === 'text') {
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash'); // Mata tertutup
                } else {
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye'); // Mata terbuka
                }
            });
        }
    });
</script>
@endpush
    @stack('scripts')
</body>
</html>
