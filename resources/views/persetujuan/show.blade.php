@extends('layouts.app')

@section('title', 'Detail Persetujuan Laporan')
@section('page-title', 'Detail Persetujuan Laporan')

@section('content')
    @php
        $isPending = $stockOpname->status === 'menunggu_persetujuan';
    @endphp

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        @if ($isPending)
                            <span class="badge bg-warning text-dark fs-6">Menunggu Persetujuan</span>
                        @else
                            <span class="badge bg-success fs-6">Disetujui</span>
                        @endif
                        <span class="text-muted small">Laporan #{{ $stockOpname->id }}</span>
                    </div>
                    <h2 class="h5 fw-bold mb-1">
                        Laporan Stock Opname — {{ $stockOpname->tanggal_jadwal?->format('d F Y') ?? '-' }}
                    </h2>
                    <div class="small text-muted d-flex flex-wrap gap-3">
                        <span><i class="bi bi-person me-1"></i> Admin: <strong>{{ $stockOpname->admin?->name ?? '-' }}</strong></span>
                        <span><i class="bi bi-patch-check me-1"></i> Supervisor: <strong>{{ $stockOpname->supervisor?->name ?? '-' }}</strong></span>
                        @if ($stockOpname->tanggal_disetujui)
                            <span><i class="bi bi-clock me-1"></i> Disetujui pada: <strong>{{ $stockOpname->tanggal_disetujui->format('d/m/Y H:i') }}</strong></span>
                        @endif
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('persetujuan.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>

                    <a href="{{ route('laporan.pdf', $stockOpname) }}" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Cetak / Unduh PDF
                    </a>

                    @if (auth()->user()?->role === 'supervisor' && $isPending)
                        <form
                            method="POST"
                            action="{{ route('persetujuan.approve', $stockOpname) }}"
                            class="js-swal-confirm"
                            data-swal-icon="question"
                            data-swal-title="Konfirmasi Persetujuan"
                            data-swal-text="Apakah Anda yakin ingin menyetujui laporan stock opname tanggal {{ $stockOpname->tanggal_jadwal?->format('d/m/Y') ?? '-' }}?"
                            data-swal-confirm-text="Ya, Setujui"
                            data-swal-cancel-text="Batal"
                            data-swal-confirm-color="#198754"
                            data-swal-summary="{{ json_encode($swalSummary) }}"
                            data-swal-items="{{ json_encode($swalItems) }}"
                        >
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm fw-semibold">
                                <i class="bi bi-check-circle me-1"></i> Setujui Laporan (Approve)
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            @if ($isPending)
                <div class="alert alert-warning small mb-0 mt-3 py-2">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Silakan periksa rincian perbandingan stok sistem, stok fisik, selisih, dan keterangan di bawah ini sebelum menekan tombol <strong>Setujui Laporan (Approve)</strong>.
                </div>
            @else
                <div class="alert alert-success small mb-0 mt-3 py-2">
                    <i class="bi bi-patch-check-fill me-1"></i>
                    Laporan ini telah <strong>disetujui</strong> oleh <strong>{{ $stockOpname->supervisor?->name ?? '-' }}</strong> pada <strong>{{ $stockOpname->tanggal_disetujui?->format('d/m/Y H:i') ?? '-' }}</strong>.
                </div>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="small text-muted">Total Barang</div>
                    <div class="h4 fw-bold text-dark mb-0">{{ $totalBarang }}</div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-success">
                <div class="card-body py-3">
                    <div class="small text-muted">Sesuai</div>
                    <div class="h4 fw-bold text-success mb-0">{{ $sesuai }}</div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-danger">
                <div class="card-body py-3">
                    <div class="small text-muted">Selisih</div>
                    <div class="h4 fw-bold text-danger mb-0">{{ $selisih }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
            <h3 class="h6 fw-bold mb-0">
                <i class="bi bi-table text-primary me-1"></i> Rincian Perbandingan Stok
            </h3>
            <span class="small text-muted">{{ $totalBarang }} item</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th class="ps-3" style="width: 55px;">No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang &amp; Lokasi</th>
                            <th class="text-end">Stok Sistem</th>
                            <th class="text-end">Stok Fisik</th>
                            <th class="text-end">Selisih</th>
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
                            <tr class="{{ $detail->status_kesesuaian === 'selisih' ? 'table-danger bg-opacity-10' : '' }}">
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
                                <td class="text-end fw-semibold">{{ number_format($detail->stok_sistem) }}</td>
                                <td class="text-end fw-semibold">
                                    {{ $detail->stok_fisik !== null ? number_format($detail->stok_fisik) : '-' }}
                                </td>
                                <td class="text-end fw-bold">
                                    @if ($detail->selisih === null)
                                        <span class="text-muted">-</span>
                                    @elseif ($detail->selisih === 0)
                                        <span class="text-success">0</span>
                                    @elseif ($detail->selisih > 0)
                                        <span class="text-danger">+{{ number_format($detail->selisih) }}</span>
                                    @else
                                        <span class="text-danger">{{ number_format($detail->selisih) }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $detailBadge[0] }}">{{ $detailBadge[1] }}</span>
                                </td>
                                <td class="pe-3 text-muted">{{ $detail->keterangan ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Tidak ada rincian barang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
