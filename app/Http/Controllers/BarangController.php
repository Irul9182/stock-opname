<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangController extends Controller
{
    /**
     * Menampilkan daftar barang dengan fitur pencarian dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $barangs = Barang::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('kode_barang', 'like', "%{$search}%")
                        ->orWhere('nama_barang', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode_barang')
            ->paginate(10)
            ->withQueryString();

        return view('barangs.index', [
            'barangs' => $barangs,
            'search' => $search,
        ]);
    }

    /**
     * Menampilkan form tambah barang baru.
     */
    public function create(): View
    {
        return view('barangs.create');
    }

    /**
     * Menyimpan data barang baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:100', 'unique:barangs,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:191'],
            'lokasi_penyimpanan' => ['required', 'string', 'max:191'],
            'stok_sistem' => ['required', 'integer', 'min:0'],
        ], [
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang sudah terdaftar. Gunakan kode barang yang unik.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'lokasi_penyimpanan.required' => 'Lokasi penyimpanan wajib diisi.',
            'stok_sistem.required' => 'Stok sistem wajib diisi.',
            'stok_sistem.integer' => 'Stok sistem harus berupa angka bulat.',
            'stok_sistem.min' => 'Stok sistem tidak boleh kurang dari 0.',
        ]);

        Barang::create($validated);

        return redirect()
            ->route('barangs.index')
            ->with('success', 'Data barang baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit barang.
     */
    public function edit(Barang $barang): View
    {
        return view('barangs.edit', [
            'barang' => $barang,
        ]);
    }

    /**
     * Memperbarui data barang.
     */
    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:100', Rule::unique('barangs', 'kode_barang')->ignore($barang->id)],
            'nama_barang' => ['required', 'string', 'max:191'],
            'lokasi_penyimpanan' => ['required', 'string', 'max:191'],
            'stok_sistem' => ['required', 'integer', 'min:0'],
        ], [
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang sudah digunakan oleh barang lain.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'lokasi_penyimpanan.required' => 'Lokasi penyimpanan wajib diisi.',
            'stok_sistem.required' => 'Stok sistem wajib diisi.',
            'stok_sistem.integer' => 'Stok sistem harus berupa angka bulat.',
            'stok_sistem.min' => 'Stok sistem tidak boleh kurang dari 0.',
        ]);

        $barang->update($validated);

        return redirect()
            ->route('barangs.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    /**
     * Menghapus data barang.
     */
    public function destroy(Barang $barang): RedirectResponse
    {
        $namaBarang = $barang->nama_barang;
        $barang->delete();

        return redirect()
            ->route('barangs.index')
            ->with('success', "Data barang \"{$namaBarang}\" berhasil dihapus.");
    }
}
