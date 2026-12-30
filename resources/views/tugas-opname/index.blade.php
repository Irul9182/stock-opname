@extends('layouts.app')

@section('title', 'Tugas Stock Opname')
@section('page-title', 'Tugas Stock Opname')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h2 class="h6 fw-bold mb-0">
                <i class="bi bi-clipboard2-check text-primary me-1"></i> Daftar Tugas Pemeriksaan Fisik
            </h2>
            <div class="small text-muted">
                Menampilkan jadwal stock opname berstatus <strong>Dijadwalkan</strong>, <strong>Proses</strong>, atau <strong>Hitung Ulang</strong>.
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th class="ps-3" style="width: 60px;">No</th>
                            <th>Tanggal Jadwal</th>
                            <th>Dijadwalkan Oleh</th>
                            <th style="min-width: 220px;">Progres Pemeriksaan</th>
                            <th>Status</th>
                            <th class="text-end pe-3" style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse ($tugasList as $index => $tugas)
                            @php
                                $total = max(1, (int) $tugas->details_count);
                                $selesai = (int) $tugas->selesai_count;
                                $persen = (int) round(($selesai / $total) * 100);

                                $statusBadge = match ($tugas->status) {
                                    'dijadwalkan' => ['bg-secondary', 'Dijadwalkan'],
                                    'proses' => ['bg-info text-dark', 'Proses'],
                                    'hitung_ulang' => ['bg-warning text-dark', 'Hitung Ulang'],
                                    default => ['bg-secondary', ucwords(str_replace('_', ' ', $tugas->status))],
                                };
                            @endphp
                            <tr class="{{ $tugas->status === 'hitung_ulang' ? 'table-warning' : '' }}">
                                <td class="ps-3 text-muted">{{ $tugasList->firstItem() + $index }}</td>
                                <td class="fw-semibold text-dark">
                                    <i class="bi bi-calendar-event text-primary me-1"></i>
                                    {{ $tugas->tanggal_jadwal?->format('d/m/Y') ?? '-' }}
                                    <div class="text-muted fw-normal" style="font-size: 0.75rem;">Jadwal #{{ $tugas->id }}</div>
                                </td>
                                <td>{{ $tugas->admin?->name ?? '-' }}</td>
                                <td>
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span>{{ $selesai }} / {{ $tugas->details_count }} barang diperiksa</span>
                                        <span class="fw-semibold">{{ $persen }}%</span>
                                    </div>
                                    <div class="progress" style="height: 7px;">
                                        <div
                                            class="progress-bar {{ $tugas->status === 'hitung_ulang' ? 'bg-warning' : 'bg-primary' }}"
                                            role="progressbar"
                                            style="width: {{ $persen }}%;"
                                            aria-valuenow="{{ $persen }}"
                                            aria-valuemin="0"
                                            aria-valuemax="100"
                                        ></div>
                                    </div>
                                    @if ($tugas->hitung_ulang_count > 0)
                                        <div class="text-danger fw-semibold mt-1" style="font-size: 0.75rem;">
                                            <i class="bi bi-exclamation-circle me-1"></i>{{ $tugas->hitung_ulang_count }} barang perlu dihitung ulang
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $statusBadge[0] }}">{{ $statusBadge[1] }}</span>
                                </td>
                                <td class="text-end pe-3">
                                    <a
                                        href="{{ route('tugas-opname.show', $tugas) }}"
                                        class="btn btn-sm {{ $tugas->status === 'hitung_ulang' ? 'btn-warning text-dark fw-semibold' : 'btn-primary' }}"
                                    >
                                        @if ($tugas->status === 'hitung_ulang')
                                            <i class="bi bi-arrow-repeat me-1"></i> Hitung Ulang
                                        @elseif ($tugas->status === 'proses')
                                            <i class="bi bi-pencil-square me-1"></i> Lanjutkan Input
                                        @else
                                            <i class="bi bi-play-circle me-1"></i> Mulai Periksa
                                        @endif
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-clipboard2-check fs-2 d-block mb-2 text-secondary"></i>
                                    Saat ini belum ada tugas stock opname yang aktif.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($tugasList->hasPages() || $tugasList->total() > 0)
            <div class="card-footer bg-white border-top py-3 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <div class="small text-muted">
                    Menampilkan {{ $tugasList->firstItem() ?? 0 }}–{{ $tugasList->lastItem() ?? 0 }} dari {{ $tugasList->total() }} tugas
                </div>
                <div>
                    {{ $tugasList->links() }}
                </div>
            </div>
        @endif
    </div>
@endsection
