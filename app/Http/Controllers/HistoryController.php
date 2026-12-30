<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    /**
     * Menampilkan Riwayat Tugas Stock Opname & Log Aktivitas milik user yang sedang login.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $activeTab = $request->input('tab') === 'aktivitas' ? 'aktivitas' : 'tugas';
        $tanggalDari = trim((string) $request->input('tanggal_dari', ''));
        $tanggalSampai = trim((string) $request->input('tanggal_sampai', ''));
        $status = trim((string) $request->input('status', ''));

        $tugasQuery = StockOpname::with(['admin', 'supervisor']);

        if ($user->role === 'admin') {
            $tugasQuery->where('admin_id', $user->id)
                ->withCount([
                    'details',
                    'details as sesuai_count' => fn ($query) => $query->where('status_kesesuaian', 'sesuai'),
                    'details as selisih_count' => fn ($query) => $query->where('status_kesesuaian', 'selisih'),
                ]);
        } elseif ($user->role === 'petugas_warehouse') {
            $tugasQuery->whereHas('details', fn ($query) => $query->where('petugas_id', $user->id))
                ->withCount([
                    'details',
                    'details as diperiksa_saya_count' => fn ($query) => $query->where('petugas_id', $user->id),
                    'details as sesuai_count' => fn ($query) => $query->where('petugas_id', $user->id)->where('status_kesesuaian', 'sesuai'),
                    'details as selisih_count' => fn ($query) => $query->where('petugas_id', $user->id)->where('status_kesesuaian', 'selisih'),
                ])
                ->withMax(
                    ['details as terakhir_periksa_saya' => fn ($query) => $query->where('petugas_id', $user->id)],
                    'checked_at'
                );
        } else {
            $tugasQuery->where('supervisor_id', $user->id)
                ->withCount([
                    'details',
                    'details as sesuai_count' => fn ($query) => $query->where('status_kesesuaian', 'sesuai'),
                    'details as selisih_count' => fn ($query) => $query->where('status_kesesuaian', 'selisih'),
                ]);
        }

        $riwayatTugas = $tugasQuery
            ->when($tanggalDari !== '', fn ($query) => $query->whereDate('tanggal_jadwal', '>=', $tanggalDari))
            ->when($tanggalSampai !== '', fn ($query) => $query->whereDate('tanggal_jadwal', '<=', $tanggalSampai))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest('tanggal_jadwal')
            ->latest('id')
            ->paginate(10, ['*'], 'tugas_page')
            ->appends([
                'tab' => 'tugas',
                'tanggal_dari' => $tanggalDari !== '' ? $tanggalDari : null,
                'tanggal_sampai' => $tanggalSampai !== '' ? $tanggalSampai : null,
                'status' => $status !== '' ? $status : null,
            ]);

        $activityLogs = ActivityLog::where('user_id', $user->id)
            ->latest('created_at')
            ->latest('id')
            ->paginate(12, ['*'], 'log_page')
            ->appends(['tab' => 'aktivitas']);

        return view('history.index', [
            'user' => $user,
            'activeTab' => $activeTab,
            'tanggalDari' => $tanggalDari,
            'tanggalSampai' => $tanggalSampai,
            'status' => $status,
            'riwayatTugas' => $riwayatTugas,
            'activityLogs' => $activityLogs,
        ]);
    }

    /**
     * Menampilkan detail riwayat tugas milik user yang sedang login (khususnya Petugas Warehouse).
     */
    public function show(Request $request, StockOpname $stockOpname): View
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            abort_if($stockOpname->admin_id !== $user->id, 403, 'Anda hanya dapat melihat riwayat tugas milik Anda sendiri.');
        } elseif ($user->role === 'supervisor') {
            abort_if($stockOpname->supervisor_id !== $user->id, 403, 'Anda hanya dapat melihat riwayat persetujuan milik Anda sendiri.');
        } else {
            $hasInspected = $stockOpname->details()->where('petugas_id', $user->id)->exists();
            abort_if(! $hasInspected, 403, 'Anda hanya dapat melihat riwayat pemeriksaan barang yang pernah Anda kerjakan.');
        }

        $stockOpname->load([
            'admin',
            'supervisor',
            'details' => function ($query) use ($user) {
                $query->with(['barang', 'petugas'])->orderBy('id');
                if ($user->role === 'petugas_warehouse') {
                    $query->where('petugas_id', $user->id);
                }
            },
        ]);

        return view('history.show', [
            'user' => $user,
            'stockOpname' => $stockOpname,
        ]);
    }
}
