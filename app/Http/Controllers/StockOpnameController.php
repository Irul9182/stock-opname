<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    /**
     * Menampilkan daftar seluruh jadwal & rekap stock opname (Admin).
     */
    public function index(Request $request): View
    {
        $status = trim((string) $request->input('status', ''));

        $stockOpnames = StockOpname::with(['admin', 'supervisor'])
            ->withCount([
                'details',
                'details as belum_diperiksa_count' => fn ($query) => $query->where('status_kesesuaian', 'belum_diperiksa'),
                'details as sesuai_count' => fn ($query) => $query->where('status_kesesuaian', 'sesuai'),
                'details as selisih_count' => fn ($query) => $query->where('status_kesesuaian', 'selisih'),
                'details as hitung_ulang_count' => fn ($query) => $query->where('status_kesesuaian', 'hitung_ulang'),
            ])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest('tanggal_jadwal')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('stock-opnames.index', [
            'stockOpnames' => $stockOpnames,
            'status' => $status,
        ]);
    }

    /**
     * Menampilkan form pembuatan jadwal stock opname baru dan pemilihan barang.
     */
    public function create(): View
    {
        $barangs = Barang::orderBy('kode_barang')->get();

        return view('stock-opnames.create', [
            'barangs' => $barangs,
        ]);
    }

    /**
     * Menyimpan jadwal stock opname baru dan menyalin snapshot stok_sistem ke detail.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_jadwal' => ['required', 'date'],
            'barang_ids' => ['required', 'array', 'min:1'],
            'barang_ids.*' => ['required', 'integer', 'distinct', 'exists:barangs,id'],
        ], [
            'tanggal_jadwal.required' => 'Tanggal jadwal stock opname wajib diisi.',
            'tanggal_jadwal.date' => 'Format tanggal jadwal tidak valid.',
            'barang_ids.required' => 'Pilih minimal 1 barang yang akan diperiksa.',
            'barang_ids.min' => 'Pilih minimal 1 barang yang akan diperiksa.',
            'barang_ids.*.exists' => 'Salah satu barang yang dipilih tidak ditemukan.',
        ]);

        $stockOpname = DB::transaction(function () use ($request, $validated): StockOpname {
            $opname = StockOpname::create([
                'tanggal_jadwal' => $validated['tanggal_jadwal'],
                'status' => 'dijadwalkan',
                'admin_id' => $request->user()->id,
                'supervisor_id' => null,
                'tanggal_disetujui' => null,
            ]);

            $barangs = Barang::whereIn('id', $validated['barang_ids'])
                ->orderBy('kode_barang')
                ->get();

            $now = now();
            $details = $barangs->map(fn (Barang $barang): array => [
                'stock_opname_id' => $opname->id,
                'barang_id' => $barang->id,
                'stok_sistem' => $barang->stok_sistem,
                'stok_fisik' => null,
                'selisih' => null,
                'status_kesesuaian' => 'belum_diperiksa',
                'keterangan' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ])->all();

            StockOpnameDetail::insert($details);

            ActivityLog::record(
                $request->user()->id,
                'buat_jadwal_opname',
                "Membuat jadwal stock opname #{$opname->id} untuk tanggal {$opname->tanggal_jadwal?->format('d/m/Y')} sebanyak {$barangs->count()} barang.",
                $opname->id
            );

            return $opname;
        });

        return redirect()
            ->route('stock-opnames.show', $stockOpname)
            ->with('success', 'Jadwal stock opname berhasil dibuat dan daftar barang telah disiapkan untuk Petugas Warehouse.');
    }

    /**
     * Menampilkan halaman detail & pencocokan rekap stock opname (Admin).
     */
    public function show(StockOpname $stockOpname): View
    {
        $stockOpname->load([
            'admin',
            'supervisor',
            'details' => fn ($query) => $query->with('barang')->orderBy('id'),
        ]);

        $totalBarang = $stockOpname->details->count();
        $belumDiperiksa = $stockOpname->details->where('status_kesesuaian', 'belum_diperiksa')->count();
        $hitungUlang = $stockOpname->details->where('status_kesesuaian', 'hitung_ulang')->count();
        $sesuai = $stockOpname->details->where('status_kesesuaian', 'sesuai')->count();
        $selisih = $stockOpname->details->where('status_kesesuaian', 'selisih')->count();

        $allChecked = $totalBarang > 0
            && $belumDiperiksa === 0
            && $hitungUlang === 0
            && $stockOpname->details->every(fn (StockOpnameDetail $detail): bool => $detail->stok_fisik !== null);

        $canSubmitToSupervisor = $allChecked && in_array($stockOpname->status, ['proses', 'ditolak'], true);

        $swalSummary = [
            'tanggal' => $stockOpname->tanggal_jadwal?->format('d/m/Y') ?? '-',
            'total_barang' => $totalBarang,
            'sesuai' => $sesuai,
            'selisih' => $selisih,
        ];

        $swalItems = $stockOpname->details->map(fn (StockOpnameDetail $detail): array => [
            'kode_barang' => $detail->barang?->kode_barang ?? '-',
            'nama_barang' => $detail->barang?->nama_barang ?? '-',
            'stok_sistem' => $detail->stok_sistem,
            'stok_fisik' => $detail->stok_fisik,
            'selisih' => $detail->selisih,
        ])->values()->all();

        return view('stock-opnames.show', [
            'stockOpname' => $stockOpname,
            'totalBarang' => $totalBarang,
            'belumDiperiksa' => $belumDiperiksa,
            'hitungUlang' => $hitungUlang,
            'sesuai' => $sesuai,
            'selisih' => $selisih,
            'canSubmitToSupervisor' => $canSubmitToSupervisor,
            'swalSummary' => $swalSummary,
            'swalItems' => $swalItems,
        ]);
    }

    /**
     * Meminta Petugas Warehouse melakukan hitung ulang pada barang yang berselisih.
     */
    public function requestRecount(StockOpname $stockOpname, StockOpnameDetail $detail): RedirectResponse
    {
        abort_if($detail->stock_opname_id !== $stockOpname->id, 404);

        if (! in_array($stockOpname->status, ['proses', 'hitung_ulang'], true)) {
            return redirect()
                ->route('stock-opnames.show', $stockOpname)
                ->with('error', 'Permintaan hitung ulang hanya dapat dilakukan saat jadwal berstatus Proses atau Hitung Ulang.');
        }

        if ($detail->status_kesesuaian !== 'selisih') {
            return redirect()
                ->route('stock-opnames.show', $stockOpname)
                ->with('error', 'Hitung ulang hanya dapat diminta pada barang yang berstatus Selisih.');
        }

        $namaBarang = $detail->barang?->nama_barang ?? 'Barang';
        $kodeBarang = $detail->barang?->kode_barang ?? '-';

        DB::transaction(function () use ($stockOpname, $detail, $kodeBarang, $namaBarang): void {
            $detail->update([
                'status_kesesuaian' => 'hitung_ulang',
            ]);

            $stockOpname->update([
                'status' => 'hitung_ulang',
            ]);

            ActivityLog::record(
                (int) auth()->id(),
                'minta_hitung_ulang',
                "Meminta hitung ulang barang {$kodeBarang} - {$namaBarang} pada jadwal stock opname #{$stockOpname->id}.",
                $stockOpname->id
            );
        });

        return redirect()
            ->route('stock-opnames.show', $stockOpname)
            ->with('success', "Permintaan hitung ulang untuk \"{$namaBarang}\" telah dikirim ke Petugas Warehouse.");
    }

    /**
     * Mengajukan laporan stock opname yang sudah lengkap ke Supervisor.
     * Admin hanya boleh mengubah status menjadi menunggu_persetujuan (tidak boleh menyetujui).
     */
    public function submitToSupervisor(Request $request, StockOpname $stockOpname): RedirectResponse
    {
        abort_if($request->user()?->role !== 'admin', 403, 'Hanya Admin yang dapat mengajukan laporan ke Supervisor.');

        if (! in_array($stockOpname->status, ['proses', 'ditolak'], true)) {
            return redirect()
                ->route('stock-opnames.show', $stockOpname)
                ->with('error', 'Laporan hanya dapat diajukan ke Supervisor ketika seluruh pemeriksaan telah berstatus Proses.');
        }

        $totalDetails = $stockOpname->details()->count();
        $unfinishedDetails = $stockOpname->details()
            ->where(function ($query) {
                $query->whereNull('stok_fisik')
                    ->orWhereIn('status_kesesuaian', ['belum_diperiksa', 'hitung_ulang']);
            })
            ->count();

        if ($totalDetails === 0 || $unfinishedDetails > 0) {
            return redirect()
                ->route('stock-opnames.show', $stockOpname)
                ->with('error', 'Semua barang harus sudah diperiksa dan tidak ada yang menunggu hitung ulang sebelum diajukan ke Supervisor.');
        }

        $stockOpname->update([
            'status' => 'menunggu_persetujuan',
            'supervisor_id' => null,
            'tanggal_disetujui' => null,
        ]);

        ActivityLog::record(
            $request->user()->id,
            'ajukan_ke_supervisor',
            "Mengajukan laporan stock opname #{$stockOpname->id} tanggal {$stockOpname->tanggal_jadwal?->format('d/m/Y')} ke Supervisor.",
            $stockOpname->id
        );

        return redirect()
            ->route('stock-opnames.show', $stockOpname)
            ->with('success', 'Laporan stock opname berhasil diajukan ke Supervisor (status: Menunggu Persetujuan).');
    }

    /**
     * Menghapus jadwal stock opname yang masih berstatus dijadwalkan.
     */
    public function destroy(StockOpname $stockOpname): RedirectResponse
    {
        if ($stockOpname->status !== 'dijadwalkan') {
            return redirect()
                ->route('stock-opnames.index')
                ->with('error', 'Hanya jadwal berstatus Dijadwalkan yang dapat dihapus.');
        }

        $stockOpname->delete();

        return redirect()
            ->route('stock-opnames.index')
            ->with('success', 'Jadwal stock opname berhasil dihapus.');
    }
}
