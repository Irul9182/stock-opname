@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
    @php
        $roleBadgeClass = match ($user->role) {
            'admin' => 'bg-primary',
            'petugas_warehouse' => 'bg-info text-dark',
            'supervisor' => 'bg-success',
            default => 'bg-secondary',
        };
    @endphp

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px;">
                            <i class="bi bi-person-circle fs-2"></i>
                        </div>
                        <div>
                            <h2 class="h5 fw-bold mb-1">{{ $user->name }}</h2>
                            <div class="d-flex align-items-center flex-wrap gap-2 small text-muted">
                                <span>Username: <code class="text-dark">{{ $user->username }}</code></span>
                                <span>&bull;</span>
                                <span class="badge {{ $roleBadgeClass }}">{{ $user->roleLabel() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-sm-end small text-muted">
                        <div>Terdaftar sejak</div>
                        <div class="fw-semibold text-dark">{{ $user->created_at?->format('d F Y') ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h3 class="h6 fw-bold mb-0">
                        <i class="bi bi-person-gear text-primary me-1"></i> Pengaturan Informasi Akun &amp; Keamanan
                    </h3>
                    <div class="small text-muted">Anda dapat memperbarui nama, username, dan password akun Anda secara mandiri.</div>
                </div>

                <div class="card-body p-4">
                    <form
                        method="POST"
                        action="{{ route('profile.update') }}"
                        id="profileUpdateForm"
                        data-original-name="{{ $user->name }}"
                        data-original-username="{{ $user->username }}"
                        novalidate
                    >
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label for="name" class="form-label fw-medium small">Nama Lengkap <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                    required
                                >
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="username" class="form-label fw-medium small">Username <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    value="{{ old('username', $user->username) }}"
                                    class="form-control @error('username') is-invalid @enderror"
                                    required
                                >
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Role ditampilkan read-only untuk mencegah eskalasi hak akses --}}
                        <div class="mb-4">
                            <label class="form-label fw-medium small d-block">Role Akun</label>
                            <div>
                                <span class="badge {{ $roleBadgeClass }} px-3 py-2">{{ $user->roleLabel() }}</span>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="alert alert-light border small text-muted mb-3">
                            <i class="bi bi-shield-lock text-primary me-1"></i>
                            <strong>Verifikasi Keamanan:</strong> Masukkan <strong>Password Saat Ini</strong> apabila Anda mengubah <em>username</em> atau ingin mengganti <em>password</em>. Biarkan kolom password baru kosong jika tidak ingin mengganti password.
                        </div>

                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-medium small">
                                Password Saat Ini <span class="text-muted fw-normal">(Wajib jika mengubah username / password)</span>
                            </label>
                            <div class="input-group">
                                <input
                                    type="password"
                                    id="current_password"
                                    name="current_password"
                                    class="form-control @error('current_password') is-invalid @enderror"
                                    placeholder="Masukkan password saat ini untuk verifikasi"
                                    autocomplete="current-password"
                                >
                                <button class="btn btn-outline-secondary toggle-pwd-btn" type="button" data-target="current_password" title="Lihat/Sembunyikan">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <label for="password" class="form-label fw-medium small">Password Baru (Opsional)</label>
                                <div class="input-group">
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Minimal 8 karakter"
                                        autocomplete="new-password"
                                    >
                                    <button class="btn btn-outline-secondary toggle-pwd-btn" type="button" data-target="password" title="Lihat/Sembunyikan">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="password_confirmation" class="form-label fw-medium small">Konfirmasi Password Baru</label>
                                <div class="input-group">
                                    <input
                                        type="password"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        class="form-control"
                                        placeholder="Ulangi password baru"
                                        autocomplete="new-password"
                                    >
                                    <button class="btn btn-outline-secondary toggle-pwd-btn" type="button" data-target="password_confirmation" title="Lihat/Sembunyikan">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('dashboard') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-primary fw-semibold">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.toggle-pwd-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = document.getElementById(btn.dataset.target);
            const icon = btn.querySelector('i');
            if (!target) return;
            const isPwd = target.type === 'password';
            target.type = isPwd ? 'text' : 'password';
            icon?.classList.toggle('bi-eye', !isPwd);
            icon?.classList.toggle('bi-eye-slash', isPwd);
        });
    });

    const profileForm = document.getElementById('profileUpdateForm');
    profileForm?.addEventListener('submit', function (event) {
        event.preventDefault();

        const origName = profileForm.dataset.originalName || '';
        const origUsername = profileForm.dataset.originalUsername || '';
        const newName = (document.getElementById('name')?.value || '').trim();
        const newUsername = (document.getElementById('username')?.value || '').trim();
        const newPassword = document.getElementById('password')?.value || '';

        const nameChanged = newName !== origName;
        const usernameChanged = newUsername !== origUsername;
        const passwordChanged = newPassword.length > 0;

        const nameSummary = nameChanged
            ? `<span class="text-muted text-decoration-line-through me-1">${escapeSwalHtml(origName)}</span> &rarr; <strong class="text-primary">${escapeSwalHtml(newName || '-')}</strong>`
            : `<span class="text-dark">${escapeSwalHtml(newName || '-')}</span> <span class="badge text-bg-light border text-muted ms-1">Tetap</span>`;

        const usernameSummary = usernameChanged
            ? `<span class="text-muted text-decoration-line-through me-1">${escapeSwalHtml(origUsername)}</span> &rarr; <strong class="text-primary">${escapeSwalHtml(newUsername || '-')}</strong>`
            : `<span class="text-dark">${escapeSwalHtml(newUsername || '-')}</span> <span class="badge text-bg-light border text-muted ms-1">Tetap</span>`;

        const passwordSummary = passwordChanged
            ? '<span class="badge bg-warning text-dark">Ya, password akan diganti</span>'
            : '<span class="badge text-bg-light border text-muted">Tidak diubah</span>';

        const html = `
            <p class="text-muted small mb-3">Periksa kembali ringkasan perubahan profil Anda sebelum disimpan:</p>
            <div class="bg-light border rounded-3 p-3 text-start small">
                <div class="d-flex justify-content-between align-items-start gap-2 pb-2 mb-2 border-bottom">
                    <span class="text-muted">Nama Lengkap</span>
                    <span class="text-end">${nameSummary}</span>
                </div>
                <div class="d-flex justify-content-between align-items-start gap-2 pb-2 mb-2 border-bottom">
                    <span class="text-muted">Username</span>
                    <span class="text-end font-monospace">${usernameSummary}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <span class="text-muted">Password</span>
                    <span>${passwordSummary}</span>
                </div>
            </div>
        `;

        Swal.fire({
            title: 'Simpan Perubahan Profil?',
            html: html,
            icon: 'question',
            width: '540px',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan Perubahan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            focusCancel: true,
        }).then(function (result) {
            if (result.isConfirmed) {
                HTMLFormElement.prototype.submit.call(profileForm);
            }
        });
    });

    @if (session('profile_updated'))
        Swal.fire({
            icon: 'success',
            title: 'Profil Berhasil Diperbarui',
            text: @json(session('success')),
            confirmButtonColor: '#198754',
            confirmButtonText: 'OK',
        });
    @endif
</script>
@endpush
