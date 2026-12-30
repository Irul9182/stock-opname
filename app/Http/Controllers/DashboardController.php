<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StockOpname;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard sesuai role pengguna yang sedang login.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalBarang = Barang::count();
        $totalStockOpname = StockOpname::count();
        $menungguPersetujuan = StockOpname::whereIn('status', [
            'menunggu_persetujuan',
            'menunggu_verifikasi',
            'pending',
        ])->count();

        $jadwalAktif = StockOpname::whereIn('status', [
            'dijadwalkan',
            'proses',
            'hitung_ulang',
            'berlangsung',
        ])->count();

        $disetujui = StockOpname::where('status', 'disetujui')->count();
        $totalPengguna = User::count();

        $recentQuery = StockOpname::with(['admin', 'supervisor'])
            ->latest('tanggal_jadwal')
            ->latest('id');

        if ($user->role === 'petugas_warehouse') {
            $recentQuery->whereIn('status', ['dijadwalkan', 'proses', 'hitung_ulang', 'berlangsung']);
        } elseif ($user->role === 'supervisor') {
            $recentQuery->whereIn('status', ['menunggu_persetujuan', 'menunggu_verifikasi', 'pending', 'disetujui', 'ditolak']);
        }

        $recentStockOpnames = $recentQuery->take(5)->get();

        return view('dashboard', [
            'user' => $user,
            'totalBarang' => $totalBarang,
            'totalStockOpname' => $totalStockOpname,
            'menungguPersetujuan' => $menungguPersetujuan,
            'jadwalAktif' => $jadwalAktif,
            'disetujui' => $disetujui,
            'totalPengguna' => $totalPengguna,
            'recentStockOpnames' => $recentStockOpnames,
        ]);
    }
}
