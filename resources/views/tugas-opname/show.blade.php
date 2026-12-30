@extends('layouts.app')

@section('title', 'Input Pemeriksaan Fisik')
@section('page-title', 'Input Pemeriksaan Fisik')

@section('content')
    @php
        $isRecountMode = $stockOpname->status === 'hitung_ulang';

        $statusBadge = match ($stockOpname->status) {
            'dijadwalkan' => ['bg-secondary', 'Dijadwalkan'],
            'proses' => ['bg-info text-dark', 'Proses'],
            'hitung_ulang' => ['bg-warning text-dark', 'Hitung Ulang'],
            default => ['bg-secondary', ucwords(str_replace('_', ' ', $stockOpname->status))],
        };
    @endphp

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge {{ $statusBadge[0] }} fs-6">{{ $statusBadge[1] }}</span>
                        <span class="text-muted small">Jadwal #{{ $stockOpname->id }}</span>
                    </div>
                    <h2 class="h5 fw-bold mb-1">
                        Pemeriksaan Fisik — {{ $stockOpname->tanggal_jadwal?->format('d F Y') ?? '-' }}
                    </h2>
                    <div class="small text-muted">
                        Admin Penjadwal: <strong>{{ $stockOpname->admin?->name ?? '-' }}</strong>
                        &bull; Progres: <strong>{{ $sudahDiperiksa }} / {{ $totalBarang }}</strong> barang telah dihitung
                    </div>
                </div>
                <a href="{{ route('tugas-opname.index') }}" class="btn btn-outline-secondary btn-sm align-self-start">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Tugas
                </a>
            </div>

            @if ($isRecountMode)
                <div class="alert alert-warning small mb-0 mt-3">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    <strong>Permintaan Hitung Ulang:</strong> Admin meminta pemeriksaan ulang pada <strong>{{ $hitungUlangCount }}</strong> barang yang ditandai warna kuning di bawah. Silakan periksa kembali fisik barang di lokasi penyimpanan dan masukkan jumlah aktual terbaru.
                </div>
            @else
                <div class="alert alert-info small mb-0 mt-3 py-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Masukkan hasil perhitungan <strong>stok fisik aktual</strong> untuk setiap barang beserta keterangan tambahan jika diperlukan (misal: barang rusak, salah rak, dll.). Selisih akan dihitung otomatis oleh sistem saat disimpan.
                </div>
            @endif
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger small">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali input Anda:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('tugas-opname.update', $stockOpname) }}">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h3 class="h6 fw-bold mb-0">
                    <i class="bi bi-box-seam text-primary me-1"></i> Daftar Barang Diperiksa
                </h3>
                <span class="small text-muted">{{ $totalBarang }} barang</span>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted">
                            <tr>
                                <th class="ps-3" style="width: 55px;">No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Lokasi Penyimpanan</th>
                                <th class="text-center">Status</th>
                                <th style="width: 170px;">Stok Fisik</th>
                                <th class="pe-3" style="min-width: 220px;">Keterangan (Opsional)</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @foreach ($stockOpname->details as $index => $detail)
                                @php
                                    $needsRecount = $detail->status_kesesuaian === 'hitung_ulang';
                                    $isEditable = ! $isRecountMode || in_array($detail->status_kesesuaian, ['hitung_ulang', 'belum_diperiksa'], true);

                                    $detailBadge = match ($detail->status_kesesuaian) {
                                        'sesuai' => ['bg-success', 'Sudah Diperiksa'],
                                        'selisih' => ['bg-info text-dark', 'Sudah Diperiksa'],
                                        'hitung_ulang' => ['bg-warning text-dark', 'Hitung Ulang'],
                                        default => ['bg-secondary', 'Belum Diperiksa'],
                                    };
                                @endphp
                                <tr class="{{ $needsRecount ? 'table-warning' : '' }}">
                                    <td class="ps-3 text-muted">{{ $index + 1 }}</td>
                                    <td>
                                        <span class="badge text-bg-light border font-monospace text-dark">
                                            {{ $detail->barang?->kode_barang ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="fw-semibold text-dark">{{ $detail->barang?->nama_barang ?? '-' }}</td>
                                    <td class="text-muted">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $detail->barang?->lokasi_penyimpanan ?? '-' }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $detailBadge[0] }}">{{ $detailBadge[1] }}</span>
                                    </td>
                                    <td>
                                        @if ($isEditable)
                                            <input
                                                type="number"
                                                name="details[{{ $detail->id }}][stok_fisik]"
                                                value="{{ old("details.{$detail->id}.stok_fisik", $needsRecount ? '' : $detail->stok_fisik) }}"
                                                min="0"
                                                step="1"
                                                class="form-control form-control-sm @error("details.{$detail->id}.stok_fisik") is-invalid @enderror"
                                                placeholder="{{ $needsRecount ? 'Input ulang stok...' : 'Jumlah fisik' }}"
                                                {{ $needsRecount ? 'required' : '' }}
                                            >
                                        @else
                                            <span class="fw-semibold text-dark">{{ $detail->stok_fisik !== null ? number_format($detail->stok_fisik) : '-' }}</span>
                                        @endif
                                    </td>
                                    <td class="pe-3">
                                        @if ($isEditable)
                                            <input
                                                type="text"
                                                name="details[{{ $detail->id }}][keterangan]"
                                                value="{{ old("details.{$detail->id}.keterangan", $detail->keterangan) }}"
                                                class="form-control form-control-sm @error("details.{$detail->id}.keterangan") is-invalid @enderror"
                                                placeholder="Catatan kondisi / lokasi (opsional)"
                                                maxlength="500"
                                            >
                                        @else
                                            <span class="text-muted">{{ $detail->keterangan ?: '-' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white border-top py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="small text-muted">
                    <i class="bi bi-calculator me-1"></i>
                    Sistem akan menghitung <code>selisih = stok_fisik - stok_sistem</code> secara otomatis setelah disimpan.
                </div>
                <button type="submit" class="btn {{ $isRecountMode ? 'btn-warning text-dark fw-semibold' : 'btn-primary' }}">
                    <i class="bi bi-save me-1"></i>
                    {{ $isRecountMode ? 'Simpan Hasil Hitung Ulang' : 'Simpan Hasil Pemeriksaan' }}
                </button>
            </div>
        </div>
    </form>
@endsection
