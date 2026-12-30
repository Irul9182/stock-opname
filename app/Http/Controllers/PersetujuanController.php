<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\StockOpname;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersetujuanController extends Controller
{
    /**
     * Status yang relevan untuk halaman persetujuan Supervisor.
     *
     * @var list<string>
     */
    private const REVIEW_STATUSES = ['menunggu_persetujuan', 'disetujui'];

    /**
     * Menampilkan daftar stock opname berstatus menunggu_persetujuan dan disetujui.
     */
    public function index(Request $request): View
    {
        abort_if($request->user()?->role !== 'supervisor', 403, 'Hanya Supervisor yang berwenang mengakses halaman persetujuan laporan.');

        $status = trim((string) $request->input('status', ''));

        $stockOpnames = StockOpname::with(['admin', 'supervisor'])
            ->whereIn('status', self::REVIEW_STATUSES)
            ->when(in_array($status, self::REVIEW_STATUSES, true), fn ($query) => $query->where('status', $status))
            ->withCount([
                'details',
                'details as sesuai_count' => fn ($query) => $query->where('status_kesesuaian', 'sesuai'),
                'details as selisih_count' => fn ($query) => $query->where('status_kesesuaian', 'selisih'),
            ])
            ->orderByRaw("CASE status WHEN 'menunggu_persetujuan' THEN 1 ELSE 2 END")
            ->latest('tanggal_jadwal')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('persetujuan.index', [
            'stockOpnames' => $stockOpnames,
            'status' => $status,
        ]);
    }

    /**
     * Menampilkan detail perbandingan stok untuk ditinjau dan disetujui Supervisor.
     */
    public function show(Request $request, StockOpname $stockOpname): View|RedirectResponse
    {
        abort_if($request->user()?->role !== 'supervisor', 403, 'Hanya Supervisor yang berwenang mengakses halaman persetujuan laporan.');

        if (! in_array($stockOpname->status, self::REVIEW_STATUSES, true)) {
            return redirect()
                ->route('persetujuan.index')
                ->with('error', 'Laporan ini belum diajukan ke Supervisor atau tidak tersedia untuk persetujuan.');
        }

        $stockOpname->load([
            'admin',
            'supervisor',
            'details' => fn ($query) => $query->with('barang')->orderBy('id'),
        ]);

        $totalBarang = $stockOpname->details->count();
        $sesuai = $stockOpname->details->where('status_kesesuaian', 'sesuai')->count();
        $selisih = $stockOpname->details->where('status_kesesuaian', 'selisih')->count();

        $swalSummary = [
            'tanggal' => $stockOpname->tanggal_jadwal?->format('d/m/Y') ?? '-',
            'total_barang' => $totalBarang,
            'sesuai' => $sesuai,
            'selisih' => $selisih,
        ];

        $swalItems = $stockOpname->details->map(fn ($detail): array => [
            'kode_barang' => $detail->barang?->kode_barang ?? '-',
            'nama_barang' => $detail->barang?->nama_barang ?? '-',
            'stok_sistem' => $detail->stok_sistem,
            'stok_fisik' => $detail->stok_fisik,
            'selisih' => $detail->selisih,
        ])->values()->all();

        return view('persetujuan.show', [
            'stockOpname' => $stockOpname,
            'totalBarang' => $totalBarang,
            'sesuai' => $sesuai,
            'selisih' => $selisih,
            'swalSummary' => $swalSummary,
            'swalItems' => $swalItems,
        ]);
    }

    /**
     * Menyetujui (Approve) laporan stock opname.
     */
    public function approve(Request $request, StockOpname $stockOpname): RedirectResponse
    {
        abort_if($request->user()?->role !== 'supervisor', 403, 'Hanya Supervisor yang berwenang menyetujui laporan stock opname.');

        if ($stockOpname->status !== 'menunggu_persetujuan') {
            return redirect()
                ->route('persetujuan.show', $stockOpname)
                ->with('error', 'Hanya laporan berstatus Menunggu Persetujuan yang dapat disetujui.');
        }

        $stockOpname->update([
            'status' => 'disetujui',
            'supervisor_id' => $request->user()->id,
            'tanggal_disetujui' => now(),
        ]);

        ActivityLog::record(
            $request->user()->id,
            'setujui_laporan',
            "Menyetujui (Approve) laporan stock opname #{$stockOpname->id} tanggal {$stockOpname->tanggal_jadwal?->format('d/m/Y')}.",
            $stockOpname->id
        );

        return redirect()
            ->route('persetujuan.show', $stockOpname)
            ->with('success', 'Laporan stock opname berhasil disetujui.');
    }
}
