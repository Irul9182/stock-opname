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
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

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
            'username.unique' => 'Username sudah dipakai akun lain.',
            'current_password.required' => 'Password saat ini wajib diisi jika mengubah username atau password.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.min' => 'Password baru minimal 8 karakter.',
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
            $changes[] = 'password diganti';
            $updateData['password'] = Hash::make($validated['password']);
        }

        if ($updateData === []) {
            return redirect()
                ->route('profile.edit')
                ->with('success', 'Tidak ada perubahan yang disimpan.');
        }

        // Kolom role sengaja tidak disertakan agar tidak bisa diubah dari form profil.
        $user->update($updateData);

        ActivityLog::record(
            $user->id,
            'ubah_profil',
            'Mengubah profil: ' . implode(', ', $changes) . '.'
        );

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.')
            ->with('profile_updated', true);
    }
}
