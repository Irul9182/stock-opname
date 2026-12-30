@extends('layouts.app')

@section('title', 'Riwayat Tugas & Aktivitas')
@section('page-title', 'Riwayat Tugas & Aktivitas')

@section('content')
    @php
        $role = $user->role;

        $tab1Subtitle = match ($role) {
            'admin' => 'Daftar jadwal stock opname yang pernah Anda buat sebagai Admin.',
            'petugas_warehouse' => 'Daftar jadwal & barang stock opname yang pernah Anda periksa stok fisiknya.',
            'supervisor' => 'Daftar laporan stock opname yang pernah Anda setujui sebagai Supervisor.',
            default => 'Daftar tugas stock opname milik Anda.',
        };
    @endphp

    {{-- Navigasi 2 Tab Bootstrap 5 --}}
    <ul class="nav nav-tabs mb-4" id="historyTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button
                class="nav-link fw-semibold {{ $activeTab === 'tugas' ? 'active' : '' }}"
                id="tab-tugas-btn"
                data-bs-toggle="tab"
                data-bs-target="#tab-tugas"
                type="button"
                role="tab"
                aria-controls="tab-tugas"
                aria-selected="{{ $activeTab === 'tugas' ? 'true' : 'false' }}"
            >
                <i class="bi bi-clipboard2-check me-1"></i> Tugas Stock Opname Saya
                <span class="badge text-bg-light border text-dark ms-1">{{ $riwayatTugas->total() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button
                class="nav-link fw-semibold {{ $activeTab === 'aktivitas' ? 'active' : '' }}"
                id="tab-aktivitas-btn"
                data-bs-toggle="tab"
                data-bs-target="#tab-aktivitas"
                type="button"
                role="tab"
                aria-controls="tab-aktivitas"
                aria-selected="{{ $activeTab === 'aktivitas' ? 'true' : 'false' }}"
            >
                <i class="bi bi-activity me-1"></i> Log Aktivitas Saya
                <span class="badge text-bg-light border text-dark ms-1">{{ $activityLogs->total() }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="historyTabsContent">
        {{-- TAB 1: Tugas Stock Opname Saya --}}
        <div
            class="tab-pane fade {{ $activeTab === 'tugas' ? 'show active' : '' }}"
            id="tab-tugas"
            role="tabpanel"
            aria-labelledby="tab-tugas-btn"
            tabindex="0"
        >
            {{-- Filter Rentang Tanggal & Status --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-3">
                    <form method="GET" action="{{ route('riwayat-tugas.index') }}">
                        <input type="hidden" name="tab" value="tugas">
                        <div class="row g-2 align-items-end">
                            <div class="col-12 col-sm-6 col-lg-3">
                                <label for="tanggal_dari" class="form-label small fw-semibold text-secondary mb-1">Dari Tanggal</label>
                                <input type="date" id="tanggal_dari" name="tanggal_dari" value="{{ $tanggalDari }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <label for="tanggal_sampai" class="form-label small fw-semibold text-secondary mb-1">Sampai Tanggal</label>
                                <input type="date" id="tanggal_sampai" name="tanggal_sampai" value="{{ $tanggalSampai }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-12 col-sm-8 col-lg-4">
                                <label for="status" class="form-label small fw-semibold text-secondary mb-1">Status</label>
                                <select id="status" name="status" class="form-select form-select-sm">
                                    <option value="">Semua Status</option>
                                    <option value="dijadwalkan" {{ $status === 'dijadwalkan' ? 'selected' : '' }}>Dijadwalkan</option>
                                    <option value="proses" {{ $status === 'proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="hitung_ulang" {{ $status === 'hitung_ulang' ? 'selected' : '' }}>Hitung Ulang</option>
                                    <option value="menunggu_persetujuan" {{ $status === 'menunggu_persetujuan' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                                    <option value="disetujui" {{ $status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                    <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-4 col-lg-2 d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                                    <i class="bi bi-funnel me-1"></i> Filter
                                </button>
                                @if ($tanggalDari !== '' || $tanggalSampai !== '' || $status !== '')
                                    <a href="{{ route('riwayat-tugas.index', ['tab' => 'tugas']) }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-clock-history text-primary me-1"></i> Tugas Stock Opname Saya
                    </h2>
                    <div class="small text-muted">{{ $tab1Subtitle }}</div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-muted">
                                <tr>
                                    <th class="ps-3" style="width: 55px;">No</th>
                                    <th>Tanggal Jadwal</th>
                                    @if ($role === 'petugas_warehouse')
                                        <th>Barang Saya Periksa</th>
                                        <th>Terakhir Diperiksa</th>
                                    @else
                                        <th>Ringkasan Barang</th>
                                        <th>{{ $role === 'admin' ? 'Supervisor' : 'Admin Penjadwal' }}</th>
                                    @endif
                                    <th>Status</th>
                                    <th class="text-end pe-3" style="width: 130px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse ($riwayatTugas as $index => $opname)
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

                                        $detailUrl = match ($role) {
                                            'admin' => route('stock-opnames.show', $opname),
                                            'supervisor' => in_array($opname->status, ['menunggu_persetujuan', 'disetujui'], true)
                                                ? route('persetujuan.show', $opname)
                                                : route('riwayat-tugas.show', $opname),
                                            default => route('riwayat-tugas.show', $opname),
                                        };
                                    @endphp
                                    <tr>
                                        <td class="ps-3 text-muted">{{ $riwayatTugas->firstItem() + $index }}</td>
                                        <td class="fw-semibold text-dark">
                                            <i class="bi bi-calendar-event text-primary me-1"></i>
                                            {{ $opname->tanggal_jadwal?->format('d/m/Y') ?? '-' }}
                                            <div class="text-muted fw-normal" style="font-size: 0.75rem;">Jadwal #{{ $opname->id }}</div>
                                        </td>
                                        @if ($role === 'petugas_warehouse')
                                            <td>
                                                <span class="badge bg-primary">{{ $opname->diperiksa_saya_count }} / {{ $opname->details_count }} Barang</span>
                                            </td>
                                            <td class="text-muted">
                                                {{ $opname->terakhir_periksa_saya ? \Illuminate\Support\Carbon::parse($opname->terakhir_periksa_saya)->format('d/m/Y H:i') : '-' }}
                                            </td>
                                        @else
                                            <td>
                                                <div class="d-flex flex-wrap gap-1">
                                                    <span class="badge text-bg-light border text-dark">{{ $opname->details_count }} Total</span>
                                                    @if ($opname->sesuai_count > 0)
                                                        <span class="badge bg-success">{{ $opname->sesuai_count }} Sesuai</span>
                                                    @endif
                                                    @if ($opname->selisih_count > 0)
                                                        <span class="badge bg-danger">{{ $opname->selisih_count }} Selisih</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-muted">
                                                @if ($role === 'admin')
                                                    {{ $opname->supervisor?->name ?? '-' }}
                                                @else
                                                    {{ $opname->admin?->name ?? '-' }}
                                                    @if ($opname->tanggal_disetujui)
                                                        <div style="font-size: 0.75rem;">Disetujui {{ $opname->tanggal_disetujui->format('d/m/Y H:i') }}</div>
                                                    @endif
                                                @endif
                                            </td>
                                        @endif
                                        <td>
                                            <span class="badge {{ $statusBadge[0] }}">{{ $statusBadge[1] }}</span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <a href="{{ $detailUrl }}" class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-eye me-1"></i>Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">
                                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                            Belum ada riwayat tugas stock opname milik Anda.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($riwayatTugas->hasPages() || $riwayatTugas->total() > 0)
                    <div class="card-footer bg-white border-top py-3 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                        <div class="small text-muted">
                            Menampilkan {{ $riwayatTugas->firstItem() ?? 0 }}–{{ $riwayatTugas->lastItem() ?? 0 }} dari {{ $riwayatTugas->total() }} riwayat tugas
                        </div>
                        <div>
                            {{ $riwayatTugas->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- TAB 2: Log Aktivitas Saya --}}
        <div
            class="tab-pane fade {{ $activeTab === 'aktivitas' ? 'show active' : '' }}"
            id="tab-aktivitas"
            role="tabpanel"
            aria-labelledby="tab-aktivitas-btn"
            tabindex="0"
        >
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h2 class="h6 fw-bold mb-0">
                            <i class="bi bi-activity text-primary me-1"></i> Log Aktivitas Saya
                        </h2>
                        <div class="small text-muted">Urutan catatan aktivitas terbaru yang dilakukan oleh akun Anda.</div>
                    </div>
                    <span class="badge text-bg-light border">{{ $activityLogs->total() }} aktivitas</span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-muted">
                                <tr>
                                    <th class="ps-3" style="width: 175px;">Waktu</th>
                                    <th style="width: 195px;">Jenis Aksi</th>
                                    <th>Deskripsi Aktivitas</th>
                                    <th class="text-end pe-3" style="width: 110px;">Referensi</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse ($activityLogs as $log)
                                    <tr>
                                        <td class="ps-3 text-muted text-nowrap">
                                            <div class="fw-semibold text-dark">{{ $log->created_at?->format('d/m/Y H:i') ?? '-' }}</div>
                                            <div style="font-size: 0.74rem;">{{ $log->created_at?->diffForHumans() ?? '' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge {{ $log->badgeClass() }}">{{ $log->aksiLabel() }}</span>
                                        </td>
                                        <td class="text-dark">{{ $log->deskripsi }}</td>
                                        <td class="text-end pe-3">
                                            @if ($log->referensi_id)
                                                <span class="badge text-bg-light border font-monospace text-dark">#{{ $log->referensi_id }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-5">
                                            <i class="bi bi-journal-x fs-2 d-block mb-2 text-secondary"></i>
                                            Belum ada catatan aktivitas untuk akun Anda.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($activityLogs->hasPages() || $activityLogs->total() > 0)
                    <div class="card-footer bg-white border-top py-3 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                        <div class="small text-muted">
                            Menampilkan {{ $activityLogs->firstItem() ?? 0 }}–{{ $activityLogs->lastItem() ?? 0 }} dari {{ $activityLogs->total() }} log aktivitas
                        </div>
                        <div>
                            {{ $activityLogs->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
