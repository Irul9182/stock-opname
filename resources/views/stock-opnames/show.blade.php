@extends('layouts.app')

@section('title', 'Detail & Rekap Stock Opname')
@section('page-title', 'Detail & Rekap Stock Opname')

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

    {{-- Info Header --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge {{ $statusBadge[0] }} fs-6">{{ $statusBadge[1] }}</span>
                        <span class="text-muted small">ID Jadwal: <strong>#{{ $stockOpname->id }}</strong></span>
                    </div>
                    <h2 class="h5 fw-bold mb-1">
                        Jadwal Stock Opname — {{ $stockOpname->tanggal_jadwal?->format('d F Y') ?? '-' }}
                    </h2>
                    <div class="small text-muted d-flex flex-wrap gap-3">
                        <span><i class="bi bi-person me-1"></i> Admin: <strong>{{ $stockOpname->admin?->name ?? '-' }}</strong></span>
                        <span><i class="bi bi-patch-check me-1"></i> Supervisor: <strong>{{ $stockOpname->supervisor?->name ?? '-' }}</strong></span>
                        @if ($stockOpname->tanggal_disetujui)
                            <span><i class="bi bi-clock me-1"></i> Disetujui: <strong>{{ $stockOpname->tanggal_disetujui->format('d/m/Y H:i') }}</strong></span>
                        @endif
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('stock-opnames.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>

                    @if (auth()->user()?->role === 'admin' && $canSubmitToSupervisor)
                        <form
                            method="POST"
                            action="{{ route('stock-opnames.submit-supervisor', $stockOpname) }}"
                            class="js-swal-confirm"
                            data-swal-icon="question"
                            data-swal-title="Serahkan ke Supervisor?"
                            data-swal-text="Laporan stock opname akan dikirim ke Supervisor untuk diperiksa dan disetujui."
                            data-swal-confirm-text="Ya, Serahkan"
                            data-swal-cancel-text="Batal"
                            data-swal-confirm-color="#0d6efd"
                            data-swal-summary="{{ json_encode($swalSummary) }}"
                            data-swal-items="{{ json_encode($swalItems) }}"
                        >
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm fw-semibold">
                                <i class="bi bi-send-check me-1"></i> Ajukan ke Supervisor
                            </button>
                        </form>
                    @elseif (auth()->user()?->role === 'admin' && in_array($stockOpname->status, ['dijadwalkan', 'proses', 'hitung_ulang'], true))
                        <button type="button" class="btn btn-secondary btn-sm" disabled title="Semua barang harus sudah diperiksa dan tidak menunggu hitung ulang">
                            <i class="bi bi-send-check me-1"></i> Ajukan ke Supervisor
                        </button>
                    @endif
                </div>
            </div>

            @if ($stockOpname->status === 'menunggu_persetujuan')
                <div class="alert alert-primary small mb-0 mt-3 py-2">
                    <i class="bi bi-hourglass-split me-1"></i>
                    Laporan ini telah diajukan dan sedang <strong>menunggu persetujuan Supervisor</strong>.
                </div>
            @elseif ($stockOpname->status === 'hitung_ulang')
                <div class="alert alert-warning small mb-0 mt-3 py-2">
                    <i class="bi bi-arrow-repeat me-1"></i>
                    Terdapat <strong>{{ $hitungUlang }}</strong> barang yang sedang diminta <strong>Hitung Ulang</strong> kepada Petugas Warehouse.
                </div>
            @elseif (in_array($stockOpname->status, ['dijadwalkan', 'proses'], true) && ! $canSubmitToSupervisor)
                <div class="alert alert-light border small text-muted mb-0 mt-3 py-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Tombol <strong>Ajukan ke Supervisor</strong> akan aktif setelah seluruh barang selesai diperiksa oleh Petugas Warehouse (tersisa <strong>{{ $belumDiperiksa }}</strong> barang belum diperiksa).
                </div>
            @endif
        </div>
    </div>

    {{-- Ringkasan Angka --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="small text-muted">Total Barang</div>
                    <div class="h4 fw-bold text-dark mb-0">{{ $totalBarang }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-success">
                <div class="card-body py-3">
                    <div class="small text-muted">Sesuai</div>
                    <div class="h4 fw-bold text-success mb-0">{{ $sesuai }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-danger">
                <div class="card-body py-3">
                    <div class="small text-muted">Selisih</div>
                    <div class="h4 fw-bold text-danger mb-0">{{ $selisih }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-warning">
                <div class="card-body py-3">
                    <div class="small text-muted">Belum Diperiksa / Hitung Ulang</div>
                    <div class="h4 fw-bold text-warning mb-0">{{ $belumDiperiksa + $hitungUlang }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Pencocokan Stok --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
            <h3 class="h6 fw-bold mb-0">
                <i class="bi bi-table text-primary me-1"></i> Perbandingan Stok Sistem vs Stok Fisik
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
                            <th>Keterangan</th>
                            <th class="text-end pe-3" style="width: 185px;">Aksi</th>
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

                                $rowClass = match ($detail->status_kesesuaian) {
                                    'selisih' => 'table-danger bg-opacity-10',
                                    'hitung_ulang' => 'table-warning',
                                    default => '',
                                };
                            @endphp
                            <tr class="{{ $rowClass }}">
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
                                <td class="text-muted">{{ $detail->keterangan ?: '-' }}</td>
                                <td class="text-end pe-3">
                                    @if ($detail->status_kesesuaian === 'selisih' && in_array($stockOpname->status, ['proses', 'hitung_ulang'], true))
                                        <form
                                            method="POST"
                                            action="{{ route('stock-opnames.recount', [$stockOpname, $detail]) }}"
                                            class="d-inline js-swal-confirm"
                                            data-swal-icon="warning"
                                            data-swal-title="Minta Hitung Ulang?"
                                            data-swal-text="Petugas Warehouse akan diminta memeriksa ulang stok fisik untuk {{ $detail->barang?->nama_barang ?? 'barang ini' }}."
                                            data-swal-confirm-text="Ya, Minta Hitung Ulang"
                                            data-swal-cancel-text="Batal"
                                            data-swal-confirm-color="#d97706"
                                        >
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm fw-semibold text-dark">
                                                <i class="bi bi-arrow-repeat me-1"></i> Minta Hitung Ulang
                                            </button>
                                        </form>
                                    @elseif ($detail->status_kesesuaian === 'hitung_ulang')
                                        <span class="badge bg-warning bg-opacity-25 text-dark border border-warning">
                                            Menunggu Petugas
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">Tidak ada daftar barang pada jadwal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
