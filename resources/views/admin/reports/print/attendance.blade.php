<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi - TAKA</title>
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
        
        /* Filter Info */
        .filter-info {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 20px;
            font-size: 11px;
        }
        
        /* Tabel */
        .print-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .print-table th {
            border: 1px solid #000;
            padding: 10px 8px;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
            background: #f5f5f5;
        }
        
        .print-table td {
            border: 1px solid #000;
            padding: 8px;
            vertical-align: top;
            font-size: 11px;
        }
        
        /* Summary Section */
        .summary-section {
            margin: 25px 0;
            border: 1px solid #ccc;
            padding: 15px;
        }
        
        .summary-title {
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 10px;
            text-align: center;
        }
        
        .summary-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 10px;
        }
        
        .summary-item {
            flex: 1;
            min-width: 100px;
            text-align: center;
            padding: 8px;
            border-right: 1px solid #ddd;
        }
        
        .summary-item:last-child {
            border-right: none;
        }
        
        .summary-label {
            font-size: 10px;
            margin-bottom: 5px;
        }
        
        .summary-value {
            font-size: 16px;
            font-weight: bold;
        }
        
        /* Footer */
        .print-footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        
        /* Signature */
        .signature {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-item {
            text-align: center;
            width: 200px;
        }
        
        /* Page break */
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
            
            .no-break {
                page-break-inside: avoid;
            }
            
            .print-table tr {
                page-break-inside: avoid;
            }
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-left {
            text-align: left;
        }
        
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="print-container">
        {{-- HEADER TAKA STYLE SAMA SEPERTI CONTOH --}}
        <div class="print-header-taka">
            <div class="logo-area">
                <img src="{{ public_path('image/logo_taka2.png') }}" style="width: 80px;">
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
                LAPORAN ABSENSI KARYAWAN
            </div>
        </div>

        {{-- FILTER INFO --}}
        <div class="filter-info">
            <strong>Periode Laporan:</strong><br>
            @if(isset($start) && isset($end))
                {{ \Carbon\Carbon::parse($start)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($end)->format('d/m/Y') }}
            @else
                Semua Data
            @endif
            <br>
            <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i:s') }}
        </div>

        {{-- TABEL ABSENSI --}}
        <table class="print-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">Nama Karyawan</th>
                    <th width="12%">Tanggal</th>
                    <th width="12%">Jam Masuk</th>
                    <th width="12%">Jam Keluar</th>
                    <th width="10%">Status</th>
                    <th width="12%">Terlambat</th>
                    <th width="12%">Lembur</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $row->user->name ?? '-' }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        {{ $row->jam_masuk 
                            ? \Carbon\Carbon::parse($row->jam_masuk)->format('H:i:s') 
                            : '-' 
                        }}
                    </td>
                    <td class="text-center">
                        {{ $row->jam_keluar 
                            ? \Carbon\Carbon::parse($row->jam_keluar)->format('H:i:s') 
                            : '-' 
                        }}
                    </td>
                    <td class="text-center">{{ $row->status ?? '-' }}</td>
                    <td class="text-center">
                        @if(($row->terlambat ?? 0) > 0)
                            {{ $row->terlambat }} menit
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">
                        @if(($row->lembur ?? 0) > 0)
                            {{ $row->lembur }} jam
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 50px;">
                        Tidak ada data absensi pada periode yang dipilih
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- SIGNATURE --}}
        <div class="signature">
            <div class="signature-item">
                <div>Mengetahui,</div>
                <div style="margin-top: 50px;">(_________________)</div>
                <div>HRD Manager</div>
            </div>
            <div class="signature-item">
                <div>Dicetak oleh,</div>
                <div style="margin-top: 50px;">({{ Auth::user()->name ?? '_____________' }})</div>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="print-footer">
            Dokumen ini dicetak secara elektronik<br>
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