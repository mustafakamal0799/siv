@extends('template.layout')

@section('title', 'Detail Penjualan')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-receipt me-2 text-success"></i>
                Detail Penjualan
            </h4>
            <small class="text-muted">
                <i class="bi bi-info-circle me-1"></i> 
                Rincian transaksi penjualan
            </small>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="bi bi-printer me-2"></i> Cetak
            </button>
            <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>

    {{-- INVOICE CARD --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="bi bi-receipt fs-2 text-success"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">{{ $sale->invoice_number }}</h3>
                            <small class="text-muted">
                                <i class="bi bi-calendar3 me-1"></i> 
                                {{ $sale->created_at->format('d F Y H:i:s') }}
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <div class="mb-2">
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 fs-6">
                            <i class="bi bi-check-circle me-1"></i> LUNAS
                        </span>
                    </div>
                    <small class="text-muted">
                        <i class="bi bi-person-circle me-1"></i>
                        Kasir: {{ $sale->user->name ?? 'Admin' }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL ITEM --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white py-3 border-0">
            <i class="bi bi-box-seam me-2 text-success"></i>
            <span class="fw-semibold">Daftar Produk Terjual</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Produk</th>
                            <th class="text-center">Tipe</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end pe-3">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sale->items as $index => $item)
                        <tr>
                            <td class="ps-3 text-center">{{ $index + 1 }}</td>
                            <td>
                                <span class="fw-semibold">{{ $item->product->nama_barang }}</span>
                                @if($item->productUnit)
                                    <br><small class="text-muted">Unit: {{ $item->productUnit->unit->name ?? '-' }}</small>
                                @endif
                                @if($item->productPrice)
                                    <br><small class="text-muted">Paket: {{ $item->productPrice->name ?? '-' }}</small>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                    {{ strtoupper($item->product->type) }}
                                </span>
                            </td>
                            <td class="text-center fw-bold">{{ number_format($item->qty, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="text-end pe-3 fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- RINGKASAN PEMBAYARAN --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white py-3 border-0">
            <i class="bi bi-calculator-fill me-2 text-success"></i>
            <span class="fw-semibold">Ringkasan Pembayaran</span>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="col-md-5">
                    <table class="table table-borderless">
                        <tr>
                            <td width="50%"><strong>Subtotal</strong></td>
                            <td class="text-end">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Metode Pembayaran</strong></td>
                            <td class="text-end">
                                @if($sale->payment_method == 'cash')
                                    <span class="badge bg-success">Tunai (Cash)</span>
                                @elseif($sale->payment_method == 'transfer')
                                    <span class="badge bg-info">Transfer Bank</span>
                                @else
                                    {{ $sale->payment_method ?? '-' }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Dibayar</strong></td>
                            <td class="text-end text-primary fw-bold">Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Kembalian</strong></td>
                            <td class="text-end text-success fw-bold">Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-top">
                            <td><h5 class="mb-0 fw-bold">TOTAL</h5></td>
                            <td class="text-end">
                                <h4 class="mb-0 fw-bold text-success">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</h4>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-end gap-2">
                <button type="button" 
                        class="btn btn-sm btn-outline-secondary"
                        data-bs-toggle="tooltip" 
                        title="Cetak Invoice"
                        onclick="window.open('{{ route('sales.print', $sale->id) }}', '_blank')">
                    <i class="bi bi-printer me-2"></i> Cetak Invoice
                </button>
                <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

{{-- STYLE UNTUK PRINT --}}
<style media="print">
    @media print {
        .btn, .btn-group, .card-header .btn, .card-footer, .d-print-none {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        body {
            padding: 0;
            margin: 0;
        }
    }
</style>

@endsection