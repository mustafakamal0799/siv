<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Gaji - TAKA Print</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: white;
            padding: 20px;
            font-size: 12px;
        }
        
        .print-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
        }
        
        /* Header Print TAKA Style */
        .print-header-taka {
            margin-bottom: 20px;
        }
        
        .logo-area {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .logo-area img {
            width: 80px;
            height: auto;
        }
        
        .company-name {
            text-align: center;
            margin: 5px 0;
        }
        
        .company-name h3 {
            font-size: 22px;
            font-weight: bold;
            margin: 0;
            letter-spacing: 2px;
        }
        
        .company-name h5 {
            font-size: 16px;
            font-weight: 600;
            margin: -5px 0 0 0;
        }
        
        .company-address {
            text-align: center;
            font-size: 11px;
            margin: 5px 0;
            color: #444;
        }
        
        .company-contact {
            text-align: center;
            font-size: 10px;
            margin: 3px 0;
            color: #666;
            font-style: italic;
        }
        
        .double-line {
            border: 2px solid #000;
            margin: 10px 0 5px 0;
        }
        
        .single-line {
            border: 1px solid #000;
            margin: 0 0 15px 0;
        }
        
        .report-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .filter-info {
            background: #f8f9fa;
            padding: 10px;
            margin-bottom: 20px;
            border-left: 3px solid #28a745;
            font-size: 11px;
        }
        
        .print-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .print-table th {
            background: #f2f2f2;
            border: 1px solid #ddd;
            padding: 10px 8px;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
        }
        
        .print-table td {
            border: 1px solid #ddd;
            padding: 8px;
            vertical-align: top;
            font-size: 11px;
        }
        
        .total-section {
            margin-top: 30px;
            text-align: right;
            border-top: 2px solid #333;
            padding-top: 20px;
        }
        
        .total-box {
            background: #f8f9fa;
            padding: 15px 20px;
            display: inline-block;
            min-width: 300px;
        }
        
        .total-box h3 {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
            color: #28a745;
        }
        
        .print-footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        
        .signature {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-item {
            text-align: center;
            width: 200px;
        }
        
        .signature-line {
            margin-top: 50px;
            border-top: 1px solid #333;
            width: 100%;
            margin-bottom: 10px;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-end {
            text-align: right;
        }
        
        .fw-bold {
            font-weight: bold;
        }
        
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
            .print-table tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="print-container">
        {{-- HEADER TAKA STYLE --}}
        <div class="print-header-taka">
            <div class="logo-area">
                <img src="{{ public_path('image/logo-TAKA.png') }}" alt="Logo TAKA" style="width: 80px;" onerror="this.style.display='none'">
            </div>
            <div class="company-name">
                <h3>TAKA</h3>
                <h5>PRINT FOTOCOPY</h5>
            </div>
            <div class="company-address">
                Jl. Adhiyaksa, Sungai Miai, Banjarmasin Utara, Kalimantan Selatan
            </div>
            <div class="company-contact">
                081520417596 || takaprint.15@gmail.com
            </div>
            <hr class="double-line">
            <hr class="single-line">
            
            <div class="report-title">
                LAPORAN GAJI KARYAWAN
            </div>
        </div>

        {{-- FILTER INFO --}}
        <div class="filter-info">
            <strong>Periode:</strong> {{ \Carbon\Carbon::parse($periode)->translatedFormat('F Y') }}<br>
            <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i:s') }}
        </div>

        {{-- TABEL --}}
        <table class="print-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Karyawan</th>
                    <th>Periode</th>
                    <th class="text-center">Hari Kerja</th>
                    <th class="text-end">Gaji Pokok</th>
                    <th class="text-end">Potongan</th>
                    <th class="text-end">Lembur</th>
                    <th class="text-end">Total Gaji</th>
                    <th>Tanggal Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrolls as $i => $p)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $p->user->name }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($p->periode)->translatedFormat('F Y') }}</td>
                    <td class="text-center">{{ $p->hari_kerja }}</td>
                    <td class="text-end">Rp {{ number_format($p->gaji_pokok, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($p->potongan, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($p->lembur_uang, 0, ',', '.') }}</td>
                    <td class="text-end fw-bold">Rp {{ number_format($p->total_gaji, 0, ',', '.') }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data gaji</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="7" class="text-end">GRAND TOTAL</td>
                    <td class="text-end">Rp {{ number_format($payrolls->sum('total_gaji'), 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        {{-- SIGNATURE --}}
        <div class="signature">
            <div class="signature-item">
                <div class="signature-line"></div>
                <div>Mengetahui,</div>
                <div style="margin-top: 5px;">Pimpinan</div>
                <div style="margin-top: 30px;">(_________________)</div>
            </div>
            <div class="signature-item">
                <div class="signature-line"></div>
                <div>Dicetak oleh,</div>
                <div style="margin-top: 5px;">Admin</div>
                <div style="margin-top: 30px;">({{ auth()->user()->name ?? '_____________' }})</div>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="print-footer">
            <i class="bi bi-printer"></i> Dokumen ini dicetak secara elektronik<br>
            TAKA PRINT FOTOCOPY - Layanan Cetak & Fotocopy Terpercaya
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>