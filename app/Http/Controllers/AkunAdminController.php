<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AkunAdminController extends Controller
{
    public function index()
    {
        $admin = User::where('role', 'admin')->orderBy('name')->paginate(10);

        return view('akun.index', compact('admin'));
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create($data + ['role' => 'admin', 'is_active' => true]);

        return back()->with('sukses', 'Akun admin berhasil ditambahkan.');
    }

    public function ubah(Request $request, User $user)
    {
        abort_unless($user->role === 'admin', 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return back()->with('sukses', 'Akun admin berhasil diperbarui.');
    }

    public function toggle(User $user)
    {
        abort_unless($user->role === 'admin', 404);

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('sukses', $user->is_active ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');
    }
}