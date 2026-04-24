<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendapatan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Times New Roman', Arial, sans-serif;
            background: white;
            padding: 15mm;
            font-size: 12px;
            line-height: 1.4;
        }
        
        /* HEADER TAKA */
        .print-header-taka {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .logo-area {
            margin-bottom: 5px;
        }
        
        .logo-area img {
            width: 70px;
        }
        
        .company-name h3 {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        
        .company-name h5 {
            font-size: 12px;
            font-weight: normal;
            margin-bottom: 5px;
        }
        
        .company-address, .company-contact {
            font-size: 10px;
            margin-bottom: 2px;
        }
        
        .double-line {
            border: none;
            border-top: 2px solid #000;
            margin: 2px 0;
        }
        
        .single-line {
            border: none;
            border-top: 1px solid #000;
            margin: 2px 0 10px 0;
        }
        
        .report-title {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin-top: 10px;
            text-decoration: underline;
        }
        
        /* INFO FILTER */
        .filter-info {
            margin: 15px 0;
            font-size: 11px;
            border: 1px solid #ccc;
            padding: 8px;
        }
        
        .filter-info table {
            width: 100%;
        }
        
        .filter-info td {
            padding: 2px 5px;
        }
        
        .filter-info td:first-child {
            width: 100px;
        }
        
        /* RINGKASAN */
        .summary {
            margin: 15px 0;
            border: 1px solid #ccc;
        }
        
        .summary table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .summary td {
            padding: 6px 10px;
            border-bottom: 1px dotted #ccc;
        }
        
        .summary tr:last-child td {
            border-bottom: none;
        }
        
        .summary .label {
            width: 150px;
            font-weight: bold;
        }
        
        /* TABEL */
        .table-wrapper {
            margin: 15px 0;
        }
        
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        
        .data-table th {
            background: #f0f0f0;
            border: 1px solid #000;
            padding: 6px 5px;
            font-weight: bold;
            text-align: center;
        }
        
        .data-table td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
        }
        
        .text-end {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        /* FOOTER & TTD */
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
        }
        
        .signature {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
        }
        
        .signature-box {
            width: 250px;
            text-align: center;
            font-size: 11px;
        }
        
        .signature-line {
            margin-top: 40px;
            padding-top: 3px;
            border-top: 1px solid #000;
        }
        
        @media print {
            body {
                padding: 10mm;
            }
        }
    </style>
</head>
<body>
    <div class="print-container">
        {{-- HEADER TAKA --}}
        <div class="print-header-taka">
            <div class="logo-area">
                <img src="{{ $isPdf 
                    ? public_path('image/logo-TAKA.png') 
                    : asset('image/logo-TAKA.png') 
                }}" style="width: 80px;">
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
                LAPORAN PENDAPATAN
            </div>
        </div>

        {{-- INFO FILTER --}}
        <div class="filter-info">
            <table>
                <tr>
                    <td>Periode</td>
                    <td>: {{ request('start_date') ? date('d/m/Y', strtotime(request('start_date'))) : 'Semua' }} s/d {{ request('end_date') ? date('d/m/Y', strtotime(request('end_date'))) : 'Semua' }}</td>
                </tr>
                <tr>
                    <td>User</td>
                    <td>: {{ request('user_id') ? ($selectedUser->name ?? 'User Terpilih') : 'Semua User' }}</td>
                </tr>
                <tr>
                    <td>Tanggal Cetak</td>
                    <td>: {{ now()->format('d/m/Y H:i:s') }}</td>
                </tr>
            </table>
        </div>

        {{-- RINGKASAN --}}
        <div class="summary">
            <table>
                <tr>
                    <td class="label">Total Pendapatan</td>
                    <td>: Rp {{ number_format($cashIncome->sum('amount'), 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label">Total Transaksi</td>
                    <td>: {{ $cashIncome->count() }} transaksi</td>
                </tr>
                <tr>
                    <td class="label">Rata-rata per Transaksi</td>
                    <td>: Rp {{ number_format($cashIncome->avg('amount') ?? 0, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label">Jenis Kategori</td>
                    <td>: {{ $cashIncome->groupBy('category')->count() }} kategori</td>
                </tr>
            </table>
        </div>

        {{-- TABEL DATA --}}
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="10%">No</th>
                        <th width="12%">Tanggal</th>
                        <th width="12%">Kategori</th>
                        <th width="36%">Deskripsi</th>
                        <th width="15%" class="text-end">Jumlah</th>
                        <th width="15%">User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cashIncome as $index => $income)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($income->date)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ ucfirst($income->category ?? 'Pendapatan') }}</td>
                        <td>
                            {{ $income->description ?? '-' }}
                            @if($income->reference_number)
                                <br><small>(Ref: {{ $income->reference_number }})</small>
                            @endif
                        </td>
                        <td class="text-end">Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $income->user->name ?? 'Admin' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 20px;">
                            TIDAK ADA DATA PENDAPATAN
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr style="background: #f5f5f5; font-weight: bold;">
                        <td colspan="4" class="text-end">TOTAL :</td>
                        <td class="text-end">Rp {{ number_format($cashIncome->sum('amount'), 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- TTD --}}
        <div class="signature">
            <div class="signature-box">
                <div>Banjarmasin, {{ now()->format('d F Y') }}</div>
                <div>Mengetahui,</div>
                <div class="signature-line"></div>
                <div>Pimpinan</div>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="footer">
            <hr>
            <small>Laporan digenerate secara otomatis oleh sistem | TAKA PRINT FOTOCOPY</small>
        </div>
    </div>
</body>
</html>