<?php

namespace App\Http\Controllers\Cust;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilCustController extends Controller
{
    public function edit()
    {
        $user = auth()->user();

        return view('cust.profil', [
            'title'         => 'Profil',
            'user'          => $user,
            'totalPesanan'  => $user->pesanans()->count(),
            'totalAktif'    => $user->pesanans()->where('status', 'paid')->count(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validateWithBag('profile', [
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            // Mengganti email wajib konfirmasi password
            'konfirmasi_password' => [
                Rule::requiredIf(fn () => $request->input('email') !== $user->email),
                'nullable',
                'current_password',
            ],
        ]);

        $user->update([
            'name'  => $data['name'],
            'email' => $data['email'],
        ]);

        return back()->with('success_profile', 'Informasi akun berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::defaults(), 'different:current_password'],
        ]);

        $user = $request->user();
        $user->update(['password' => $data['password']]); // di-hash oleh cast

        // Keluarkan perangkat lain, sesi ini tetap aktif
        DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('id', '!=', $request->session()->getId())
            ->delete();

        return back()->with('success_password', 'Password berhasil diubah.');
    }
}