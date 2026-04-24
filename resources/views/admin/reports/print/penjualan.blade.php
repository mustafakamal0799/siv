<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - TAKA Print</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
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
            background: #f8f9fa;
            padding: 10px;
            margin-bottom: 20px;
            border-left: 3px solid #28a745;
            font-size: 11px;
        }
        
        /* Tabel */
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
        
        /* Total Section */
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
        
        .signature-line {
            margin-top: 50px;
            border-top: 1px solid #333;
            width: 100%;
            margin-bottom: 10px;
        }
        
        /* Badge untuk print */
        .badge-print {
            display: inline-block;
            padding: 2px 8px;
            background: #f0f0f0;
            border-radius: 3px;
            font-size: 10px;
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
        
        /* Mode invoice khusus */
        .sub-table {
            width: 100%;
            margin-top: 5px;
            font-size: 10px;
        }
        
        .sub-table td {
            padding: 3px 5px;
            border: none;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-end {
            text-align: right;
        }
        
        .text-start {
            text-align: left;
        }
        
        .fw-bold {
            font-weight: bold;
        }
        
        .text-success {
            color: #28a745;
        }
        
        .mb-0 {
            margin-bottom: 0;
        }
        
        .mt-2 {
            margin-top: 10px;
        }
        
        .mb-2 {
            margin-bottom: 10px;
        }
        
        .ms-2 {
            margin-left: 10px;
        }
        
        /* Invoice header row */
        .invoice-header {
            background-color: #e9ecef;
            font-weight: bold;
        }
        
        .invoice-header td {
            background-color: #e9ecef;
            padding: 8px;
        }
        
        .total-row {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .total-row td {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="print-container">
        {{-- HEADER TAKA STYLE --}}
        <div class="print-header-taka">
            <div class="logo-area">
                <img src="{{ asset('image/logo-TAKA.png') }}" style="width: 80px;">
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
                LAPORAN PENJUALAN
                @if($mode == 'invoice')
                    (PER INVOICE)
                @else
                    (PER ITEM)
                @endif
            </div>
        </div>

        {{-- FILTER INFO --}}
        <div class="filter-info">
            <strong><i class="bi bi-funnel"></i> Periode Laporan:</strong><br>
            @if(request('start_date') || request('end_date') || request('type'))
                @if(request('type'))
                    Tipe Produk: <strong>{{ ucfirst(request('type')) }}</strong><br>
                @endif
                @if(request('start_date') || request('end_date'))
                    Tanggal: 
                    {{ request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') : 'Awal' }}
                    s/d
                    {{ request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') : 'Sekarang' }}
                @endif
            @else
                Semua Data
            @endif
            <br>
            <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i:s') }}
        </div>

        {{-- TABEL --}}
        @if($mode == 'invoice')
            {{-- MODE INVOICE --}}
            <table class="print-table">
                <thead>
                    <tr>
                        <th width="15%">Tanggal</th>
                        <th width="20%">No. Invoice</th>
                        <th width="10%">Total Item</th>
                        <th width="35%">Detail Produk</th>
                        <th width="20%">Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                        {{-- INVOICE ROW --}}
                        <tr style="background-color: #f8f9fa;">
                            <td class="text-center">
                                {{ $invoice->created_at->format('d/m/Y') }}
                                <br>
                                <small>{{ $invoice->created_at->format('H:i') }}</small>
                            </td>
                            <td>
                                <strong>{{ $invoice->invoice_number }}</strong>
                            </td>
                            <td class="text-center">
                                <strong>{{ $invoice->items->sum('qty') }}</strong>
                                <br>
                                <small>({{ $invoice->items->count() }} produk)</small>
                            </td>
                            <td>
                                <table class="sub-table" style="width: 100%;">
                                    @foreach($invoice->items as $item)
                                    <tr>
                                        <td style="width: 50%;">
                                            • {{ $item->product->nama_barang }}
                                            <br>
                                            <small style="color: #666;">({{ ucfirst($item->product->type) }})</small>
                                        </td>
                                        <td style="width: 25%;" class="text-end">
                                            {{ $item->qty }} x
                                        </td>
                                        <td style="width: 25%;" class="text-end">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </table>
                            </td>
                            <td class="text-end">
                                <strong style="font-size: 13px; color: #28a745;">
                                    Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}
                                </strong>
                            </td>
                        </tr>
                        <tr style="height: 5px;">
                            <td colspan="5" style="border-bottom: 1px dashed #ddd;"></td>
                        </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 50px;">
                            <i class="bi bi-inbox"></i><br>
                            Tidak ada data penjualan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        @else
            {{-- MODE ITEM --}}
            <table class="print-table">
                <thead>
                    <tr>
                        <th width="12%">Tanggal</th>
                        <th width="15%">Invoice</th>
                        <th width="25%">Produk</th>
                        <th width="10%">Tipe</th>
                        <th width="8%" class="text-center">Qty</th>
                        <th width="15%" class="text-end">Harga</th>
                        <th width="15%" class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                    <tr>
                        <td class="text-center">
                            {{ $item->sale->created_at->format('d/m/Y') }}
                            <br>
                            <small>{{ $item->sale->created_at->format('H:i') }}</small>
                        </td>
                        <td>{{ $item->sale->invoice_number }}</td>
                        <td>{{ $item->product->nama_barang }}</td>
                        <td class="text-center">{{ ucfirst($item->product->type) }}</td>
                        <td class="text-center">{{ $item->qty }}</td>
                        <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <strong style="color: #28a745;">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </strong>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 50px;">
                            <i class="bi bi-inbox"></i><br>
                            Tidak ada data penjualan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        @endif

        {{-- TOTAL SECTION --}}
        <div class="total-section">
            <div class="total-box">
                <div style="font-size: 12px; margin-bottom: 5px;">
                    <strong>GRAND TOTAL PENJUALAN</strong>
                </div>
                <h3>Rp {{ number_format($total, 0, ',', '.') }}</h3>
                <div style="font-size: 10px; color: #666; margin-top: 5px;">
                    @if($mode == 'invoice')
                        Total {{ $invoices->count() }} Transaksi
                    @else
                        Total {{ $items->count() }} Item Terjual
                    @endif
                </div>
            </div>
        </div>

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
        // Auto print
        window.onload = function() {
            window.print();
        }
        
        // After print, optional close
        window.onafterprint = function() {
            // window.close();
        }
    </script>
</body>
</html>