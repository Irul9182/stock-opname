<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Stock Opname RPX Logistic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 265px;
            --sidebar-bg: #0f172a;
            --sidebar-hover: rgba(255, 255, 255, 0.08);
            --sidebar-active: #1d4ed8;
        }
        body {
            background-color: #f1f5f9;
            min-height: 100vh;
        }
        .sidebar-desktop {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            color: #e2e8f0;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
        }
        .sidebar-offcanvas {
            width: var(--sidebar-width) !important;
            background-color: var(--sidebar-bg);
            color: #e2e8f0;
        }
        .sidebar-brand {
            padding: 1.25rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .sidebar-nav .nav-link {
            color: #cbd5e1;
            border-radius: 0.5rem;
            padding: 0.65rem 0.9rem;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            font-size: 0.925rem;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .sidebar-nav .nav-link:hover {
            background-color: var(--sidebar-hover);
            color: #ffffff;
        }
        .sidebar-nav .nav-link.active {
            background-color: var(--sidebar-active);
            color: #ffffff;
        }
        .sidebar-section-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            font-weight: 700;
            padding: 0.75rem 0.9rem 0.35rem;
        }
        .sidebar-footer {
            margin-top: auto;
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        .main-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        @media (min-width: 992px) {
            .main-wrapper {
                margin-left: var(--sidebar-width);
            }
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.8rem 1.5rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $authUser = auth()->user();
        $role = $authUser?->role;

        $roleBadgeClass = match ($role) {
            'admin' => 'bg-primary',
            'petugas_warehouse' => 'bg-info text-dark',
            'supervisor' => 'bg-success',
            default => 'bg-secondary',
        };
    @endphp

    {{-- Sidebar Desktop --}}
    <aside class="sidebar-desktop d-none d-lg-flex">
        <div class="sidebar-brand d-flex align-items-center gap-2">
            <div class="bg-primary bg-gradient text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                <i class="bi bi-boxes fs-5"></i>
            </div>
            <div>
                <div class="fw-bold text-white lh-sm">RPX Logistic</div>
                <div class="small text-secondary" style="font-size: 0.75rem;">Stock Opname System</div>
            </div>
        </div>

        <nav class="sidebar-nav px-3 py-3 flex-grow-1 overflow-auto">
            <div class="sidebar-section-label">Menu Utama</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @if ($role === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            <span>Data Pengguna</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('barangs.index') }}" class="nav-link {{ request()->routeIs('barangs.*') ? 'active' : '' }}">
                            <i class="bi bi-box-seam"></i>
                            <span>Data Barang</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('stock-opnames.index') }}" class="nav-link {{ request()->routeIs('stock-opnames.*') ? 'active' : '' }}">
                            <i class="bi bi-calendar2-check"></i>
                            <span>Jadwal &amp; Rekap Stock Opname</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>Laporan</span>
                        </a>
                    </li>
                @elseif ($role === 'petugas_warehouse')
                    <li class="nav-item">
                        <a href="{{ route('tugas-opname.index') }}" class="nav-link {{ request()->routeIs('tugas-opname.*') ? 'active' : '' }}">
                            <i class="bi bi-clipboard2-check"></i>
                            <span>Tugas Stock Opname</span>
                        </a>
                    </li>
                @elseif ($role === 'supervisor')
                    <li class="nav-item">
                        <a href="{{ route('persetujuan.index') }}" class="nav-link {{ request()->routeIs('persetujuan.*') ? 'active' : '' }}">
                            <i class="bi bi-patch-check"></i>
                            <span>Persetujuan Laporan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>Laporan &amp; Riwayat</span>
                        </a>
                    </li>
                @endif
            </ul>

            <div class="sidebar-section-label mt-2">{{ $role === 'petugas_warehouse' ? 'Akun & Riwayat' : 'Akun' }}</div>
            <ul class="nav flex-column">
                @if ($role === 'petugas_warehouse')
                    <li class="nav-item">
                        <a href="{{ route('riwayat-tugas.index') }}" class="nav-link {{ request()->routeIs('riwayat-tugas.*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat Tugas</span>
                        </a>
                    </li>
                @endif
                <li class="nav-item">
                    <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear"></i>
                        <span>Profil Saya</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="text-truncate pe-2">
                    <div class="small fw-semibold text-white text-truncate">{{ $authUser?->name }}</div>
                    <div class="small text-secondary" style="font-size: 0.75rem;">{{ $authUser?->roleLabel() }}</div>
                </div>
            </div>
            <form
                method="POST"
                action="{{ route('logout') }}"
                class="js-swal-logout"
                data-user-name="{{ $authUser?->name }}"
                data-user-role="{{ $authUser?->roleLabel() }}"
            >
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Sidebar Mobile (Offcanvas) --}}
    <div class="offcanvas offcanvas-start sidebar-offcanvas d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
            <div class="d-flex align-items-center gap-2" id="mobileSidebarLabel">
                <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                    <i class="bi bi-boxes"></i>
                </div>
                <div>
                    <div class="fw-bold text-white lh-sm">RPX Logistic</div>
                    <div class="small text-secondary" style="font-size: 0.72rem;">Stock Opname System</div>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-3">
            <nav class="sidebar-nav flex-grow-1">
                <div class="sidebar-section-label">Menu Utama</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    @if ($role === 'admin')
                        <li class="nav-item">
                            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <i class="bi bi-people"></i>
                                <span>Data Pengguna</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('barangs.index') }}" class="nav-link {{ request()->routeIs('barangs.*') ? 'active' : '' }}">
                                <i class="bi bi-box-seam"></i>
                                <span>Data Barang</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('stock-opnames.index') }}" class="nav-link {{ request()->routeIs('stock-opnames.*') ? 'active' : '' }}">
                                <i class="bi bi-calendar2-check"></i>
                                <span>Jadwal &amp; Rekap Stock Opname</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                                <i class="bi bi-file-earmark-bar-graph"></i>
                                <span>Laporan</span>
                            </a>
                        </li>
                    @elseif ($role === 'petugas_warehouse')
                        <li class="nav-item">
                            <a href="{{ route('tugas-opname.index') }}" class="nav-link {{ request()->routeIs('tugas-opname.*') ? 'active' : '' }}">
                                <i class="bi bi-clipboard2-check"></i>
                                <span>Tugas Stock Opname</span>
                            </a>
                        </li>
                    @elseif ($role === 'supervisor')
                        <li class="nav-item">
                            <a href="{{ route('persetujuan.index') }}" class="nav-link {{ request()->routeIs('persetujuan.*') ? 'active' : '' }}">
                                <i class="bi bi-patch-check"></i>
                                <span>Persetujuan Laporan</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                                <i class="bi bi-file-earmark-bar-graph"></i>
                                <span>Laporan &amp; Riwayat</span>
                            </a>
                        </li>
                    @endif
                </ul>

                <div class="sidebar-section-label mt-2">{{ $role === 'petugas_warehouse' ? 'Akun & Riwayat' : 'Akun' }}</div>
                <ul class="nav flex-column">
                    @if ($role === 'petugas_warehouse')
                        <li class="nav-item">
                            <a href="{{ route('riwayat-tugas.index') }}" class="nav-link {{ request()->routeIs('riwayat-tugas.*') ? 'active' : '' }}">
                                <i class="bi bi-clock-history"></i>
                                <span>Riwayat Tugas</span>
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <i class="bi bi-person-gear"></i>
                            <span>Profil Saya</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="pt-3 border-top border-secondary border-opacity-25">
                <form
                    method="POST"
                    action="{{ route('logout') }}"
                    class="js-swal-logout"
                    data-user-name="{{ $authUser?->name }}"
                    data-user-role="{{ $authUser?->roleLabel() }}"
                >
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Main Content Area --}}
    <div class="main-wrapper">
        <header class="topbar d-flex align-items-center justify-content-between sticky-top">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="h5 fw-bold text-dark mb-0">@yield('page-title', 'Dashboard')</h1>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold small text-dark lh-sm">{{ $authUser?->name }}</div>
                    <span class="badge {{ $roleBadgeClass }}" style="font-size: 0.7rem;">{{ $authUser?->roleLabel() }}</span>
                </div>
                <form
                    method="POST"
                    action="{{ route('logout') }}"
                    class="m-0 js-swal-logout"
                    data-user-name="{{ $authUser?->name }}"
                    data-user-role="{{ $authUser?->roleLabel() }}"
                >
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="d-none d-md-inline">Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white border-top py-3 px-4 text-muted small d-flex justify-content-between flex-wrap gap-2">
            <span>&copy; {{ date('Y') }} RPX Logistic — Sistem Stock Opname</span>
            <span>Login sebagai: <strong>{{ $authUser?->username }}</strong> ({{ $authUser?->roleLabel() }})</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function escapeSwalHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function formatSwalNumber(value) {
            if (value === null || value === undefined || value === '') {
                return '-';
            }
            return Number(value).toLocaleString('id-ID');
        }

        function buildStockOpnameSwalHtml(introText, summary, items) {
            const rowsHtml = items.length > 0
                ? items.map(function (item) {
                    let selisihHtml = '<span class="text-muted">-</span>';
                    if (item.selisih !== null && item.selisih !== undefined) {
                        const selisihNum = Number(item.selisih);
                        if (selisihNum === 0) {
                            selisihHtml = '<span class="fw-bold text-success">0</span>';
                        } else if (selisihNum > 0) {
                            selisihHtml = '<span class="fw-bold text-danger">+' + formatSwalNumber(selisihNum) + '</span>';
                        } else {
                            selisihHtml = '<span class="fw-bold text-danger">' + formatSwalNumber(selisihNum) + '</span>';
                        }
                    }

                    return `
                        <tr>
                            <td class="text-start">
                                <div class="fw-semibold text-dark">${escapeSwalHtml(item.nama_barang)}</div>
                                <div class="text-muted font-monospace" style="font-size: 0.72rem;">${escapeSwalHtml(item.kode_barang)}</div>
                            </td>
                            <td class="text-end text-nowrap">${formatSwalNumber(item.stok_sistem)}</td>
                            <td class="text-end text-nowrap">${formatSwalNumber(item.stok_fisik)}</td>
                            <td class="text-end text-nowrap">${selisihHtml}</td>
                        </tr>
                    `;
                }).join('')
                : '<tr><td colspan="4" class="text-center text-muted py-3">Tidak ada rincian barang.</td></tr>';

            return `
                <p class="text-muted small mb-3">${escapeSwalHtml(introText)}</p>

                <div class="bg-light border rounded-3 p-3 mb-3 text-start">
                    <div class="d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom small">
                        <span class="text-muted"><i class="bi bi-calendar-event me-1"></i>Tanggal Stock Opname</span>
                        <span class="fw-bold text-dark">${escapeSwalHtml(summary.tanggal)}</span>
                    </div>
                    <div class="row g-2 text-start">
                        <div class="col-4">
                            <div class="bg-white border rounded-2 p-2">
                                <div class="text-muted" style="font-size: 0.72rem;">Total Barang</div>
                                <div class="fw-bold fs-6 text-dark">${formatSwalNumber(summary.total_barang)}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-white border border-success-subtle rounded-2 p-2">
                                <div class="text-muted" style="font-size: 0.72rem;">Sesuai</div>
                                <div class="fw-bold fs-6 text-success">${formatSwalNumber(summary.sesuai)}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-white border border-danger-subtle rounded-2 p-2">
                                <div class="text-muted" style="font-size: 0.72rem;">Selisih</div>
                                <div class="fw-bold fs-6 text-danger">${formatSwalNumber(summary.selisih)}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-start">
                    <div class="small fw-semibold text-secondary mb-1">
                        <i class="bi bi-list-ul me-1"></i>Rincian Stok Barang (${items.length} item)
                    </div>
                    <div class="border rounded-3" style="max-height: 200px; overflow-y: auto;">
                        <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.8rem;">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="text-start">Kode &amp; Nama Barang</th>
                                    <th class="text-end text-nowrap">Stok Sistem</th>
                                    <th class="text-end text-nowrap">Stok Fisik</th>
                                    <th class="text-end text-nowrap">Selisih</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${rowsHtml}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        }

        document.addEventListener('submit', function (event) {
            const logoutForm = event.target.closest('form.js-swal-logout');
            if (logoutForm) {
                event.preventDefault();

                const userName = escapeSwalHtml(logoutForm.dataset.userName || 'Pengguna');
                const userRole = escapeSwalHtml(logoutForm.dataset.userRole || '-');

                Swal.fire({
                    icon: 'warning',
                    title: 'Konfirmasi Logout',
                    html: `
                        <div class="bg-light border rounded-3 p-3 mb-3 small">
                            <div class="fw-bold text-dark">${userName}</div>
                            <div class="text-muted">${userRole}</div>
                        </div>
                        <p class="mb-0 text-secondary">Apakah Anda yakin ingin keluar dari sesi ini?</p>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    reverseButtons: true,
                    focusCancel: true,
                }).then(function (result) {
                    if (result.isConfirmed) {
                        HTMLFormElement.prototype.submit.call(logoutForm);
                    }
                });

                return;
            }

            const form = event.target.closest('form.js-swal-confirm');
            if (!form) {
                return;
            }

            event.preventDefault();

            const swalOptions = {
                title: form.dataset.swalTitle || 'Konfirmasi',
                icon: form.dataset.swalIcon || 'question',
                showCancelButton: true,
                confirmButtonText: form.dataset.swalConfirmText || 'Ya, Lanjutkan',
                cancelButtonText: form.dataset.swalCancelText || 'Batal',
                confirmButtonColor: form.dataset.swalConfirmColor || '#0d6efd',
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
                focusCancel: true,
            };

            if (form.dataset.swalSummary && form.dataset.swalItems) {
                try {
                    const summary = JSON.parse(form.dataset.swalSummary);
                    const items = JSON.parse(form.dataset.swalItems);
                    swalOptions.width = '600px';
                    swalOptions.html = buildStockOpnameSwalHtml(
                        form.dataset.swalText || '',
                        summary,
                        items
                    );
                } catch (e) {
                    swalOptions.text = form.dataset.swalText || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                }
            } else {
                swalOptions.text = form.dataset.swalText || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            }

            Swal.fire(swalOptions).then(function (result) {
                if (result.isConfirmed) {
                    HTMLFormElement.prototype.submit.call(form);
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
