<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserControllers extends Controller
{
    public function home(Request $request)
    {
        // Check if the authenticated user is an admin
        if (Auth::check() && Auth::user()->usertype === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Redirect regular users to their dashboard view
        return view('dashboard');
    }
}