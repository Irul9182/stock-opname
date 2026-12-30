@extends('layouts.app')

@section('title', 'Data Pengguna')
@section('page-title', 'Data Pengguna')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <div class="row g-2 align-items-center justify-content-between">
                <div class="col-12 col-md-5">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-people text-primary me-1"></i> Daftar Pengguna Sistem
                    </h2>
                    <div class="small text-muted">Admin hanya dapat mengedit atau menghapus akun Petugas Warehouse. Kredensial diubah mandiri di Profil Saya.</div>
                </div>
                <div class="col-12 col-md-7">
                    <div class="d-flex flex-column flex-sm-row gap-2 justify-content-md-end">
                        <form method="GET" action="{{ route('users.index') }}" class="d-flex gap-2">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                                <input
                                    type="text"
                                    name="search"
                                    value="{{ $search }}"
                                    class="form-control"
                                    placeholder="Cari nama atau username..."
                                >
                                @if ($search !== '')
                                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary" title="Reset pencarian">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                @endif
                            </div>
                            <button type="submit" class="btn btn-outline-primary btn-sm px-3">Cari</button>
                        </form>

                        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center justify-content-center gap-1 text-nowrap">
                            <i class="bi bi-plus-lg"></i>
                            <span>Tambah Pengguna</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th class="ps-3" style="width: 60px;">No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Dibuat</th>
                            <th class="text-end pe-3" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse ($users as $index => $user)
                            @php
                                $badgeClass = match ($user->role) {
                                    'admin' => 'bg-primary',
                                    'petugas_warehouse' => 'bg-info text-dark',
                                    'supervisor' => 'bg-success',
                                    default => 'bg-secondary',
                                };
                                $isCurrentUser = auth()->id() === $user->id;
                            @endphp
                            <tr>
                                <td class="ps-3 text-muted">{{ $users->firstItem() + $index }}</td>
                                <td class="fw-semibold text-dark">
                                    {{ $user->name }}
                                    @if ($isCurrentUser)
                                        <span class="badge text-bg-light border text-primary ms-1">Akun Anda</span>
                                    @endif
                                </td>
                                <td><code>{{ $user->username }}</code></td>
                                <td>
                                    <span class="badge {{ $badgeClass }}">{{ $user->roleLabel() }}</span>
                                </td>
                                <td class="text-muted">{{ $user->created_at?->format('d/m/Y') ?? '-' }}</td>
                                <td class="text-end pe-3">
                                    @if ($user->role === 'petugas_warehouse')
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-warning btn-sm" title="Edit Pengguna">
                                                <i class="bi bi-pencil-square"></i>
                                                <span class="d-none d-xl-inline">Edit</span>
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('users.destroy', $user) }}"
                                                class="d-inline js-swal-confirm"
                                                data-swal-icon="warning"
                                                data-swal-title="Hapus Data Pengguna?"
                                                data-swal-text="Pengguna {{ $user->name }} ({{ $user->username }}) akan dihapus secara permanen."
                                                data-swal-confirm-text="Ya, Hapus"
                                                data-swal-cancel-text="Batal"
                                                data-swal-confirm-color="#dc3545"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Pengguna">
                                                    <i class="bi bi-trash"></i>
                                                    <span class="d-none d-xl-inline">Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    @elseif ($isCurrentUser)
                                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-person-gear me-1"></i>Profil Saya
                                        </a>
                                    @else
                                        <span class="badge text-bg-light border text-muted" title="Akun Admin dan Supervisor dilindungi dari modifikasi oleh Admin">
                                            <i class="bi bi-shield-lock me-1"></i>Dilindungi
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-people fs-2 d-block mb-2 text-secondary"></i>
                                    @if ($search !== '')
                                        Tidak ada pengguna yang cocok dengan kata kunci <strong>"{{ $search }}"</strong>.
                                    @else
                                        Belum ada data pengguna.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($users->hasPages() || $users->total() > 0)
            <div class="card-footer bg-white border-top py-3 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <div class="small text-muted">
                    Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna
                </div>
                <div>
                    {{ $users->links() }}
                </div>
            </div>
        @endif
    </div>
@endsection
