<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Seed 5 data dummy barang logistik RPX.
     */
    public function run(): void
    {
        $barangs = [
            [
                'kode_barang' => 'RPX-PKG-001',
                'nama_barang' => 'Karton Box Ekspres Ukuran S (20x15x10 cm)',
                'lokasi_penyimpanan' => 'Rak A-01 / Zona Packaging',
                'stok_sistem' => 250,
            ],
            [
                'kode_barang' => 'RPX-PKG-002',
                'nama_barang' => 'Karton Box Kargo Ukuran L (60x40x40 cm)',
                'lokasi_penyimpanan' => 'Rak A-02 / Zona Packaging',
                'stok_sistem' => 140,
            ],
            [
                'kode_barang' => 'RPX-CRG-003',
                'nama_barang' => 'Paket Elektronik Konsumen - Shipment JKT-SBY',
                'lokasi_penyimpanan' => 'Rak B-04 / Zona High Value',
                'stok_sistem' => 45,
            ],
            [
                'kode_barang' => 'RPX-CRG-004',
                'nama_barang' => 'Kargo Sparepart Otomotif - Palet Industri',
                'lokasi_penyimpanan' => 'Zona C-01 / Heavy Cargo Bay',
                'stok_sistem' => 32,
            ],
            [
                'kode_barang' => 'RPX-SUP-005',
                'nama_barang' => 'Thermal Label Resi AWB & Segel Keamanan',
                'lokasi_penyimpanan' => 'Rak D-02 / Zona Operasional',
                'stok_sistem' => 500,
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::updateOrCreate(
                ['kode_barang' => $barang['kode_barang']],
                $barang
            );
        }
    }
}
