@extends('layouts.app')

@section('title', 'Jadwal & Rekap Stock Opname')
@section('page-title', 'Jadwal & Rekap Stock Opname')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <div class="row g-2 align-items-center justify-content-between">
                <div class="col-12 col-md-5">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-calendar2-check text-primary me-1"></i> Daftar Jadwal &amp; Rekap Stock Opname
                    </h2>
                    <div class="small text-muted">Buat jadwal, pantau pemeriksaan fisik, minta hitung ulang, dan ajukan laporan ke Supervisor.</div>
                </div>
                <div class="col-12 col-md-7">
                    <div class="d-flex flex-column flex-sm-row gap-2 justify-content-md-end">
                        <form method="GET" action="{{ route('stock-opnames.index') }}" class="d-flex gap-2">
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <option value="dijadwalkan" {{ $status === 'dijadwalkan' ? 'selected' : '' }}>Dijadwalkan</option>
                                <option value="proses" {{ $status === 'proses' ? 'selected' : '' }}>Proses</option>
                                <option value="hitung_ulang" {{ $status === 'hitung_ulang' ? 'selected' : '' }}>Hitung Ulang</option>
                                <option value="menunggu_persetujuan" {{ $status === 'menunggu_persetujuan' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                                <option value="disetujui" {{ $status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                            @if ($status !== '')
                                <a href="{{ route('stock-opnames.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            @endif
                        </form>

                        <a href="{{ route('stock-opnames.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center justify-content-center gap-1 text-nowrap">
                            <i class="bi bi-plus-lg"></i>
                            <span>Buat Jadwal Baru</span>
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
                            <th>Tanggal Jadwal</th>
                            <th>Admin Penjadwal</th>
                            <th>Ringkasan Barang</th>
                            <th>Status Jadwal</th>
                            <th>Supervisor</th>
                            <th class="text-end pe-3" style="width: 210px;">Aksi</th>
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
                                <td class="text-muted">{{ $opname->supervisor?->name ?? '-' }}</td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('stock-opnames.show', $opname) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye me-1"></i>Detail &amp; Rekap
                                        </a>

                                        @if ($opname->status === 'dijadwalkan')
                                            <form
                                                method="POST"
                                                action="{{ route('stock-opnames.destroy', $opname) }}"
                                                class="d-inline js-swal-confirm"
                                                data-swal-icon="warning"
                                                data-swal-title="Hapus Jadwal Stock Opname?"
                                                data-swal-text="Jadwal stock opname tanggal {{ $opname->tanggal_jadwal?->format('d/m/Y') ?? '-' }} akan dihapus secara permanen."
                                                data-swal-confirm-text="Ya, Hapus"
                                                data-swal-cancel-text="Batal"
                                                data-swal-confirm-color="#dc3545"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Jadwal">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-calendar2-x fs-2 d-block mb-2 text-secondary"></i>
                                    Belum ada jadwal stock opname. Klik <strong>Buat Jadwal Baru</strong> untuk memulai.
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
                    Menampilkan {{ $stockOpnames->firstItem() ?? 0 }}–{{ $stockOpnames->lastItem() ?? 0 }} dari {{ $stockOpnames->total() }} jadwal
                </div>
                <div>
                    {{ $stockOpnames->links() }}
                </div>
            </div>
        @endif
    </div>
@endsection
