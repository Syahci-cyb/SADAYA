<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan Donasi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 20px; }
        .header p { margin: 5px 0; font-size: 12px; color: #666; }
        .summary { width: 100%; margin-bottom: 30px; }
        .summary td { padding: 10px; border: 1px solid #ddd; background: #f9f9f9; }
        .summary .label { font-weight: bold; color: #555; }
        .summary .value { font-size: 16px; font-weight: bold; text-align: right; }
        .table-section { margin-top: 20px; }
        .table-section h2 { font-size: 14px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f2f2f2; border: 1px solid #ddd; padding: 8px; text-align: left; }
        td { border: 1px solid #ddd; padding: 8px; }
        .text-right { text-align: right; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: right; font-size: 10px; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN KEUANGAN DONASI</h1>
        <p>Periode: {{ $fromDate }} s/d {{ $toDate }}</p>
    </div>

    <table class="summary">
        <tr>
            <td class="label">Total Donasi (Pemasukan)</td>
            <td class="value">Rp {{ number_format($summary['total_donations'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="label">Total Penyaluran (Pengeluaran)</td>
            <td class="value text-danger">Rp {{ number_format($summary['total_disbursements'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="label">Saldo Akhir</td>
            <td class="value" style="color: green;">Rp {{ number_format($summary['net_balance'], 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="table-section">
        <h2>Rincian Donasi Terkini</h2>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Donatur</th>
                    <th>Metode</th>
                    <th class="text-right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donations as $donation)
                <tr>
                    <td>{{ $donation->created_at->format('d/m/Y') }}</td>
                    <td>{{ $donation->is_anonymous ? 'Hamba Allah' : ($donation->user->name ?? 'User') }}</td>
                    <td>{{ $donation->payment_method }}</td>
                    <td class="text-right">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="table-section" style="margin-top: 40px;">
        <h2>Rincian Penyaluran Terkini</h2>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Penerima</th>
                    <th>Keterangan</th>
                    <th class="text-right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($disbursements as $disbursement)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($disbursement->disbursement_date)->format('d/m/Y') }}</td>
                    <td>{{ $disbursement->recipient_name }}</td>
                    <td>{{ $disbursement->description }}</td>
                    <td class="text-right">Rp {{ number_format($disbursement->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
