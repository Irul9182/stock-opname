<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'aksi',
    'referensi_id',
    'deskripsi',
])]
class ActivityLog extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'referensi_id' => 'integer',
        ];
    }

    /**
     * Pengguna yang melakukan aktivitas.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Helper untuk mencatat log aktivitas secara konsisten.
     */
    public static function record(int $userId, string $aksi, string $deskripsi, ?int $referensiId = null): self
    {
        return self::create([
            'user_id' => $userId,
            'aksi' => mb_substr($aksi, 0, 100),
            'referensi_id' => $referensiId,
            'deskripsi' => $deskripsi,
        ]);
    }

    /**
     * Label aksi yang mudah dibaca untuk tampilan UI.
     */
    public function aksiLabel(): string
    {
        return match ($this->aksi) {
            'buat_jadwal_opname' => 'Buat Jadwal Opname',
            'minta_hitung_ulang' => 'Minta Hitung Ulang',
            'ajukan_ke_supervisor' => 'Ajukan ke Supervisor',
            'input_stok_fisik' => 'Input Stok Fisik',
            'hitung_ulang_barang' => 'Hitung Ulang Barang',
            'setujui_laporan' => 'Setujui Laporan',
            'ubah_profil' => 'Ubah Profil Akun',
            default => ucwords(str_replace('_', ' ', (string) $this->aksi)),
        };
    }

    /**
     * Kelas badge Bootstrap untuk tiap jenis aksi.
     */
    public function badgeClass(): string
    {
        return match ($this->aksi) {
            'buat_jadwal_opname' => 'bg-primary',
            'minta_hitung_ulang' => 'bg-warning text-dark',
            'ajukan_ke_supervisor' => 'bg-info text-dark',
            'input_stok_fisik' => 'bg-primary',
            'hitung_ulang_barang' => 'bg-warning text-dark',
            'setujui_laporan' => 'bg-success',
            'ubah_profil' => 'bg-secondary',
            default => 'bg-dark',
        };
    }
}
