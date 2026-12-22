<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ $filters['jenis'] === 'kunjungan' ? 'Kunjungan' : 'Transaksi' }} — {{ $filters['label'] }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            color: #1e293b;
            margin: 0;
        }
        .header {
            border-bottom: 2px solid #0d9488;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .brand {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
            color: #0f172a;
        }
        .subtitle {
            font-size: 10px;
            color: #64748b;
            margin-top: 3px;
        }
        .meta {
            margin-bottom: 14px;
            color: #475569;
        }
        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .summary td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            vertical-align: top;
        }
        .summary .label {
            color: #64748b;
            font-size: 8px;
            text-transform: uppercase;
        }
        .summary .value {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 4px;
        }
        h2 {
            font-size: 12px;
            margin: 0 0 8px 0;
            color: #0f172a;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
        }
        table.data th {
            background-color: #0f172a;
            color: #ffffff;
            text-align: left;
            padding: 7px 8px;
            font-size: 9px;
        }
        table.data td {
            border-bottom: 1px solid #e2e8f0;
            padding: 6px 8px;
            font-size: 9px;
        }
        table.data tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .right { text-align: right; }
        .empty { text-align: center; padding: 20px; color: #64748b; }
        .footer {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            color: #64748b;
            font-size: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">SI KLINIK</div>
        <div class="subtitle">Laporan {{ $filters['jenis'] === 'kunjungan' ? 'Kunjungan' : 'Transaksi' }} · Periode {{ $filters['label'] }}</div>
    </div>

    <div class="meta">
        Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }} &nbsp;|&nbsp;
        Filter: {{ ucfirst($filters['mode']) }} &nbsp;|&nbsp;
        Dibuat oleh: {{ e(auth()->user()?->name) }}
    </div>

    <table class="summary">
        <tr>
            <td><div class="label">Total Kunjungan</div><div class="value">{{ $summary['total_kunjungan'] }}</div></td>
            <td><div class="label">Transaksi Lunas</div><div class="value">{{ $summary['transaksi_lunas'] }}</div></td>
            <td><div class="label">Total Pendapatan</div><div class="value">Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}</div></td>
        </tr>
    </table>

    <h2>{{ $filters['jenis'] === 'kunjungan' ? 'Rincian Kunjungan' : 'Rincian Transaksi' }}</h2>
    @if ($filters['jenis'] === 'kunjungan')
        <table class="data">
            <thead>
                <tr>
                    <th>No. Kunjungan</th>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Layanan</th>
                    <th>Status</th>
                    <th class="right">Tagihan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>{{ e($row->visit_number) }}</td>
                        <td>{{ $row->visit_date->format('d/m/Y') }}</td>
                        <td>{{ e($row->patient?->name) }}</td>
                        <td>{{ e($row->doctor?->doctor_name) }}</td>
                        <td>{{ e($row->service?->service_name) }}</td>
                        <td>{{ e($row->visit_status) }}</td>
                        <td class="right">Rp {{ number_format($row->totalBill(), 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Tidak ada data kunjungan pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th>No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Metode</th>
                    <th>Kasir</th>
                    <th class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>{{ e($row->transaction_number) }}</td>
                        <td>{{ $row->transaction_date->format('d/m/Y') }}</td>
                        <td>{{ e($row->visit?->patient?->name) }}</td>
                        <td>{{ e($row->visit?->doctor?->doctor_name) }}</td>
                        <td>{{ e($row->payment_method) }}</td>
                        <td>{{ e($row->cashier?->name) }}</td>
                        <td class="right">Rp {{ number_format((float) $row->total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Tidak ada data transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <div class="footer">
        SI Klinik — Laporan resmi sistem informasi klinik. Data diambil dari transaksi dan kunjungan yang tercatat pada periode {{ $filters['label'] }}.
    </div>
</body>
</html>
