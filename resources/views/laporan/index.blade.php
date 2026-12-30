@extends('layouts.app')

@section('title', 'Laporan & Riwayat Stock Opname')
@section('page-title', 'Laporan & Riwayat Stock Opname')

@section('content')
    {{-- Filter & Pencarian --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="{{ route('laporan.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <label for="tanggal_dari" class="form-label small fw-semibold text-secondary mb-1">Dari Tanggal</label>
                        <input
                            type="date"
                            id="tanggal_dari"
                            name="tanggal_dari"
                            value="{{ $tanggalDari }}"
                            class="form-control form-control-sm"
                        >
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <label for="tanggal_sampai" class="form-label small fw-semibold text-secondary mb-1">Sampai Tanggal</label>
                        <input
                            type="date"
                            id="tanggal_sampai"
                            name="tanggal_sampai"
                            value="{{ $tanggalSampai }}"
                            class="form-control form-control-sm"
                        >
                    </div>

                    <div class="col-12 col-lg-4">
                        <label for="search" class="form-label small fw-semibold text-secondary mb-1">Cari Riwayat (Tanggal / Status)</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input
                                type="text"
                                id="search"
                                name="search"
                                value="{{ $search }}"
                                class="form-control"
                                placeholder="Contoh: disetujui, proses, 2026-12-25..."
                            >
                        </div>
                    </div>

                    <div class="col-12 col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                        @if ($tanggalDari !== '' || $tanggalSampai !== '' || $search !== '')
                            <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Riwayat Laporan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h2 class="h6 fw-bold mb-0">
                    <i class="bi bi-file-earmark-bar-graph text-primary me-1"></i> Riwayat Kegiatan Stock Opname
                </h2>
                <div class="small text-muted">Lihat rincian hasil pemeriksaan atau cetak laporan dalam format PDF.</div>
            </div>
            <span class="badge text-bg-light border">{{ $stockOpnames->total() }} riwayat</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th class="ps-3" style="width: 55px;">No</th>
                            <th>Tanggal Pemeriksaan</th>
                            <th>Admin</th>
                            <th>Ringkasan Barang</th>
                            <th>Status</th>
                            <th>Supervisor &amp; Tgl Disetujui</th>
                            <th class="text-end pe-3" style="width: 215px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse ($stockOpnames as $index => $opname)
                            @php
                                $statusBadge = match ($opname->status) {
                                    'dijadwalkan' => ['bg-secondary', 'Dijadwalkan'],
                                    'proses' => ['bg-info text-dark', 'Proses'],
                                    'hitung_ulang' => ['bg-warning text-dark', 'Hitung Ulang'],
                                    'menunggu_persetujuan' => ['bg-primary', 'Menunggu Persetujuan'],
                                    'disetujui' => ['bg-success', 'Disetujui'],
                                    'ditolak' => ['bg-danger', 'Ditolak'],
                                    default => ['bg-secondary', ucwords(str_replace('_', ' ', $opname->status))],
                                };
                            @endphp
                            <tr>
                                <td class="ps-3 text-muted">{{ $stockOpnames->firstItem() + $index }}</td>
                                <td class="fw-semibold text-dark">
                                    <i class="bi bi-calendar-event text-primary me-1"></i>
                                    {{ $opname->tanggal_jadwal?->format('d/m/Y') ?? '-' }}
                                    <div class="text-muted fw-normal" style="font-size: 0.75rem;">Laporan #{{ $opname->id }}</div>
                                </td>
                                <td>{{ $opname->admin?->name ?? '-' }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="badge text-bg-light border text-dark">{{ $opname->details_count }} Total</span>
                                        @if ($opname->sesuai_count > 0)
                                            <span class="badge bg-success">{{ $opname->sesuai_count }} Sesuai</span>
                                        @endif
                                        @if ($opname->selisih_count > 0)
                                            <span class="badge bg-danger">{{ $opname->selisih_count }} Selisih</span>
                                        @endif
                                        @if ($opname->hitung_ulang_count > 0)
                                            <span class="badge bg-warning text-dark">{{ $opname->hitung_ulang_count }} Hitung Ulang</span>
                                        @endif
                                        @if ($opname->belum_diperiksa_count > 0)
                                            <span class="badge bg-secondary">{{ $opname->belum_diperiksa_count }} Belum Diperiksa</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $statusBadge[0] }}">{{ $statusBadge[1] }}</span>
                                </td>
                                <td class="text-muted">
                                    <div>{{ $opname->supervisor?->name ?? '-' }}</div>
                                    @if ($opname->tanggal_disetujui)
                                        <div style="font-size: 0.75rem;">{{ $opname->tanggal_disetujui->format('d/m/Y H:i') }}</div>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('laporan.show', $opname) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye me-1"></i>Detail
                                        </a>
                                        <a href="{{ route('laporan.pdf', $opname) }}" class="btn btn-danger btn-sm">
                                            <i class="bi bi-file-earmark-pdf me-1"></i>Unduh PDF
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-file-earmark-x fs-2 d-block mb-2 text-secondary"></i>
                                    Tidak ditemukan riwayat stock opname sesuai filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($stockOpnames->hasPages() || $stockOpnames->total() > 0)
            <div class="card-footer bg-white border-top py-3 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <div class="small text-muted">
                    Menampilkan {{ $stockOpnames->firstItem() ?? 0 }}–{{ $stockOpnames->lastItem() ?? 0 }} dari {{ $stockOpnames->total() }} riwayat
                </div>
                <div>
                    {{ $stockOpnames->links() }}
                </div>
            </div>
        @endif
    </div>
@endsection
