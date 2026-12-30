<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\StockOpname;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TugasOpnameController extends Controller
{
    /**
     * Daftar status jadwal yang menjadi tugas aktif Petugas Warehouse.
     *
     * @var list<string>
     */
    private const ACTIVE_STATUSES = ['dijadwalkan', 'proses', 'hitung_ulang'];

    /**
     * Menampilkan daftar jadwal stock opname aktif untuk Petugas Warehouse.
     */
    public function index(): View
    {
        $tugasList = StockOpname::with(['admin'])
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->withCount([
                'details',
                'details as selesai_count' => fn ($query) => $query->whereIn('status_kesesuaian', ['sesuai', 'selisih']),
                'details as belum_diperiksa_count' => fn ($query) => $query->where('status_kesesuaian', 'belum_diperiksa'),
                'details as hitung_ulang_count' => fn ($query) => $query->where('status_kesesuaian', 'hitung_ulang'),
            ])
            ->orderByRaw("CASE status WHEN 'hitung_ulang' THEN 1 WHEN 'proses' THEN 2 ELSE 3 END")
            ->latest('tanggal_jadwal')
            ->latest('id')
            ->paginate(10);

        return view('tugas-opname.index', [
            'tugasList' => $tugasList,
        ]);
    }

    /**
     * Menampilkan halaman input pemeriksaan fisik untuk jadwal tertentu.
     */
    public function show(StockOpname $stockOpname): View|RedirectResponse
    {
        if (! in_array($stockOpname->status, self::ACTIVE_STATUSES, true)) {
            return redirect()
                ->route('tugas-opname.index')
                ->with('error', 'Jadwal stock opname ini sudah tidak aktif untuk pemeriksaan fisik.');
        }

        $stockOpname->load([
            'admin',
            'details' => fn ($query) => $query->with('barang')->orderBy('id'),
        ]);

        $totalBarang = $stockOpname->details->count();
        $sudahDiperiksa = $stockOpname->details->whereIn('status_kesesuaian', ['sesuai', 'selisih'])->count();
        $hitungUlangCount = $stockOpname->details->where('status_kesesuaian', 'hitung_ulang')->count();

        return view('tugas-opname.show', [
            'stockOpname' => $stockOpname,
            'totalBarang' => $totalBarang,
            'sudahDiperiksa' => $sudahDiperiksa,
            'hitungUlangCount' => $hitungUlangCount,
        ]);
    }

    /**
     * Menyimpan hasil input stok fisik, menghitung selisih & status kesesuaian otomatis.
     */
    public function update(Request $request, StockOpname $stockOpname): RedirectResponse
    {
        if (! in_array($stockOpname->status, self::ACTIVE_STATUSES, true)) {
            return redirect()
                ->route('tugas-opname.index')
                ->with('error', 'Jadwal stock opname ini sudah tidak dapat diubah.');
        }

        $validated = $request->validate([
            'details' => ['required', 'array'],
            'details.*.stok_fisik' => ['nullable', 'integer', 'min:0'],
            'details.*.keterangan' => ['nullable', 'string', 'max:500'],
        ], [
            'details.required' => 'Data pemeriksaan barang tidak ditemukan.',
            'details.*.stok_fisik.integer' => 'Stok fisik harus berupa angka bulat.',
            'details.*.stok_fisik.min' => 'Stok fisik tidak boleh kurang dari 0.',
            'details.*.keterangan.max' => 'Keterangan maksimal 500 karakter.',
        ]);

        $isRecountMode = $stockOpname->status === 'hitung_ulang';
        $updatedCount = 0;
        $normalUpdatedCount = 0;
        $recountUpdatedCount = 0;
        $petugasId = $request->user()->id;

        DB::transaction(function () use (
            $stockOpname,
            $validated,
            $isRecountMode,
            $petugasId,
            &$updatedCount,
            &$normalUpdatedCount,
            &$recountUpdatedCount
        ): void {
            $existingDetails = $stockOpname->details()->get()->keyBy('id');
            $checkedAt = now();

            foreach ($validated['details'] as $detailId => $input) {
                $detail = $existingDetails->get((int) $detailId);

                if (! $detail) {
                    continue;
                }

                // Saat mode hitung ulang, fokus perbarui barang yang diminta hitung ulang atau belum diperiksa.
                if ($isRecountMode && ! in_array($detail->status_kesesuaian, ['hitung_ulang', 'belum_diperiksa'], true)) {
                    continue;
                }

                $rawStokFisik = $input['stok_fisik'] ?? null;

                if ($rawStokFisik === null || $rawStokFisik === '') {
                    continue;
                }

                $wasRecount = $detail->status_kesesuaian === 'hitung_ulang';
                $stokFisik = (int) $rawStokFisik;
                $selisih = $stokFisik - (int) $detail->stok_sistem;
                $statusKesesuaian = $selisih === 0 ? 'sesuai' : 'selisih';

                $keterangan = isset($input['keterangan']) && trim((string) $input['keterangan']) !== ''
                    ? trim((string) $input['keterangan'])
                    : null;

                $detail->update([
                    'petugas_id' => $petugasId,
                    'stok_fisik' => $stokFisik,
                    'selisih' => $selisih,
                    'status_kesesuaian' => $statusKesesuaian,
                    'keterangan' => $keterangan,
                    'checked_at' => $checkedAt,
                ]);

                $updatedCount++;
                if ($wasRecount) {
                    $recountUpdatedCount++;
                } else {
                    $normalUpdatedCount++;
                }
            }

            if ($updatedCount > 0) {
                $stillNeedsRecount = $stockOpname->details()
                    ->where('status_kesesuaian', 'hitung_ulang')
                    ->exists();

                $stockOpname->update([
                    'status' => $stillNeedsRecount ? 'hitung_ulang' : 'proses',
                ]);

                $tanggalLabel = $stockOpname->tanggal_jadwal?->format('d/m/Y') ?? '-';

                if ($recountUpdatedCount > 0) {
                    ActivityLog::record(
                        $petugasId,
                        'hitung_ulang_barang',
                        "Melakukan hitung ulang stok fisik sebanyak {$recountUpdatedCount} barang pada jadwal stock opname #{$stockOpname->id} ({$tanggalLabel}).",
                        $stockOpname->id
                    );
                }

                if ($normalUpdatedCount > 0) {
                    ActivityLog::record(
                        $petugasId,
                        'input_stok_fisik',
                        "Menginput hasil pemeriksaan stok fisik sebanyak {$normalUpdatedCount} barang pada jadwal stock opname #{$stockOpname->id} ({$tanggalLabel}).",
                        $stockOpname->id
                    );
                }
            }
        });

        if ($updatedCount === 0) {
            return redirect()
                ->route('tugas-opname.show', $stockOpname)
                ->with('error', 'Belum ada nilai stok fisik yang diisi. Silakan masukkan minimal satu angka stok fisik.');
        }

        $remainingRecount = $stockOpname->details()->where('status_kesesuaian', 'hitung_ulang')->count();

        if ($remainingRecount > 0) {
            return redirect()
                ->route('tugas-opname.show', $stockOpname)
                ->with('success', "Berhasil menyimpan {$updatedCount} barang. Masih ada {$remainingRecount} barang yang perlu dihitung ulang.");
        }

        return redirect()
            ->route('tugas-opname.show', $stockOpname)
            ->with('success', "Berhasil menyimpan hasil pemeriksaan fisik untuk {$updatedCount} barang. Selisih telah dihitung otomatis dan status jadwal kini Proses.");
    }
}
