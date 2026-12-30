@extends('layouts.app')

@section('title', 'Buat Jadwal Stock Opname')
@section('page-title', 'Buat Jadwal Stock Opname')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
            <div>
                <h2 class="h6 fw-bold mb-0">
                    <i class="bi bi-calendar-plus text-primary me-1"></i> Form Jadwal Stock Opname Baru
                </h2>
                <div class="small text-muted">Tentukan tanggal jadwal dan pilih barang yang akan dilakukan pemeriksaan fisik.</div>
            </div>
            <a href="{{ route('stock-opnames.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body p-4">
            @if ($barangs->isEmpty())
                <div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap gap-2 mb-0">
                    <div>
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Belum ada data barang di master data. Tambahkan data barang terlebih dahulu sebelum membuat jadwal stock opname.
                    </div>
                    <a href="{{ route('barangs.create') }}" class="btn btn-warning btn-sm fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                    </a>
                </div>
            @else
                <form method="POST" action="{{ route('stock-opnames.store') }}" novalidate>
                    @csrf

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <label for="tanggal_jadwal" class="form-label fw-semibold small">Tanggal Jadwal <span class="text-danger">*</span></label>
                            <input
                                type="date"
                                id="tanggal_jadwal"
                                name="tanggal_jadwal"
                                value="{{ old('tanggal_jadwal', now()->toDateString()) }}"
                                class="form-control @error('tanggal_jadwal') is-invalid @enderror"
                                required
                            >
                            @error('tanggal_jadwal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-8 d-flex align-items-end">
                            <div class="alert alert-info small mb-0 w-100 py-2">
                                <i class="bi bi-info-circle me-1"></i>
                                Saat jadwal disimpan, nilai <strong>stok sistem saat ini</strong> dari setiap barang yang dipilih akan otomatis disalin ke detail stock opname dengan status <strong>Belum Diperiksa</strong>.
                            </div>
                        </div>
                    </div>

                    @error('barang_ids')
                        <div class="alert alert-danger small py-2 mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $message }}
                        </div>
                    @enderror

                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" id="checkAllBarang">
                                <label class="form-check-label fw-semibold small" for="checkAllBarang">
                                    Pilih Semua Barang
                                </label>
                            </div>
                            <span class="badge bg-primary" id="selectedCounter">0 / {{ $barangs->count() }} dipilih</span>
                        </div>

                        <div class="input-group input-group-sm" style="max-width: 300px;">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" id="filterBarangInput" class="form-control" placeholder="Filter kode, nama, atau lokasi...">
                        </div>
                    </div>

                    <div class="table-responsive border rounded-3 mb-4" style="max-height: 430px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0" id="barangSelectionTable">
                            <thead class="table-light small text-muted sticky-top">
                                <tr>
                                    <th class="ps-3" style="width: 48px;">Pilih</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Lokasi Penyimpanan</th>
                                    <th class="text-end pe-3">Stok Sistem Saat Ini</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @php
                                    $oldSelected = collect(old('barang_ids', []))->map(fn ($id) => (int) $id)->all();
                                @endphp
                                @foreach ($barangs as $barang)
                                    <tr class="barang-row" data-search="{{ strtolower($barang->kode_barang . ' ' . $barang->nama_barang . ' ' . $barang->lokasi_penyimpanan) }}">
                                        <td class="ps-3">
                                            <input
                                                type="checkbox"
                                                name="barang_ids[]"
                                                value="{{ $barang->id }}"
                                                id="barang_{{ $barang->id }}"
                                                class="form-check-input barang-checkbox"
                                                {{ in_array($barang->id, $oldSelected, true) ? 'checked' : '' }}
                                            >
                                        </td>
                                        <td>
                                            <label for="barang_{{ $barang->id }}" class="mb-0 cursor-pointer">
                                                <span class="badge text-bg-light border font-monospace text-dark">{{ $barang->kode_barang }}</span>
                                            </label>
                                        </td>
                                        <td>
                                            <label for="barang_{{ $barang->id }}" class="fw-semibold text-dark mb-0 d-block" style="cursor: pointer;">
                                                {{ $barang->nama_barang }}
                                            </label>
                                        </td>
                                        <td class="text-muted">{{ $barang->lokasi_penyimpanan }}</td>
                                        <td class="text-end pe-3 fw-semibold">{{ number_format($barang->stok_sistem) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('stock-opnames.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-calendar-check me-1"></i> Buat Jadwal Stock Opname
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const checkAll = document.getElementById('checkAllBarang');
    const checkboxes = Array.from(document.querySelectorAll('.barang-checkbox'));
    const selectedCounter = document.getElementById('selectedCounter');
    const filterInput = document.getElementById('filterBarangInput');
    const rows = Array.from(document.querySelectorAll('.barang-row'));

    function updateCounterAndMaster() {
        const total = checkboxes.length;
        const checked = checkboxes.filter(cb => cb.checked).length;

        if (selectedCounter) {
            selectedCounter.textContent = `${checked} / ${total} dipilih`;
        }
        if (checkAll) {
            checkAll.checked = total > 0 && checked === total;
            checkAll.indeterminate = checked > 0 && checked < total;
        }
    }

    checkAll?.addEventListener('change', () => {
        const visibleCheckboxes = rows
            .filter(row => !row.classList.contains('d-none'))
            .map(row => row.querySelector('.barang-checkbox'))
            .filter(Boolean);

        visibleCheckboxes.forEach(cb => {
            cb.checked = checkAll.checked;
        });
        updateCounterAndMaster();
    });

    checkboxes.forEach(cb => cb.addEventListener('change', updateCounterAndMaster));

    filterInput?.addEventListener('input', () => {
        const keyword = filterInput.value.trim().toLowerCase();
        rows.forEach(row => {
            const haystack = row.dataset.search || '';
            row.classList.toggle('d-none', keyword !== '' && !haystack.includes(keyword));
        });
    });

    updateCounterAndMaster();
</script>
@endpush
