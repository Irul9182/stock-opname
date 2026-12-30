@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-pencil-square text-warning me-1"></i> Edit Data Petugas Warehouse
                    </h2>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-4">
                    <div class="alert alert-light border small text-muted mb-4">
                        <i class="bi bi-shield-lock text-primary me-1"></i>
                        <strong>Keamanan Kredensial:</strong> Username dan password tidak dapat diubah oleh Admin. Perubahan kredensial login hanya dapat dilakukan sendiri oleh pemilik akun melalui menu <strong>Profil Saya</strong>.
                    </div>

                    <form method="POST" action="{{ route('users.update', $user) }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-medium small">Username (Read-Only)</label>
                            <div class="form-control bg-light text-muted font-monospace">{{ $user->username }}</div>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium small">Nama Lengkap <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                class="form-control @error('name') is-invalid @enderror"
                                required
                                autofocus
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="role" class="form-label fw-medium small">Role <span class="text-danger">*</span></label>
                            <select
                                id="role"
                                name="role"
                                class="form-select @error('role') is-invalid @enderror"
                                required
                            >
                                <option value="petugas_warehouse" {{ old('role', $user->role) === 'petugas_warehouse' ? 'selected' : '' }}>Petugas Warehouse</option>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            <div class="form-text small">Admin tidak diperbolehkan mengubah role pengguna menjadi Supervisor.</div>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('users.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
