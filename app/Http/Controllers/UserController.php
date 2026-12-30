<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Menampilkan daftar seluruh pengguna.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'search' => $search,
        ]);
    }

    /**
     * Menampilkan form tambah pengguna baru (hanya role admin atau petugas_warehouse).
     */
    public function create(): View
    {
        return view('users.create');
    }

    /**
     * Menyimpan data pengguna baru. Admin tidak boleh membuat akun supervisor.
     */
    public function store(Request $request): RedirectResponse
    {
        abort_if(
            $request->input('role') === 'supervisor',
            403,
            'Admin tidak memiliki izin untuk membuat akun dengan role Supervisor.'
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'username' => ['required', 'string', 'max:191', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'petugas_warehouse'])],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan, silakan pilih username lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required' => 'Role pengguna wajib dipilih.',
            'role.in' => 'Role yang diperbolehkan hanya Admin atau Petugas Warehouse.',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit pengguna (hanya diperbolehkan untuk akun petugas_warehouse).
     */
    public function edit(Request $request, User $user): View
    {
        $this->ensureAdminCanManageTarget($user);

        return view('users.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Memperbarui data pengguna petugas_warehouse (tanpa mengubah username/password dan tidak bisa ke supervisor).
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureAdminCanManageTarget($user);

        abort_if(
            $request->input('role') === 'supervisor',
            403,
            'Admin tidak diperbolehkan mengubah role pengguna menjadi Supervisor.'
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'role' => ['required', Rule::in(['petugas_warehouse', 'admin'])],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'role.required' => 'Role pengguna wajib dipilih.',
            'role.in' => 'Role yang diperbolehkan hanya Petugas Warehouse atau Admin.',
        ]);

        // Username & password tidak boleh diubah oleh Admin; hanya pemilik akun yang bisa mengubahnya di Profil Saya.
        $user->update([
            'name' => $validated['name'],
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus data pengguna (hanya akun petugas_warehouse yang boleh dihapus Admin).
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if(
            $user->id === $request->user()->id,
            403,
            'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.'
        );

        $this->ensureAdminCanManageTarget($user);

        $userName = $user->name;
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', "Pengguna \"{$userName}\" berhasil dihapus.");
    }

    /**
     * Mengunci akses agar Admin tidak dapat mengedit atau menghapus akun Supervisor maupun akun Admin.
     */
    private function ensureAdminCanManageTarget(User $targetUser): void
    {
        if (in_array($targetUser->role, ['supervisor', 'admin'], true)) {
            abort(403, 'Akses ditolak. Admin tidak diperbolehkan mengedit, mengubah kredensial, atau menghapus akun Admin maupun Supervisor.');
        }
    }
}
