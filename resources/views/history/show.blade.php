@extends('layouts.app')

@section('title', 'Detail Riwayat Tugas')
@section('page-title', 'Detail Riwayat Tugas')

@section('content')
    @php
        $statusBadge = match ($stockOpname->status) {
            'dijadwalkan' => ['bg-secondary', 'Dijadwalkan'],
            'proses' => ['bg-info text-dark', 'Proses'],
            'hitung_ulang' => ['bg-warning text-dark', 'Hitung Ulang'],
            'menunggu_persetujuan' => ['bg-primary', 'Menunggu Persetujuan'],
            'disetujui' => ['bg-success', 'Disetujui'],
            'ditolak' => ['bg-danger', 'Ditolak'],
            default => ['bg-secondary', ucwords(str_replace('_', ' ', $stockOpname->status))],
        };
    @endphp

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge {{ $statusBadge[0] }} fs-6">{{ $statusBadge[1] }}</span>
                    <span class="text-muted small">Jadwal #{{ $stockOpname->id }}</span>
                </div>
                <h2 class="h5 fw-bold mb-1">
                    Riwayat Pemeriksaan — {{ $stockOpname->tanggal_jadwal?->format('d F Y') ?? '-' }}
                </h2>
                <div class="small text-muted d-flex flex-wrap gap-3">
                    <span><i class="bi bi-person me-1"></i> Admin: <strong>{{ $stockOpname->admin?->name ?? '-' }}</strong></span>
                    <span><i class="bi bi-patch-check me-1"></i> Supervisor: <strong>{{ $stockOpname->supervisor?->name ?? '-' }}</strong></span>
                </div>
            </div>
            <a href="{{ route('riwayat-tugas.index') }}" class="btn btn-outline-secondary btn-sm align-self-start">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Tugas
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
            <h3 class="h6 fw-bold mb-0">
                <i class="bi bi-box-seam text-primary me-1"></i>
                {{ $user->role === 'petugas_warehouse' ? 'Barang yang Saya Periksa' : 'Rincian Barang Stock Opname' }}
            </h3>
            <span class="small text-muted">{{ $stockOpname->details->count() }} item</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th class="ps-3" style="width: 55px;">No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang &amp; Lokasi</th>
                            <th class="text-end">Stok Fisik</th>
                            <th>Waktu Diperiksa</th>
                            <th class="text-center">Status</th>
                            <th class="pe-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse ($stockOpname->details as $index => $detail)
                            @php
                                $detailBadge = match ($detail->status_kesesuaian) {
                                    'sesuai' => ['bg-success', 'Sesuai'],
                                    'selisih' => ['bg-danger', 'Selisih'],
                                    'hitung_ulang' => ['bg-warning text-dark', 'Hitung Ulang'],
                                    default => ['bg-secondary', 'Belum Diperiksa'],
                                };
                            @endphp
                            <tr>
                                <td class="ps-3 text-muted">{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge text-bg-light border font-monospace text-dark">
                                        {{ $detail->barang?->kode_barang ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $detail->barang?->nama_barang ?? '-' }}</div>
                                    <div class="text-muted" style="font-size: 0.78rem;">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $detail->barang?->lokasi_penyimpanan ?? '-' }}
                                    </div>
                                </td>
                                <td class="text-end fw-semibold">
                                    {{ $detail->stok_fisik !== null ? number_format($detail->stok_fisik) : '-' }}
                                </td>
                                <td class="text-muted">
                                    {{ $detail->checked_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $detailBadge[0] }}">{{ $detailBadge[1] }}</span>
                                </td>
                                <td class="pe-3 text-muted">{{ $detail->keterangan ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Tidak ada data barang yang diperiksa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
