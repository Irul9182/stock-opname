@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    @php
        $role = $user->role;

        $roleSubtitle = match ($role) {
            'admin' => 'Kelola data pengguna, master barang, jadwal kegiatan stock opname, serta rekap laporan warehouse.',
            'petugas_warehouse' => 'Pantau jadwal tugas stock opname yang aktif dan catat hasil pemeriksaan stok fisik barang.',
            'supervisor' => 'Tinjau hasil stock opname dan lakukan persetujuan laporan dari tim warehouse.',
            default => 'Selamat datang di Sistem Informasi Stock Opname RPX Logistic.',
        };

        $roleBadgeClass = match ($role) {
            'admin' => 'bg-primary',
            'petugas_warehouse' => 'bg-info text-dark',
            'supervisor' => 'bg-success',
            default => 'bg-secondary',
        };
    @endphp

    {{-- Banner Sapaan --}}
    <div class="card border-0 shadow-sm mb-4 overflow-hidden">
        <div class="card-body p-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: #ffffff;">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <span class="badge {{ $roleBadgeClass }} mb-2">{{ $user->roleLabel() }}</span>
                    <h2 class="h4 fw-bold mb-1">Halo, {{ $user->name }}!</h2>
                    <p class="text-white-50 mb-0 small">{{ $roleSubtitle }}</p>
                </div>
                <div class="text-md-end text-white-50 small">
                    <div><i class="bi bi-person-badge me-1"></i> Username: <strong class="text-white">{{ $user->username }}</strong></div>
                    <div><i class="bi bi-calendar-event me-1"></i> {{ now()->translatedFormat('d F Y') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">Jumlah Barang</div>
                        <div class="h3 fw-bold text-dark mb-0">{{ number_format($totalBarang) }}</div>
                        <div class="small text-muted mt-1">Master data barang</div>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">Total Kegiatan Stock Opname</div>
                        <div class="h3 fw-bold text-dark mb-0">{{ number_format($totalStockOpname) }}</div>
                        <div class="small text-muted mt-1">Seluruh jadwal opname</div>
                    </div>
                    <div class="rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-clipboard2-data fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">Menunggu Persetujuan</div>
                        <div class="h3 fw-bold text-warning mb-0">{{ number_format($menungguPersetujuan) }}</div>
                        <div class="small text-muted mt-1">Perlu verifikasi supervisor</div>
                    </div>
                    <div class="rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            @if ($role === 'admin')
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Total Pengguna</div>
                            <div class="h3 fw-bold text-success mb-0">{{ number_format($totalPengguna) }}</div>
                            <div class="small text-muted mt-1">Akun aktif terdaftar</div>
                        </div>
                        <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                    </div>
                </div>
            @elseif ($role === 'petugas_warehouse')
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Tugas Opname Aktif</div>
                            <div class="h3 fw-bold text-success mb-0">{{ number_format($jadwalAktif) }}</div>
                            <div class="small text-muted mt-1">Dijadwalkan / proses</div>
                        </div>
                        <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                            <i class="bi bi-list-check fs-4"></i>
                        </div>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Laporan Disetujui</div>
                            <div class="h3 fw-bold text-success mb-0">{{ number_format($disetujui) }}</div>
                            <div class="small text-muted mt-1">Telah disahkan supervisor</div>
                        </div>
                        <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                            <i class="bi bi-patch-check fs-4"></i>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Konten Utama Berdasarkan Role --}}
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h3 class="h6 fw-bold mb-0">
                        @if ($role === 'admin')
                            <i class="bi bi-clock-history text-primary me-1"></i> Kegiatan Stock Opname Terbaru
                        @elseif ($role === 'petugas_warehouse')
                            <i class="bi bi-clipboard2-check text-primary me-1"></i> Tugas Stock Opname Terbaru
                        @else
                            <i class="bi bi-patch-check text-primary me-1"></i> Ringkasan Pengajuan &amp; Persetujuan
                        @endif
                    </h3>
                    <span class="badge text-bg-light border">5 Terbaru</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-muted">
                                <tr>
                                    <th class="ps-3">Tanggal Jadwal</th>
                                    <th>Status</th>
                                    <th>Admin Penjadwal</th>
                                    <th>Supervisor</th>
                                    <th class="pe-3">Tanggal Disetujui</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse ($recentStockOpnames as $opname)
                                    @php
                                        $statusClass = match ($opname->status) {
                                            'disetujui' => 'bg-success',
                                            'menunggu_persetujuan', 'menunggu_verifikasi', 'pending' => 'bg-primary',
                                            'hitung_ulang' => 'bg-warning text-dark',
                                            'ditolak' => 'bg-danger',
                                            'proses', 'berlangsung' => 'bg-info text-dark',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="ps-3 fw-medium">{{ $opname->tanggal_jadwal?->format('d/m/Y') ?? '-' }}</td>
                                        <td>
                                            <span class="badge {{ $statusClass }}">
                                                {{ ucwords(str_replace('_', ' ', $opname->status)) }}
                                            </span>
                                        </td>
                                        <td>{{ $opname->admin?->name ?? '-' }}</td>
                                        <td>{{ $opname->supervisor?->name ?? '-' }}</td>
                                        <td class="pe-3">{{ $opname->tanggal_disetujui?->format('d/m/Y H:i') ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-3 d-block mb-2 text-secondary"></i>
                                            Belum ada data kegiatan stock opname saat ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h3 class="h6 fw-bold mb-0">
                        <i class="bi bi-lightning-charge text-warning me-1"></i> Akses Cepat ({{ $user->roleLabel() }})
                    </h3>
                </div>
                <div class="card-body d-flex flex-column gap-2">
                    @if ($role === 'admin')
                        <a href="{{ route('users.index') }}" class="btn btn-outline-primary text-start d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-people me-2"></i> Kelola Data Pengguna</span>
                            <i class="bi bi-chevron-right small"></i>
                        </a>
                        <a href="{{ route('barangs.index') }}" class="btn btn-outline-primary text-start d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-box-seam me-2"></i> Kelola Data Barang</span>
                            <i class="bi bi-chevron-right small"></i>
                        </a>
                        <a href="{{ route('stock-opnames.index') }}" class="btn btn-outline-primary text-start d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-calendar2-check me-2"></i> Jadwal &amp; Rekap Stock Opname</span>
                            <i class="bi bi-chevron-right small"></i>
                        </a>
                        <a href="{{ route('laporan.index') }}" class="btn btn-outline-primary text-start d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-file-earmark-bar-graph me-2"></i> Lihat Laporan</span>
                            <i class="bi bi-chevron-right small"></i>
                        </a>
                    @elseif ($role === 'petugas_warehouse')
                        <a href="{{ route('tugas-opname.index') }}" class="btn btn-outline-primary text-start d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-clipboard2-check me-2"></i> Buka Tugas Stock Opname</span>
                            <i class="bi bi-chevron-right small"></i>
                        </a>
                        <div class="alert alert-light border small text-muted mb-0 mt-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Pastikan jumlah stok fisik diinput sesuai hasil pengecekan aktual di lokasi penyimpanan.
                        </div>
                    @elseif ($role === 'supervisor')
                        <a href="{{ route('persetujuan.index') }}" class="btn btn-outline-success text-start d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-patch-check me-2"></i> Tinjau Persetujuan Laporan</span>
                            <i class="bi bi-chevron-right small"></i>
                        </a>
                        <a href="{{ route('laporan.index') }}" class="btn btn-outline-primary text-start d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan &amp; Riwayat Stock Opname</span>
                            <i class="bi bi-chevron-right small"></i>
                        </a>
                        <div class="alert alert-light border small text-muted mb-0 mt-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Saat ini terdapat <strong>{{ number_format($menungguPersetujuan) }}</strong> laporan yang menunggu persetujuan.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
