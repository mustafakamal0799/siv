<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok - TAKA Print</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; padding: 20px; font-size: 11px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h3 { font-size: 18px; }
        .header h5 { font-size: 14px; }
        .filter-info { background: #f8f9fa; padding: 10px; margin-bottom: 20px; border-left: 3px solid #0d6efd; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f2f2f2; text-align: center; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .summary { margin-top: 20px; padding: 10px; background: #f8f9fa; display: inline-block; }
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
            <h4>LAPORAN STOK BARANG</h4>
        </div>

        <div class="filter-info">
            <strong>Tipe Produk:</strong> 
            @if(request('type') == 'barang')
                Barang (Ada Stok)
            @elseif(request('type') == 'jasa')
                Jasa (Tanpa Stok)
            @else
                Semua Tipe
            @endif
            <br>
            <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i:s') }}
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Tipe</th>
                    @if(request('type') != 'jasa')
                    <th class="text-center">Stok</th>
                    <th class="text-center">Minimal</th>
                    <th class="text-center">Status</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $i => $p)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $p->nama_barang }}</td>
                    <td class="text-center">{{ ucfirst($p->type) }}</td>
                    @if(request('type') != 'jasa')
                        @if($p->type == 'barang')
                            <td class="text-center">{{ number_format($p->stok_barang) }}</td>
                            <td class="text-center">{{ number_format($p->minimal_barang) }}</td>
                            <td class="text-center">
                                @if($p->stok_barang == 0) Habis
                                @elseif($p->stok_barang <= $p->minimal_barang) Menipis
                                @else Aman @endif
                            </td>
                        @else
                            <td colspan="3" class="text-center text-muted">- Jasa tidak memiliki stok -</td>
                        @endif
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <strong>Ringkasan:</strong><br>
            Total Produk: {{ $products->count() }}<br>
            Barang (dengan stok): {{ $products->where('type', 'barang')->count() }}<br>
            Jasa (tanpa stok): {{ $products->where('type', 'jasa')->count() }}<br>
            Stok Habis: {{ $habis }}<br>
            Stok Menipis: {{ $menipis }}
        </div>

        <div class="signature">
            <div class="signature-item">
                <div class="signature-line"></div>
                <div>Mengetahui, Pimpinan</div>
                <div style="margin-top:30px;">(_________________)</div>
            </div>
            <div class="signature-item">
                <div class="signature-line"></div>
                <div>Dicetak oleh, Admin</div>
                <div style="margin-top:30px;">({{ auth()->user()->name ?? '_____________' }})</div>
            </div>
        </div>

        <div class="footer">
            TAKA PRINT FOTOCOPY - Layanan Cetak & Fotocopy Terpercaya
        </div>
    </div>
    <script>window.onload = function() { window.print(); }</script>
</body>
</html>