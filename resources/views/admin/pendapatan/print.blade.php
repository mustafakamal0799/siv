<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pendapatan - TAKA Print</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Courier New', monospace; 
            background: white; 
            padding: 20px; 
            font-size: 12px;
        }
        .struk {
            max-width: 350px;
            margin: 0 auto;
            background: white;
            padding: 15px;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #000;
        }
        .header h3 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 10px;
            margin: 2px 0;
        }
        .info-row {
            margin-bottom: 10px;
            padding: 5px 0;
        }
        .info-label {
            font-weight: bold;
            width: 80px;
            display: inline-block;
        }
        .info-value {
            display: inline-block;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        .total-row {
            margin-top: 10px;
            padding: 10px 0;
            text-align: right;
            border-top: 1px solid #000;
            font-weight: bold;
            font-size: 14px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px dashed #000;
            font-size: 9px;
        }
        .signature {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .signature-item {
            text-align: center;
            width: 120px;
        }
        .signature-line {
            margin-top: 30px;
            border-top: 1px solid #000;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        .text-success { color: #28a745; }
        @media print {
            body { padding: 0; margin: 0; }
        }
    </style>
</head>
<body>
    <div class="struk">
        <div class="header">
            <h3>TAKA PRINT FOTOCOPY</h3>
            <p>Jl. Adhiyaksa, Sungai Miai</p>
            <p>Banjarmasin Utara, Kalimantan Selatan</p>
            <p>Telp: 081520417596</p>
        </div>

        <div class="info-row">
            <div class="info-label">Tanggal</div>
            <div class="info-value">: {{ $income->created_at->translatedFormat('d/m/Y H:i') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Kategori</div>
            <div class="info-value">: 
                @php
                    $categoryName = [
                        'modal' => 'Modal',
                        'bonus' => 'Bonus',
                        'komisi' => 'Komisi',
                        'pendapatan_lainnya' => 'Pendapatan Lainnya'
                    ][$income->category] ?? ucfirst($income->category);
                @endphp
                {{ $categoryName }}
            </div>
        </div>
        <div class="info-row">
            <div class="info-label">Jumlah</div>
            <div class="info-value text-success fw-bold">: Rp {{ number_format($income->amount, 0, ',', '.') }}</div>
        </div>
        
        @if($income->description)
        <div class="divider"></div>
        <div class="info-row">
            <div class="info-label">Deskripsi</div>
            <div class="info-value">: {{ $income->description }}</div>
        </div>
        @endif

        <div class="total-row">
            Total Pendapatan: Rp {{ number_format($income->amount, 0, ',', '.') }}
        </div>

        <div class="signature">
            <div class="signature-item">
                <div class="signature-line"></div>
                <div>Penerima</div>
            </div>
            <div class="signature-item">
                <div class="signature-line"></div>
                <div>Admin</div>
            </div>
        </div>

        <div class="footer">
            <p>Terima kasih atas kerjasamanya</p>
            <p>*** Simpan struk ini sebagai bukti ***</p>
            <p>Dicetak: {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>
    <script>window.onload = function() { window.print(); }</script>
</body>
</html>