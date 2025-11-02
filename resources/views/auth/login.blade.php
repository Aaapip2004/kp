<x-layouts.guest>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input 
                id="email" 
                class="form-control @error('email') is-invalid @enderror" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                required 
                autofocus 
                autocomplete="username" 
            />
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            
            {{-- Wrapper dengan Position Relative --}}
            <div class="password-container"> 
                <input 
                    id="password" 
                    type="password" 
                    name="password" 
                    class="form-control @error('password') is-invalid @enderror" 
                    required 
                    autocomplete="current-password" 
                    style="padding-right: 2.5rem;" {{-- Tambahkan padding agar teks tidak tertutup ikon --}}
                />
                
                {{-- Tombol Ikon Mata dengan Position Absolute --}}
                <button 
                    type="button" 
                    id="togglePassword" 
                    class="password-toggle-btn"
                    title="Lihat Password"
                >
                    <i id="eye-icon" class="bi bi-eye"></i> 
                </button>
            </div>
            
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label class="form-check-label" for="remember_me">Remember me</label>
        </div>

        <div class="d-flex align-items-center justify-content-end mt-4">
            @if (Route::has('password.request'))
                <a class="text-sm text-decoration-none text-muted me-3" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif

            <button type="submit" class="btn btn-primary">
                Masuk
            </button>
        </div>
    </form>
</x-layouts.guest>
