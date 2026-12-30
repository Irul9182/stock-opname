@extends('layouts.app')

@section('title', 'Data Barang')
@section('page-title', 'Data Barang')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <div class="row g-2 align-items-center justify-content-between">
                <div class="col-12 col-md-5">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-box-seam text-primary me-1"></i> Master Data Barang
                    </h2>
                    <div class="small text-muted">Kelola daftar barang, lokasi penyimpanan, dan stok sistem warehouse.</div>
                </div>
                <div class="col-12 col-md-7">
                    <div class="d-flex flex-column flex-sm-row gap-2 justify-content-md-end">
                        <form method="GET" action="{{ route('barangs.index') }}" class="d-flex gap-2">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                                <input
                                    type="text"
                                    name="search"
                                    value="{{ $search }}"
                                    class="form-control"
                                    placeholder="Cari kode atau nama barang..."
                                >
                                @if ($search !== '')
                                    <a href="{{ route('barangs.index') }}" class="btn btn-outline-secondary" title="Reset pencarian">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                @endif
                            </div>
                            <button type="submit" class="btn btn-outline-primary btn-sm px-3">Cari</button>
                        </form>

                        <a href="{{ route('barangs.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center justify-content-center gap-1 text-nowrap">
                            <i class="bi bi-plus-lg"></i>
                            <span>Tambah Barang</span>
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
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Lokasi Penyimpanan</th>
                            <th class="text-end">Stok Sistem</th>
                            <th class="text-end pe-3" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse ($barangs as $index => $barang)
                            <tr>
                                <td class="ps-3 text-muted">{{ $barangs->firstItem() + $index }}</td>
                                <td>
                                    <span class="badge text-bg-light border font-monospace text-dark">
                                        {{ $barang->kode_barang }}
                                    </span>
                                </td>
                                <td class="fw-semibold text-dark">{{ $barang->nama_barang }}</td>
                                <td class="text-muted">
                                    <i class="bi bi-geo-alt me-1 text-secondary"></i>{{ $barang->lokasi_penyimpanan }}
                                </td>
                                <td class="text-end fw-bold">
                                    <span class="badge {{ $barang->stok_sistem > 0 ? 'bg-primary bg-opacity-10 text-primary' : 'bg-danger bg-opacity-10 text-danger' }} fs-6 fw-semibold">
                                        {{ number_format($barang->stok_sistem) }}
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('barangs.edit', $barang) }}" class="btn btn-outline-warning btn-sm" title="Edit Barang">
                                            <i class="bi bi-pencil-square"></i>
                                            <span class="d-none d-xl-inline">Edit</span>
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('barangs.destroy', $barang) }}"
                                            class="d-inline js-swal-confirm"
                                            data-swal-icon="warning"
                                            data-swal-title="Hapus Data Barang?"
                                            data-swal-text="Barang {{ $barang->kode_barang }} - {{ $barang->nama_barang }} akan dihapus secara permanen."
                                            data-swal-confirm-text="Ya, Hapus"
                                            data-swal-cancel-text="Batal"
                                            data-swal-confirm-color="#dc3545"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Barang">
                                                <i class="bi bi-trash"></i>
                                                <span class="d-none d-xl-inline">Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-box-seam fs-2 d-block mb-2 text-secondary"></i>
                                    @if ($search !== '')
                                        Tidak ada barang yang cocok dengan kata kunci <strong>"{{ $search }}"</strong>.
                                    @else
                                        Belum ada data barang. Klik <strong>Tambah Barang</strong> untuk menambahkan data baru.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($barangs->hasPages() || $barangs->total() > 0)
            <div class="card-footer bg-white border-top py-3 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <div class="small text-muted">
                    Menampilkan {{ $barangs->firstItem() ?? 0 }}–{{ $barangs->lastItem() ?? 0 }} dari {{ $barangs->total() }} barang
                </div>
                <div>
                    {{ $barangs->links() }}
                </div>
            </div>
        @endif
    </div>
@endsection
