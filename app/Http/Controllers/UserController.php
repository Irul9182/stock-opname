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

    public function create(): View
    {
        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_if(
            $request->input('role') === 'supervisor',
            403,
            'Admin tidak boleh membuat akun Supervisor.'
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'username' => ['required', 'string', 'max:191', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'petugas_warehouse'])],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah dipakai.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role hanya boleh Admin atau Petugas Warehouse.',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(Request $request, User $user): View
    {
        $this->ensureAdminCanManageTarget($user);

        return view('users.edit', [
            'user' => $user,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureAdminCanManageTarget($user);

        abort_if(
            $request->input('role') === 'supervisor',
            403,
            'Admin tidak boleh mengubah role menjadi Supervisor.'
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'role' => ['required', Rule::in(['petugas_warehouse', 'admin'])],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role hanya boleh Petugas Warehouse atau Admin.',
        ]);

        // Kredensial (username/password) hanya boleh diubah pemilik akun lewat Profil Saya.
        $user->update([
            'name' => $validated['name'],
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if(
            $user->id === $request->user()->id,
            403,
            'Tidak bisa menghapus akun sendiri.'
        );

        $this->ensureAdminCanManageTarget($user);

        $userName = $user->name;
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', "Pengguna \"{$userName}\" dihapus.");
    }

    private function ensureAdminCanManageTarget(User $targetUser): void
    {
        if (in_array($targetUser->role, ['supervisor', 'admin'], true)) {
            abort(403, 'Admin tidak boleh mengubah atau menghapus akun Admin maupun Supervisor.');
        }
    }
}
