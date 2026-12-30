# Sistem Stock Opname — RPX Logistic

Aplikasi web berbasis Laravel untuk mengelola jadwal stock opname, pemeriksaan stok fisik barang di warehouse, persetujuan laporan, dan cetak laporan PDF.

## Role dan Wewenang

- **Admin (`admin`)**: Mengelola data pengguna (khusus tambah Admin/Petugas Warehouse dan edit/hapus Petugas Warehouse), mengelola master barang, membuat jadwal stock opname, meminta hitung ulang untuk barang yang selisih, mengajukan laporan ke Supervisor, serta melihat dan mengunduh laporan PDF.
- **Petugas Warehouse (`petugas_warehouse`)**: Menginput stok fisik barang pada jadwal aktif (`dijadwalkan`, `proses`, `hitung_ulang`), melakukan hitung ulang saat diminta Admin, serta melihat riwayat tugas dan log aktivitas pribadi di `/riwayat-tugas`.
- **Supervisor (`supervisor`)**: Meninjau perbandingan stok sistem dan fisik pada laporan berstatus `menunggu_persetujuan`, menyetujui (approve) laporan, serta melihat dan mengunduh laporan PDF.
- **Semua Role**: Mengubah nama, username, dan password akun sendiri di halaman `/profil` (dengan verifikasi password saat ini).

## Alur Stock Opname

1. Admin membuat jadwal di menu **Jadwal & Rekap Stock Opname** dan memilih barang yang akan diperiksa. Stok sistem saat itu disalin ke `stock_opname_details` dengan status `belum_diperiksa`.
2. Petugas Warehouse membuka **Tugas Stock Opname** lalu mengisi jumlah stok fisik dan keterangan opsional. Sistem menghitung `selisih = stok_fisik - stok_sistem` serta menetapkan status `sesuai` atau `selisih`.
3. Admin memeriksa hasil perbandingan. Jika ada selisih, Admin bisa menekan **Minta Hitung Ulang** agar petugas mengecek ulang barang tersebut.
4. Setelah semua barang diperiksa, Admin mengajukan laporan ke Supervisor (`menunggu_persetujuan`).
5. Supervisor memeriksa rincian dan menekan **Setujui Laporan (Approve)** untuk mengubah status menjadi `disetujui` sekaligus mencatat `supervisor_id` dan `tanggal_disetujui`.
6. Laporan dapat difilter berdasarkan periode tanggal dan diunduh dalam format PDF melalui menu **Laporan**.

## Instalasi Lokal

Pastikan PHP 8.3+, Composer, dan database MySQL/MariaDB sudah aktif.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database di file `.env`, lalu jalankan migrasi dan seeder:

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

## Akun Awal (Seeder)

Semua akun awal menggunakan password `password123`:

| Role | Username |
| --- | --- |
| Admin | `admin` |
| Petugas Warehouse | `petugas` |
| Supervisor | `supervisor` |
