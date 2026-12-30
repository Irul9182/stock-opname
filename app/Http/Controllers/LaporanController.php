<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Menampilkan seluruh riwayat laporan stock opname dengan filter periode dan pencarian.
     */
    public function index(Request $request): View
    {
        $tanggalDari = trim((string) $request->input('tanggal_dari', ''));
        $tanggalSampai = trim((string) $request->input('tanggal_sampai', ''));
        $search = trim((string) $request->input('search', ''));

        $stockOpnames = StockOpname::with(['admin', 'supervisor'])
            ->withCount([
                'details',
                'details as sesuai_count' => fn ($query) => $query->where('status_kesesuaian', 'sesuai'),
                'details as selisih_count' => fn ($query) => $query->where('status_kesesuaian', 'selisih'),
                'details as belum_diperiksa_count' => fn ($query) => $query->where('status_kesesuaian', 'belum_diperiksa'),
                'details as hitung_ulang_count' => fn ($query) => $query->where('status_kesesuaian', 'hitung_ulang'),
            ])
            ->when($tanggalDari !== '', fn ($query) => $query->whereDate('tanggal_jadwal', '>=', $tanggalDari))
            ->when($tanggalSampai !== '', fn ($query) => $query->whereDate('tanggal_jadwal', '<=', $tanggalSampai))
            ->when($search !== '', function ($query) use ($search) {
                $normalizedStatus = strtolower(str_replace(' ', '_', $search));
                $normalizedDate = null;

                if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $search, $matches)) {
                    $normalizedDate = "{$matches[3]}-{$matches[2]}-{$matches[1]}";
                }

                $query->where(function ($subQuery) use ($search, $normalizedStatus, $normalizedDate) {
                    $subQuery->where('status', 'like', "%{$normalizedStatus}%")
                        ->orWhere('tanggal_jadwal', 'like', "%{$search}%");

                    if ($normalizedDate !== null) {
                        $subQuery->orWhereDate('tanggal_jadwal', $normalizedDate);
                    }
                });
            })
            ->latest('tanggal_jadwal')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('laporan.index', [
            'stockOpnames' => $stockOpnames,
            'tanggalDari' => $tanggalDari,
            'tanggalSampai' => $tanggalSampai,
            'search' => $search,
        ]);
    }

    /**
     * Menampilkan rincian hasil pemeriksaan stock opname.
     */
    public function show(StockOpname $stockOpname): View
    {
        $stockOpname->load([
            'admin',
            'supervisor',
            'details' => fn ($query) => $query->with('barang')->orderBy('id'),
        ]);

        $totalBarang = $stockOpname->details->count();
        $sesuai = $stockOpname->details->where('status_kesesuaian', 'sesuai')->count();
        $selisih = $stockOpname->details->where('status_kesesuaian', 'selisih')->count();
        $belumSelesai = $stockOpname->details->whereIn('status_kesesuaian', ['belum_diperiksa', 'hitung_ulang'])->count();

        return view('laporan.show', [
            'stockOpname' => $stockOpname,
            'totalBarang' => $totalBarang,
            'sesuai' => $sesuai,
            'selisih' => $selisih,
            'belumSelesai' => $belumSelesai,
        ]);
    }

    /**
     * Menghasilkan dan mengunduh laporan stock opname dalam format PDF.
     */
    public function downloadPdf(Request $request, StockOpname $stockOpname): Response
    {
        $stockOpname->load([
            'admin',
            'supervisor',
            'details' => fn ($query) => $query->with('barang')->orderBy('id'),
        ]);

        $totalBarang = $stockOpname->details->count();
        $sesuai = $stockOpname->details->where('status_kesesuaian', 'sesuai')->count();
        $selisih = $stockOpname->details->where('status_kesesuaian', 'selisih')->count();
        $belumSelesai = $stockOpname->details->whereIn('status_kesesuaian', ['belum_diperiksa', 'hitung_ulang'])->count();

        $pdf = Pdf::loadView('laporan.pdf', [
            'stockOpname' => $stockOpname,
            'totalBarang' => $totalBarang,
            'sesuai' => $sesuai,
            'selisih' => $selisih,
            'belumSelesai' => $belumSelesai,
            'printedBy' => $request->user()?->name ?? '-',
            'printedAt' => now(),
        ])->setPaper('a4', 'portrait');

        $datePart = $stockOpname->tanggal_jadwal?->format('Y-m-d') ?? now()->format('Y-m-d');
        $filename = "laporan-stock-opname-{$datePart}-id-{$stockOpname->id}.pdf";

        return $pdf->download($filename);
    }
}
