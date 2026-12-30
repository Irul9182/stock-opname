<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman Profil Saya untuk user yang sedang login.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Memperbarui profil akun milik sendiri (name, username, dan opsional password).
     * Kolom role tidak pernah boleh diubah melalui form ini.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $newName = trim((string) $request->input('name', ''));
        $newUsername = trim((string) $request->input('username', ''));
        $isUsernameChanged = $newUsername !== $user->username;
        $isPasswordFilled = $request->filled('password');

        $rules = [
            'name' => ['required', 'string', 'max:191'],
            'username' => ['required', 'string', 'max:191', Rule::unique('users', 'username')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if ($isUsernameChanged || $isPasswordFilled) {
            $rules['current_password'] = ['required', 'string', 'current_password'];
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'current_password.required' => 'Password saat ini wajib diisi untuk menyimpan perubahan username atau password.',
            'current_password.current_password' => 'Password saat ini yang Anda masukkan salah.',
            'password.min' => 'Password baru minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $changes = [];
        $updateData = [];

        if ($validated['name'] !== $user->name) {
            $changes[] = "nama (\"{$user->name}\" -> \"{$validated['name']}\")";
            $updateData['name'] = $validated['name'];
        }

        if ($validated['username'] !== $user->username) {
            $changes[] = "username (\"{$user->username}\" -> \"{$validated['username']}\")";
            $updateData['username'] = $validated['username'];
        }

        if ($isPasswordFilled) {
            $changes[] = 'password diperbarui';
            $updateData['password'] = Hash::make($validated['password']);
        }

        if ($updateData === []) {
            return redirect()
                ->route('profile.edit')
                ->with('success', 'Tidak ada perubahan pada informasi akun Anda.');
        }

        // Hanya izinkan pembaruan atribut yang aman; role tidak pernah diubah di sini.
        $user->update($updateData);

        ActivityLog::record(
            $user->id,
            'ubah_profil',
            'Memperbarui informasi akun sendiri: ' . implode(', ', $changes) . '.'
        );

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profil akun Anda berhasil diperbarui.')
            ->with('profile_updated', true);
    }
}
