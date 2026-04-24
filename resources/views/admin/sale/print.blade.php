<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $sale->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', 'Segoe UI', monospace;
            background: white;
            padding: 15mm;
            font-size: 12px;
            line-height: 1.4;
        }
        
        .invoice-container {
            max-width: 80mm;
            margin: 0 auto;
            background: white;
        }
        
        /* HEADER TAKA */
        .print-header-taka {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #000;
        }
        
        .logo-area img {
            width: 50px;
            margin-bottom: 5px;
        }
        
        .company-name h3 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        
        .company-name h5 {
            font-size: 10px;
            font-weight: normal;
            margin-bottom: 5px;
        }
        
        .company-address, .company-contact {
            font-size: 9px;
            margin-bottom: 2px;
        }
        
        /* INVOICE INFO */
        .invoice-info {
            margin: 10px 0;
            padding: 5px 0;
            border-bottom: 1px dotted #000;
        }
        
        .invoice-info table {
            width: 100%;
            font-size: 10px;
        }
        
        .invoice-info td {
            padding: 2px 0;
        }
        
        .invoice-info td:first-child {
            width: 40px;
        }
        
        /* TABEL ITEM */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 10px;
        }
        
        .items-table th {
            text-align: center;
            border-bottom: 1px solid #000;
            padding: 5px 0;
        }
        
        .items-table td {
            padding: 4px 0;
            border-bottom: 1px dotted #ccc;
        }
        
        .items-table .text-end {
            text-align: right;
        }
        
        .items-table .text-center {
            text-align: center;
        }
        
        /* RINGKASAN */
        .summary {
            margin: 10px 0;
            padding-top: 5px;
            border-top: 1px dashed #000;
        }
        
        .summary table {
            width: 100%;
            font-size: 10px;
        }
        
        .summary td {
            padding: 3px 0;
        }
        
        .summary td:first-child {
            width: 80px;
        }
        
        .total-row {
            font-weight: bold;
            font-size: 12px;
            border-top: 1px solid #000;
        }
        
        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px dashed #000;
            font-size: 9px;
        }
        
        .thankyou {
            text-align: center;
            margin: 15px 0;
            font-size: 11px;
            font-weight: bold;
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
    <div class="invoice-container">
        {{-- HEADER TAKA --}}
        <div class="print-header-taka">
            <div class="logo-area">
                <img src="{{ public_path('image/logo-TAKA.png') }}" style="width: 50px;">
            </div>
            <div class="company-name">
                <h3>TAKA</h3>
                <h5>PRINT FOTOCOPY</h5>
            </div>
            <div class="company-address">
                Jl. Adhiyaksa, Sungai Miai
            </div>
            <div class="company-address">
                Banjarmasin Utara, Kalimantan Selatan
            </div>
            <div class="company-contact">
                Telp: 081520417596
            </div>
        </div>

        {{-- INVOICE INFO --}}
        <div class="invoice-info">
            <table>
                <tr>
                    <td>No. Invoice</td>
                    <td>: {{ $sale->invoice_number }}</td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>: {{ $sale->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td>Kasir</td>
                    <td>: {{ $sale->user->name ?? 'Admin' }}</td>
                </tr>
            </table>
        </div>

        {{-- ITEMS --}}
        <table class="items-table">
            <thead>
                <tr>
                    <th class="text-center">Qty</th>
                    <th>Item</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->items as $item)
                <tr>
                    <td class="text-center">{{ number_format($item->qty, 0, ',', '.') }}</td>
                    <td>{{ $item->product->nama_barang }}</td>
                    <td class="text-end">{{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- SUMMARY --}}
        <div class="summary">
            <table>
                <tr>
                    <td>Subtotal</td>
                    <td class="text-end">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Dibayar</td>
                    <td class="text-end">Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Kembalian</td>
                    <td class="text-end">Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td><strong>TOTAL</strong></td>
                    <td class="text-end"><strong>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</strong></td>
                </tr>
            </table>
        </div>

        {{-- PAYMENT METHOD --}}
        <div style="margin: 10px 0; font-size: 10px;">
            @if($sale->payment_method == 'cash')
                Pembayaran: <strong>Tunai (Cash)</strong>
            @elseif($sale->payment_method == 'transfer')
                Pembayaran: <strong>Transfer Bank</strong>
            @else
                Pembayaran: {{ $sale->payment_method ?? '-' }}
            @endif
        </div>

        {{-- THANK YOU --}}
        <div class="thankyou">
            Terima Kasih<br>
            Selamat Belanja Kembali
        </div>

        {{-- FOOTER --}}
        <div class="footer">
            <small>
                Struk ini adalah bukti pembayaran yang sah<br>
                Barang yang sudah dibeli tidak dapat ditukar/ dikembalikan
            </small>
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>