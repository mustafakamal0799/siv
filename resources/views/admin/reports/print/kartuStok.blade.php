<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Stok - {{ $product->nama_barang }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; padding: 20px; font-size: 11px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h3 { font-size: 18px; }
        .header h5 { font-size: 14px; }
        .info-box { margin-bottom: 20px; padding: 10px; background: #f8f9fa; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background: #f2f2f2; }
        .total-box { margin-top: 20px; text-align: right; padding: 10px; background: #f8f9fa; }
        .signature { margin-top: 40px; display: flex; justify-content: space-between; }
        .signature-item { text-align: center; width: 200px; }
        .signature-line { margin-top: 40px; border-top: 1px solid #000; }
        .footer { margin-top: 30px; text-align: center; font-size: 9px; color: #999; }
        @media print { body { padding: 0; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h3>TAKA PRINT FOTOCOPY</h3>
            <h5>Jl. Adhiyaksa, Sungai Miai, Banjarmasin Utara</h5>
            <p>081520417596 | takaprint.15@gmail.com</p>
            <hr>
            <h4>KARTU STOK</h4>
        </div>

        <div class="info-box">
            <strong>Nama Barang:</strong> {{ $product->nama_barang }} &nbsp;|&nbsp;
            <strong>Tipe:</strong> {{ ucfirst($product->type) }} &nbsp;|&nbsp;
            <strong>Stok Saat Ini:</strong> {{ number_format($product->stok_barang) }} &nbsp;|&nbsp;
            <strong>Minimal Stok:</strong> {{ number_format($product->minimal_barang) }}
        </div>

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Referensi</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Saldo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($movements as $m)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($m->date)->format('d/m/Y') }}</td>
                    <td>{{ $m->reference ?? '-' }}</td>
                    <td class="text-success">{{ $m->type == 'in' ? '+ '.number_format($m->qty) : '-' }}</td>
                    <td class="text-danger">{{ $m->type == 'out' ? '- '.number_format($m->qty) : '-' }}</td>
                    <td>{{ number_format($m->saldo) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-box">
            <strong>Total Transaksi:</strong> {{ $movements->count() }} mutasi
        </div>

        <div class="signature">
            <div>
                <div class="signature-line"></div>
                Mengetahui, Pimpinan
            </div>
            <div>
                <div class="signature-line"></div>
                Admin
            </div>
        </div>
        <div class="footer">Dicetak: {{ now()->format('d/m/Y H:i:s') }}</div>
    </div>
    <script>window.print();</script>
</body>
</html>     