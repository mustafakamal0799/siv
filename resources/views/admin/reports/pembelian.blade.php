@extends('template.layout')

@section('title', 'Laporan Pembelian')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER dengan Toggle Mode --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-receipt me-2 text-primary"></i>
                Laporan Pembelian
            </h4>
            <small class="text-muted">
                <i class="bi bi-calendar3 me-1"></i> 
                {{ now()->format('d F Y') }}
            </small>
        </div>
        <div class="d-flex gap-2">
            {{-- TOGGLE MODE --}}
            <div class="btn-group shadow-sm" role="group">
                <a href="{{ route('report.pembelian', array_merge(request()->all(), ['mode' => 'invoice'])) }}" 
                   class="btn {{ $mode == 'invoice' ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="bi bi-receipt me-1"></i> Per Invoice
                </a>
                <a href="{{ route('report.pembelian', array_merge(request()->all(), ['mode' => 'item'])) }}" 
                   class="btn {{ $mode == 'item' ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="bi bi-box-seam me-1"></i> Per Item
                </a>
            </div>
            {{-- Ganti tombol print di header --}}
            <a href="{{ route('report.pembelian.print', array_merge(request()->all(), ['mode' => $mode])) }}" 
            target="_blank" 
            class="btn btn-success shadow-sm">
                <i class="bi bi-printer me-2"></i> Cetak / PDF
            </a>
        </div>
    </div>

    {{-- RINGKASAN CARD (sama seperti sebelumnya) --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-primary bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">
                                Total {{ $mode == 'invoice' ? 'Transaksi' : 'Item' }}
                            </small>
                            <h3 class="mb-0 fw-bold text-primary">
                                {{ $mode == 'invoice' ? ($invoices->count() ?? 0) : ($items->count() ?? 0) }}
                            </h3>
                            <small class="text-muted">{{ $mode == 'invoice' ? 'Invoice' : 'Produk' }}</small>
                        </div>
                        <i class="bi {{ $mode == 'invoice' ? 'bi-receipt' : 'bi-box-seam' }} fs-1 text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-success bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Total Qty</small>
                            <h3 class="mb-0 fw-bold text-success">
                                {{ $mode == 'invoice' 
                                    ? ($invoices->sum(function($inv) { return $inv->items->sum('quantity'); }) ?? 0)
                                    : ($items->sum('quantity') ?? 0) }}
                            </h3>
                            <small class="text-muted">Produk terjual</small>
                        </div>
                        <i class="bi bi-cart-check fs-1 text-success opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-info bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Rata-rata</small>
                            <h5 class="mb-0 fw-bold text-info">
                                Rp {{ number_format($mode == 'invoice' 
                                    ? ($invoices->avg('total_amount') ?? 0)
                                    : ($items->avg('subtotal') ?? 0)) }}
                            </h5>
                            <small class="text-muted">Per {{ $mode == 'invoice' ? 'transaksi' : 'item' }}</small>
                        </div>
                        <i class="bi bi-graph-up fs-1 text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-warning bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Grand Total</small>
                            <h4 class="mb-0 fw-bold text-dark">
                                Rp {{ number_format($total) }}
                            </h4>
                            <small class="text-muted">Keseluruhan</small>
                        </div>
                        <i class="bi bi-cash-stack fs-1 text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER (sama seperti sebelumnya) --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex align-items-center">
                <i class="bi bi-funnel-fill text-primary me-2"></i>
                <h6 class="mb-0 fw-semibold">Filter Laporan</h6>
            </div>
        </div>
        <div class="card-body pt-0">
            <form method="GET" action="{{ route('report.pembelian') }}" class="row g-3 align-items-end">
                <input type="hidden" name="mode" value="{{ $mode }}">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-calendar-plus me-1"></i> Dari Tanggal
                    </label>
                    <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-calendar-minus me-1"></i> Sampai Tanggal
                    </label>
                    <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>
                        <a href="{{ route('report.pembelian', ['mode' => $mode]) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-repeat me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL (Bedakan berdasarkan mode) --}}
    @if($mode == 'invoice')
        {{-- MODE INVOICE --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3"><i class="bi bi-calendar3"></i> Tanggal</th>
                                <th><i class="bi bi-upc-scan"></i> No. Invoice</th>
                                <th class="text-center"><i class="bi bi-box-seam"></i> Total Item</th>
                                <th class="text-end"><i class="bi bi-calculator"></i> Total Harga</th>
                                <th class="text-center pe-3"><i class="bi bi-eye"></i> Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($invoices as $invoice)
                            <tr>
                                <td class="ps-3 text-nowrap">
                                    {{ $invoice->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td>
                                    <span class="badge bg-secondary bg-opacity-10 text-dark px-3 py-2">
                                        <i class="bi bi-receipt me-1"></i>
                                        {{ $invoice->invoice_number }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold">
                                        {{ $invoice->items->sum('quantity') }}
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        ({{ $invoice->items->count() }} produk)
                                    </small>
                                </td>
                                <td class="text-end text-nowrap">
                                    <span class="fw-bold text-success">
                                        Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="text-center pe-3">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-info" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#detail-{{ $invoice->id }}">
                                        <i class="bi bi-chevron-down"></i> Lihat Item
                                    </button>
                                </td>
                            </tr>
                             <tr class="collapse" id="detail-{{ $invoice->id }}">
                                <td colspan="5" class="bg-light p-0">
                                    <div class="p-3">
                                        <small class="text-muted mb-2 d-block">Detail Item:</small>
                                        <table class="table table-sm table-borderless mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Produk</th>
                                                    <th class="text-center">Qty</th>
                                                    <th class="text-end">Harga</th>
                                                    <th class="text-end">Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($invoice->items as $item)
                                                <tr>
                                                    <td>{{ $item->product->nama_barang }}</td>
                                                    <td class="text-center">{{ $item->quantity }}</td>
                                                    <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                                    <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                             </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <h5 class="mt-2">Tidak Ada Data</h5>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex justify-content-end mt-3">
                    <div class="text-end">
                        <small class="text-muted">Total Pembelian</small>
                        <h4 class="mb-0 fw-bold text-success">Rp {{ number_format($total, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- MODE ITEM (sama seperti sebelumnya) --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Tanggal</th>
                                <th>Invoice</th>
                                <th>Produk</th>
                                <th>Tipe</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end pe-3">Subtotal</th>
                             </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                            <tr>
                                <td class="ps-3">{{ $item->purchase->created_at->format('d/m/Y') }}</td>
                                <td>{{ $item->purchase->invoice_number }}</td>
                                <td>{{ $item->product->nama_barang }}</td>
                                <td>{{ ucfirst($item->product->type) }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="text-end pe-3">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">Tidak ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex justify-content-end mt-3">
                    <div class="text-end">
                        <small class="text-muted">Total Pembelian</small>
                        <h4 class="mb-0 fw-bold text-success">Rp {{ number_format($total, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style media="print">
    @media print {
        .btn, .btn-group, button, .d-print-none { display: none !important; }
        .collapse { display: table-row !important; }
        .bg-light { background-color: #f8f9fa !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>
@endsection