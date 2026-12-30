@extends('layouts.app')

@section('title', 'Persetujuan Laporan')
@section('page-title', 'Persetujuan Laporan')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <div class="row g-2 align-items-center justify-content-between">
                <div class="col-12 col-md-6">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-patch-check text-success me-1"></i> Daftar Persetujuan Laporan Stock Opname
                    </h2>
                    <div class="small text-muted">Tinjau hasil pemeriksaan stok dan berikan persetujuan (Approve) laporan.</div>
                </div>
                <div class="col-12 col-md-6">
                    <form method="GET" action="{{ route('persetujuan.index') }}" class="d-flex gap-2 justify-content-md-end">
                        <select name="status" class="form-select form-select-sm" style="max-width: 240px;" onchange="this.form.submit()">
                            <option value="">Semua (Menunggu &amp; Disetujui)</option>
                            <option value="menunggu_persetujuan" {{ $status === 'menunggu_persetujuan' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                            <option value="disetujui" {{ $status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        </select>
                        @if ($status !== '')
                            <a href="{{ route('persetujuan.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th class="ps-3" style="width: 60px;">No</th>
                            <th>Tanggal Jadwal</th>
                            <th>Admin Penjadwal</th>
                            <th>Ringkasan Hasil</th>
                            <th>Status</th>
                            <th>Tanggal Disetujui</th>
                            <th class="text-end pe-3" style="width: 220px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse ($stockOpnames as $index => $opname)
                            @php
                                $isPending = $opname->status === 'menunggu_persetujuan';
                            @endphp
                            <tr class="{{ $isPending ? 'table-warning bg-opacity-25' : '' }}">
                                <td class="ps-3 text-muted">{{ $stockOpnames->firstItem() + $index }}</td>
                                <td class="fw-semibold text-dark">
                                    <i class="bi bi-calendar-event text-primary me-1"></i>
                                    {{ $opname->tanggal_jadwal?->format('d/m/Y') ?? '-' }}
                                    <div class="text-muted fw-normal" style="font-size: 0.75rem;">Laporan #{{ $opname->id }}</div>
                                </td>
                                <td>{{ $opname->admin?->name ?? '-' }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="badge text-bg-light border text-dark">{{ $opname->details_count }} Barang</span>
                                        <span class="badge bg-success">{{ $opname->sesuai_count }} Sesuai</span>
                                        @if ($opname->selisih_count > 0)
                                            <span class="badge bg-danger">{{ $opname->selisih_count }} Selisih</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($isPending)
                                        <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                                    @else
                                        <span class="badge bg-success">Disetujui</span>
                                    @endif
                                </td>
                                <td class="text-muted">
                                    {{ $opname->tanggal_disetujui?->format('d/m/Y H:i') ?? '-' }}
                                    @if ($opname->supervisor)
                                        <div style="font-size: 0.75rem;">oleh {{ $opname->supervisor->name }}</div>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex gap-1">
                                        <a
                                            href="{{ route('persetujuan.show', $opname) }}"
                                            class="btn btn-sm {{ $isPending ? 'btn-success fw-semibold' : 'btn-outline-primary' }}"
                                        >
                                            <i class="bi {{ $isPending ? 'bi-check2-square' : 'bi-eye' }} me-1"></i>
                                            {{ $isPending ? 'Tinjau & Setujui' : 'Detail' }}
                                        </a>
                                        <a
                                            href="{{ route('laporan.pdf', $opname) }}"
                                            class="btn btn-outline-danger btn-sm"
                                            title="Unduh PDF"
                                        >
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-patch-check fs-2 d-block mb-2 text-secondary"></i>
                                    Belum ada laporan stock opname yang menunggu persetujuan atau telah disetujui.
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
                    Menampilkan {{ $stockOpnames->firstItem() ?? 0 }}–{{ $stockOpnames->lastItem() ?? 0 }} dari {{ $stockOpnames->total() }} laporan
                </div>
                <div>
                    {{ $stockOpnames->links() }}
                </div>
            </div>
        @endif
    </div>
@endsection
