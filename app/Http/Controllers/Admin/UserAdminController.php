<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserAdminController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->withCount('pesanans')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")))
            ->when($request->role, fn ($q, $r) => $q->where('role', $r))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.users.index', ['title' => 'User', 'users' => $users]);
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', ['title' => 'User', 'user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'     => 'required|in:admin,customer',
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        if ($user->id === auth()->id() && $data['role'] !== 'admin') {
            return back()->with('error', 'Anda tidak dapat menurunkan role akun Anda sendiri.');
        }

        $user->name  = $data['name'];
        $user->email = $data['email'];
        $user->role  = $data['role'];   // role tidak ada di $fillable (sengaja), set manual

        if (! empty($data['password'])) {
            $user->password = $data['password']; // cast 'hashed'
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        // pesanans.user_id = cascadeOnDelete
        if ($user->pesanans()->exists()) {
            return back()->with('error', 'User punya pesanan dan tidak bisa dihapus.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User dihapus.');
    }
}