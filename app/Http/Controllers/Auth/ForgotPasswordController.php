<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function create()
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_THROTTLED) {
            return back()->withInput()->withErrors([
                'email' => 'Terlalu sering meminta tautan. Coba lagi sebentar lagi.',
            ]);
        }

        // Pesan sama untuk email terdaftar maupun tidak (mencegah penebakan email)
        return back()->with('status', 'Jika email terdaftar, tautan reset password sudah dikirim.');
    }
}