@extends('template.layout')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER dengan Toggle Mode & Print --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-cart-check me-2 text-success"></i>
                Laporan Penjualan
            </h4>
            <small class="text-muted">
                <i class="bi bi-calendar3 me-1"></i> 
                {{ now()->format('d F Y') }}
            </small>
        </div>
        <div class="d-flex gap-2">
            {{-- TOGGLE MODE --}}
            <div class="btn-group shadow-sm" role="group">
                <a href="{{ route('report.penjualan', array_merge(request()->all(), ['mode' => 'invoice'])) }}" 
                   class="btn {{ $mode == 'invoice' ? 'btn-success' : 'btn-outline-success' }}">
                    <i class="bi bi-receipt me-1"></i> Per Invoice
                </a>
                <a href="{{ route('report.penjualan', array_merge(request()->all(), ['mode' => 'item'])) }}" 
                   class="btn {{ $mode == 'item' ? 'btn-success' : 'btn-outline-success' }}">
                    <i class="bi bi-box-seam me-1"></i> Per Item
                </a>
            </div>
            <a href="{{ route('report.penjualan.print', array_merge(request()->all(), ['mode' => $mode])) }}" 
            target="_blank" 
            class="btn btn-success shadow-sm">
                <i class="bi bi-printer me-2"></i> Cetak
            </a>
        </div>
    </div>

    {{-- RINGKASAN CARD --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-primary bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Total Transaksi</small>
                            <h3 class="mb-0 fw-bold text-primary">
                                {{ $mode == 'invoice' ? ($invoices->count() ?? 0) : ($items->groupBy('sale.invoice_number')->count() ?? 0) }}
                            </h3>
                            <small class="text-muted">Invoice</small>
                        </div>
                        <i class="bi bi-receipt fs-1 text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-success bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Total Item</small>
                            <h3 class="mb-0 fw-bold text-success">
                                {{ $mode == 'invoice' 
                                    ? ($invoices->sum(function($inv) { return $inv->items->sum('qty'); }) ?? 0)
                                    : ($items->sum('qty') ?? 0) }}
                            </h3>
                            <small class="text-muted">Produk terjual</small>
                        </div>
                        <i class="bi bi-cart-check fs-1 text-success opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-info bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Rata-rata per Item</small>
                            <h5 class="mb-0 fw-bold text-info">
                                Rp {{ number_format(($mode == 'invoice' 
                                    ? ($invoices->avg('total_amount') ?? 0)
                                    : ($items->avg('subtotal') ?? 0))) }}
                            </h5>
                            <small class="text-muted">Per transaksi</small>
                        </div>
                        <i class="bi bi-graph-up fs-1 text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-warning bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Total Penjualan</small>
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

    {{-- FILTER SECTION --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex align-items-center">
                <i class="bi bi-funnel-fill text-success me-2"></i>
                <h6 class="mb-0 fw-semibold">Filter Laporan</h6>
            </div>
        </div>
        <div class="card-body pt-0">
            <form method="GET" action="{{ route('report.penjualan') }}" class="row g-3 align-items-end">
                <input type="hidden" name="mode" value="{{ $mode }}">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-tag me-1"></i> Tipe Produk
                    </label>
                    <select name="type" class="form-select">
                        <option value="">Semua Tipe</option>
                        <option value="barang" {{ request('type') == 'barang' ? 'selected' : '' }}>Barang</option>
                        <option value="jasa" {{ request('type') == 'jasa' ? 'selected' : '' }}>Jasa</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-calendar-plus me-1"></i> Dari Tanggal
                    </label>
                    <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}" max="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-calendar-minus me-1"></i> Sampai Tanggal
                    </label>
                    <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}" max="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>
                        <a href="{{ route('report.penjualan', ['mode' => $mode]) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-repeat me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
            @if(request('start_date') || request('end_date') || request('type'))
                <div class="mt-3">
                    <span class="badge bg-info bg-opacity-10 text-info">
                        <i class="bi bi-info-circle me-1"></i>
                        Filter aktif: 
                        @if(request('type')) Tipe: {{ request('type') }}, @endif
                        @if(request('start_date')) Dari: {{ \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') }}, @endif
                        @if(request('end_date')) Sampai: {{ \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') }} @endif
                    </span>
                </div>
            @endif
        </div>
    </div>

    {{-- TABEL SECTION --}}
    @if($mode == 'invoice')
        {{-- MODE INVOICE --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="text-nowrap">
                                <th class="ps-3">
                                    <i class="bi bi-calendar3 me-1"></i> Tanggal
                                </th>
                                <th>
                                    <i class="bi bi-upc-scan me-1"></i> Invoice
                                </th>
                                <th class="text-center">
                                    <i class="bi bi-box-seam me-1"></i> Total Item
                                </th>
                                <th>
                                    <i class="bi bi-list-ul me-1"></i> Detail Produk
                                </th>
                                <th class="text-end pe-3">
                                    <i class="bi bi-calculator me-1"></i> Total Harga
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($invoices as $invoice)
                            <tr>
                                <td class="ps-3 text-nowrap">
                                    <span class="fw-semibold">
                                        {{ $invoice->created_at->format('d/m/Y') }}
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        {{ $invoice->created_at->format('H:i') }}
                                    </small>
                                </td>
                                <td class="text-nowrap">
                                    <span class="badge bg-secondary bg-opacity-10 text-dark px-3 py-2">
                                        <i class="bi bi-receipt me-1"></i>
                                        {{ $invoice->invoice_number }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold">
                                        {{ $invoice->items->sum('qty') }}
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        ({{ $invoice->items->count() }} produk)
                                    </small>
                                </td>
                                <td>
                                    <table class="table table-sm table-borderless mb-0" style="width: 100%;">
                                        @foreach($invoice->items as $item)
                                        <tr>
                                            <td style="width: 60%;">
                                                <i class="bi bi-box text-muted me-1"></i>
                                                {{ $item->product->nama_barang }}
                                                <br>
                                                <small class="text-muted">
                                                    <i class="bi bi-tag"></i> {{ ucfirst($item->product->type) }}
                                                </small>
                                            </td>
                                            <td class="text-end" style="width: 20%;">
                                                {{ $item->qty }} x
                                            </td>
                                            <td class="text-end" style="width: 20%;">
                                                Rp {{ number_format($item->price, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </table>
                                </td>
                                <td class="text-end pe-3">
                                    <span class="fw-bold text-success fs-5">
                                        Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <h5 class="mt-2 text-muted">Tidak Ada Data</h5>
                                    <small class="text-muted">Belum ada transaksi penjualan</small>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            {{-- FOOTER TOTAL --}}
            @if($invoices->count() > 0)
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <small class="text-muted">
                            <i class="bi bi-database me-1"></i>
                            Menampilkan <span class="fw-semibold">{{ $invoices->count() }}</span> transaksi
                        </small>
                    </div>
                    <div class="text-end">
                        <div class="d-flex gap-4 align-items-center flex-wrap">
                            <div>
                                <small class="text-muted text-uppercase">Grand Total</small>
                                <h3 class="mb-0 fw-bold text-success">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    @else
        {{-- MODE ITEM --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="text-nowrap">
                                <th class="ps-3">
                                    <i class="bi bi-calendar3 me-1"></i> Tanggal
                                </th>
                                <th>
                                    <i class="bi bi-upc-scan me-1"></i> Invoice
                                </th>
                                <th>
                                    <i class="bi bi-box me-1"></i> Produk
                                </th>
                                <th>
                                    <i class="bi bi-tag me-1"></i> Tipe
                                </th>
                                <th class="text-center">
                                    <i class="bi bi-hash me-1"></i> Qty
                                </th>
                                <th class="text-end">
                                    <i class="bi bi-coin me-1"></i> Harga
                                </th>
                                <th class="text-end pe-3">
                                    <i class="bi bi-calculator me-1"></i> Subtotal
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                            <tr>
                                <td class="ps-3 text-nowrap">
                                    {{ $item->sale->created_at->format('d/m/Y') }}
                                    <br>
                                    <small class="text-muted">{{ $item->sale->created_at->format('H:i') }}</small>
                                </td>
                                <td class="text-nowrap">
                                    <span class="badge bg-secondary bg-opacity-10 text-dark px-3 py-2">
                                        <i class="bi bi-receipt me-1"></i>
                                        {{ $item->sale->invoice_number }}
                                    </span>
                                </td>
                                <td class="fw-semibold">{{ $item->product->nama_barang }}</td>
                                <td>
                                    @php
                                        $typeClass = $item->product->type == 'barang' ? 'primary' : 'warning';
                                        $typeIcon = $item->product->type == 'barang' ? 'bi-box' : 'bi-tools';
                                    @endphp
                                    <span class="badge bg-{{ $typeClass }} bg-opacity-10 text-{{ $typeClass }} px-3 py-2">
                                        <i class="{{ $typeIcon }} me-1"></i>
                                        {{ ucfirst($item->product->type) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold">
                                        {{ number_format($item->qty) }}
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </td>
                                <td class="text-end text-nowrap pe-3">
                                    <span class="fw-bold text-success">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <h5 class="mt-2 text-muted">Tidak Ada Data</h5>
                                    <small class="text-muted">Belum ada transaksi penjualan</small>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            {{-- FOOTER TOTAL --}}
            @if($items->count() > 0)
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <small class="text-muted">
                            <i class="bi bi-database me-1"></i>
                            Menampilkan <span class="fw-semibold">{{ $items->count() }}</span> item 
                            dari <span class="fw-semibold">{{ $items->groupBy('sale.invoice_number')->count() }}</span> transaksi
                        </small>
                    </div>
                    <div class="text-end">
                        <div class="d-flex gap-4 align-items-center flex-wrap">
                            <div>
                                <small class="text-muted text-uppercase">Grand Total</small>
                                <h3 class="mb-0 fw-bold text-success">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    @endif
</div>

{{-- SCRIPT untuk debugging --}}
<script>
    let saleData = @json($mode == 'invoice' ? $invoices ?? [] : $items ?? []);
    console.log('Mode:', '{{ $mode }}');
    console.log('Total data:', saleData.length);
    console.log('Grand total:', {{ $total }});
</script>
@endsection