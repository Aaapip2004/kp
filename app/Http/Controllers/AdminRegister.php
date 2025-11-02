<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class AdminRegister extends Controller
{
    /**
     * Tampilkan formulir pendaftaran.
     */
    public function create(): View
    {
        return view('admin.register');
    }

    /**
     * Tangani permintaan pendaftaran baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', 
                Rules\Password::defaults()
                    ->min(8)
                    ->mixedCase()
                    ->symbols()
            ],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'usertype' => 'user', // Atur usertype default ke 'user'
        ]);

        return redirect()->route('login')->with('status', 'Akun berhasil dibuat! Silakan masuk.');
    }
}