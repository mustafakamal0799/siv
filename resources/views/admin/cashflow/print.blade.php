<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Arus Kas - TAKA</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Times New Roman', 'Arial', serif;
            background: white;
            padding: 20px;
            font-size: 11pt;
            color: #000;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        /* HEADER SEDERHANA */
        .header {
            text-align: center;
            margin-bottom: 25px;
        }
        
        .header h2 {
            font-size: 18pt;
            margin-bottom: 5px;
        }
        
        .header h4 {
            font-size: 14pt;
            font-weight: normal;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 10pt;
            margin-bottom: 3px;
        }
        
        .garis {
            border-top: 2px solid #000;
            margin: 10px 0 5px 0;
        }
        
        .garis-tipis {
            border-top: 1px solid #000;
            margin-bottom: 15px;
        }
        
        /* INFO */
        .info {
            margin-bottom: 20px;
            padding: 8px 0;
            border-bottom: 1px solid #ccc;
        }
        
        .info span {
            font-size: 10pt;
        }
        
        /* RINGKASAN */
        .ringkasan {
            margin: 20px 0;
            border: 1px solid #000;
        }
        
        .ringkasan table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .ringkasan td {
            padding: 10px;
            text-align: center;
            border-right: 1px solid #000;
        }
        
        .ringkasan td:last-child {
            border-right: none;
        }
        
        .ringkasan .label {
            font-size: 9pt;
            margin-bottom: 5px;
        }
        
        .ringkasan .nilai {
            font-size: 14pt;
            font-weight: bold;
        }
        
        /* TABEL */
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 10pt;
        }
        
        .table-data th {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            background: #f5f5f5;
            font-weight: bold;
        }
        
        .table-data td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        /* TANDA TANGAN */
        .ttd {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        
        .ttd-kiri, .ttd-kanan {
            text-align: center;
            width: 200px;
        }
        
        .ttd-line {
            margin-top: 50px;
            border-top: 1px solid #000;
            width: 100%;
            margin-bottom: 5px;
        }
        
        /* FOOTER */
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9pt;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h2>TAKA</h2>
            <h4>PRINT FOTOCOPY</h4>
            <p>Jl. Adhiyaksa, Sungai Miai, Banjarmasin Utara</p>
            <p>Telp: 081520417596 | Email: takaprint.15@gmail.com</p>
            <div class="garis"></div>
            <div class="garis-tipis"></div>
            
            <h3 style="margin-top: 15px;">LAPORAN ARUS KAS</h3>
            <p>Periode: {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}</p>
            @if($filterType == 'in')
                <p><strong style="color: #198754;">* Menampilkan Pemasukan Saja</strong></p>
            @elseif($filterType == 'out')
                <p><strong style="color: #dc3545;">* Menampilkan Pengeluaran Saja</strong></p>
            @endif
        </div>
        
        <!-- INFO CETAK -->
        <div class="info">
            <span>Tanggal Cetak: {{ now()->format('d/m/Y H:i:s') }} | Dicetak oleh: {{ Auth::user()->name ?? 'Administrator' }}</span>
        </div>
        
        <!-- RINGKASAN -->
        <div class="ringkasan">
            <table>
                <tr>
                    <td>
                        <div class="label">SALDO AWAL</div>
                        <div class="nilai">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</div>
                    </td>
                    <td>
                        <div class="label">TOTAL PEMASUKAN</div>
                        <div class="nilai" style="color: #198754;">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
                    </td>
                    <td>
                        <div class="label">TOTAL PENGELUARAN</div>
                        <div class="nilai" style="color: #dc3545;">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
                    </td>
                    <td>
                        <div class="label">SALDO AKHIR</div>
                        <div class="nilai">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</div>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- TABEL -->
        <table class="table-data">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="12%">Tanggal</th>
                    <th width="35%">Keterangan</th>
                    <th width="13%">Kategori</th>
                    <th width="15%">Pemasukan</th>
                    <th width="15%">Pengeluaran</th>
                    <th width="15%">Saldo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cashflows as $index => $cash)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($cash->date)->format('d/m/Y') }}</td>
                    <td>{{ $cash->description }}</td>
                    <td>{{ ucfirst($cash->category) }}</td>
                    <td class="text-right">
                        @if($cash->type === 'in')
                            Rp {{ number_format($cash->amount, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right">
                        @if($cash->type === 'out')
                            Rp {{ number_format($cash->amount, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right">Rp {{ number_format($cash->saldo, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 40px;">
                        Tidak ada data pada periode ini
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if(count($cashflows) > 0)
            <tfoot style="background: #f5f5f5; font-weight: bold;">
                <tr>
                    <td colspan="4" class="text-right">TOTAL</td>
                    <td class="text-right">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
        
        <!-- TANDA TANGAN -->
        <div class="ttd">
            <div class="ttd-kiri">
                <div>Mengetahui,</div>
                <div class="ttd-line"></div>
                <div>Pimpinan</div>
            </div>
            <div class="ttd-kanan">
                <div>Dicetak oleh,</div>
                <div class="ttd-line"></div>
                <div>{{ Auth::user()->name ?? 'Administrator' }}</div>
            </div>
        </div>
        
        <!-- FOOTER -->
        <div class="footer">
            Dokumen ini dicetak secara elektronik - TAKA PRINT FOTOCOPY
        </div>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>