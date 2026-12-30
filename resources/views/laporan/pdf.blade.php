<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stock Opname #{{ $stockOpname->id }} — RPX Logistic</title>
    <style>
        @page {
            margin: 18mm 15mm 18mm 15mm;
        }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #1e293b;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }
        .header-box {
            border-bottom: 3px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header-accent {
            border-bottom: 1px solid #1d4ed8;
            padding-bottom: 8px;
        }
        .company-name {
            font-size: 17px;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .company-sub {
            font-size: 9.5px;
            color: #475569;
            margin: 2px 0 0 0;
        }
        .report-title {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #0f172a;
            margin: 12px 0 12px 0;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .meta-table td {
            padding: 3px 4px;
            vertical-align: top;
            font-size: 9.5px;
        }
        .meta-label {
            width: 18%;
            color: #475569;
            font-weight: bold;
        }
        .meta-sep {
            width: 2%;
            color: #475569;
        }
        .meta-val {
            width: 30%;
            color: #0f172a;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .summary-table td {
            width: 25%;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            padding: 6px 8px;
            text-align: center;
        }
        .summary-label {
            font-size: 8.5px;
            color: #64748b;
            text-transform: uppercase;
            display: block;
            margin-bottom: 2px;
        }
        .summary-value {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }
        .text-success { color: #15803d; }
        .text-danger { color: #b91c1c; }
        .text-warning { color: #b45309; }
        .text-muted { color: #64748b; }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        table.data-table thead {
            display: table-header-group;
        }
        table.data-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 6px 6px;
            border: 1px solid #0f172a;
            font-size: 9px;
        }
        table.data-table td {
            padding: 5px 6px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
            font-size: 9px;
        }
        table.data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }
        .badge-success { background-color: #dcfce7; color: #166534; }
        .badge-danger { background-color: #fee2e2; color: #991b1b; }
        .badge-warning { background-color: #fef3c7; color: #92400e; }
        .badge-secondary { background-color: #e2e8f0; color: #334155; }
        .badge-primary { background-color: #dbeafe; color: #1e40af; }
        .signature-wrapper {
            width: 100%;
            margin-top: 22px;
            page-break-inside: avoid;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }
        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 0 20px;
        }
        .signature-role {
            font-weight: bold;
            font-size: 10px;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .signature-sub {
            font-size: 8.5px;
            color: #64748b;
            margin-bottom: 52px;
        }
        .signature-line {
            border-top: 1px solid #334155;
            width: 75%;
            margin: 0 auto 4px auto;
        }
        .signature-name {
            font-weight: bold;
            font-size: 10px;
            color: #0f172a;
        }
        .footer-note {
            margin-top: 20px;
            padding-top: 6px;
            border-top: 1px solid #e2e8f0;
            font-size: 8px;
            color: #64748b;
        }
    </style>
</head>
<body>
    @php
        $statusLabel = match ($stockOpname->status) {
            'dijadwalkan' => 'Dijadwalkan',
            'proses' => 'Proses',
            'hitung_ulang' => 'Hitung Ulang',
            'menunggu_persetujuan' => 'Menunggu Persetujuan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            default => ucwords(str_replace('_', ' ', $stockOpname->status)),
        };

        $statusBadgeClass = match ($stockOpname->status) {
            'disetujui' => 'badge-success',
            'menunggu_persetujuan' => 'badge-primary',
            'hitung_ulang' => 'badge-warning',
            'ditolak' => 'badge-danger',
            default => 'badge-secondary',
        };
    @endphp

    {{-- Kop Surat RPX Logistic --}}
    <div class="header-box">
        <div class="header-accent">
            <div class="company-name">RPX LOGISTIC</div>
            <div class="company-sub">Divisi Warehouse &amp; Inventory Control &mdash; Sistem Informasi Stock Opname</div>
        </div>
    </div>

    <div class="report-title">Laporan Hasil Stock Opname Barang</div>

    {{-- Informasi Dokumen --}}
    <table class="meta-table">
        <tr>
            <td class="meta-label">Nomor Laporan</td>
            <td class="meta-sep">:</td>
            <td class="meta-val"><strong>SO-{{ str_pad((string) $stockOpname->id, 5, '0', STR_PAD_LEFT) }}</strong></td>

            <td class="meta-label">Status Laporan</td>
            <td class="meta-sep">:</td>
            <td class="meta-val"><span class="badge {{ $statusBadgeClass }}">{{ $statusLabel }}</span></td>
        </tr>
        <tr>
            <td class="meta-label">Tanggal Pemeriksaan</td>
            <td class="meta-sep">:</td>
            <td class="meta-val">{{ $stockOpname->tanggal_jadwal?->format('d/m/Y') ?? '-' }}</td>

            <td class="meta-label">Supervisor</td>
            <td class="meta-sep">:</td>
            <td class="meta-val">{{ $stockOpname->supervisor?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Admin Penjadwal</td>
            <td class="meta-sep">:</td>
            <td class="meta-val">{{ $stockOpname->admin?->name ?? '-' }}</td>

            <td class="meta-label">Tanggal Disetujui</td>
            <td class="meta-sep">:</td>
            <td class="meta-val">{{ $stockOpname->tanggal_disetujui?->format('d/m/Y H:i') ?? '-' }}</td>
        </tr>
    </table>

    {{-- Ringkasan Angka --}}
    <table class="summary-table">
        <tr>
            <td>
                <span class="summary-label">Total Barang</span>
                <span class="summary-value">{{ $totalBarang }}</span>
            </td>
            <td>
                <span class="summary-label">Sesuai</span>
                <span class="summary-value text-success">{{ $sesuai }}</span>
            </td>
            <td>
                <span class="summary-label">Selisih</span>
                <span class="summary-value text-danger">{{ $selisih }}</span>
            </td>
            <td>
                <span class="summary-label">Belum Selesai</span>
                <span class="summary-value text-warning">{{ $belumSelesai }}</span>
            </td>
        </tr>
    </table>

    {{-- Tabel Detail Barang --}}
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 14%;">Kode Barang</th>
                <th style="width: 24%;">Nama Barang</th>
                <th style="width: 16%;">Lokasi</th>
                <th class="text-right" style="width: 8%;">Stok Sistem</th>
                <th class="text-right" style="width: 8%;">Stok Fisik</th>
                <th class="text-right" style="width: 7%;">Selisih</th>
                <th class="text-center" style="width: 9%;">Status</th>
                <th style="width: 9%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($stockOpname->details as $index => $detail)
                @php
                    $detailStatus = match ($detail->status_kesesuaian) {
                        'sesuai' => ['badge-success', 'Sesuai'],
                        'selisih' => ['badge-danger', 'Selisih'],
                        'hitung_ulang' => ['badge-warning', 'Hitung Ulang'],
                        default => ['badge-secondary', 'Belum Diperiksa'],
                    };
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $detail->barang?->kode_barang ?? '-' }}</strong></td>
                    <td>{{ $detail->barang?->nama_barang ?? '-' }}</td>
                    <td>{{ $detail->barang?->lokasi_penyimpanan ?? '-' }}</td>
                    <td class="text-right">{{ number_format($detail->stok_sistem) }}</td>
                    <td class="text-right">{{ $detail->stok_fisik !== null ? number_format($detail->stok_fisik) : '-' }}</td>
                    <td class="text-right">
                        @if ($detail->selisih === null)
                            -
                        @elseif ($detail->selisih === 0)
                            <span class="text-success"><strong>0</strong></span>
                        @elseif ($detail->selisih > 0)
                            <span class="text-danger"><strong>+{{ number_format($detail->selisih) }}</strong></span>
                        @else
                            <span class="text-danger"><strong>{{ number_format($detail->selisih) }}</strong></span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $detailStatus[0] }}">{{ $detailStatus[1] }}</span>
                    </td>
                    <td>{{ $detail->keterangan ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">Tidak ada data barang pada laporan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Kolom Tanda Tangan --}}
    <div class="signature-wrapper">
        <table class="signature-table">
            <tr>
                <td>
                    <div class="signature-role">Admin Warehouse</div>
                    <div class="signature-sub">Dibuat &amp; Direkap Oleh</div>
                    <div class="signature-line"></div>
                    <div class="signature-name">{{ $stockOpname->admin?->name ?? '( ............................ )' }}</div>
                </td>
                <td>
                    <div class="signature-role">Supervisor Warehouse</div>
                    <div class="signature-sub">
                        @if ($stockOpname->tanggal_disetujui)
                            Disetujui pada {{ $stockOpname->tanggal_disetujui->format('d/m/Y H:i') }}
                        @else
                            Menyetujui
                        @endif
                    </div>
                    <div class="signature-line"></div>
                    <div class="signature-name">{{ $stockOpname->supervisor?->name ?? '( ............................ )' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer-note">
        Dokumen ini dihasilkan secara otomatis oleh Sistem Stock Opname RPX Logistic pada {{ $printedAt->format('d/m/Y H:i') }} oleh {{ $printedBy }}.
    </div>
</body>
</html>
