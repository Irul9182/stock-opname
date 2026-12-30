@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('page-title', 'Tambah Barang')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-plus-circle text-primary me-1"></i> Form Tambah Data Barang
                    </h2>
                    <a href="{{ route('barangs.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('barangs.store') }}" novalidate>
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-5">
                                <label for="kode_barang" class="form-label fw-medium small">Kode Barang <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    id="kode_barang"
                                    name="kode_barang"
                                    value="{{ old('kode_barang') }}"
                                    class="form-control font-monospace @error('kode_barang') is-invalid @enderror"
                                    placeholder="Contoh: RPX-CRG-006"
                                    required
                                    autofocus
                                >
                                @error('kode_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-7">
                                <label for="nama_barang" class="form-label fw-medium small">Nama Barang <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    id="nama_barang"
                                    name="nama_barang"
                                    value="{{ old('nama_barang') }}"
                                    class="form-control @error('nama_barang') is-invalid @enderror"
                                    placeholder="Contoh: Paket Kargo Elektronik"
                                    required
                                >
                                @error('nama_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-8">
                                <label for="lokasi_penyimpanan" class="form-label fw-medium small">Lokasi Penyimpanan <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    id="lokasi_penyimpanan"
                                    name="lokasi_penyimpanan"
                                    value="{{ old('lokasi_penyimpanan') }}"
                                    class="form-control @error('lokasi_penyimpanan') is-invalid @enderror"
                                    placeholder="Contoh: Rak B-02 / Zona Kargo Utama"
                                    required
                                >
                                @error('lokasi_penyimpanan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="stok_sistem" class="form-label fw-medium small">Stok Sistem <span class="text-danger">*</span></label>
                                <input
                                    type="number"
                                    id="stok_sistem"
                                    name="stok_sistem"
                                    value="{{ old('stok_sistem', 0) }}"
                                    min="0"
                                    step="1"
                                    class="form-control @error('stok_sistem') is-invalid @enderror"
                                    required
                                >
                                @error('stok_sistem')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('barangs.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Simpan Barang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
