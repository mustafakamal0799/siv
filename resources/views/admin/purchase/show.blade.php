@extends('template.layout')

@section('title', 'Detail Pembelian')

@section('content')

<div class="card p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-0">Detail Pembelian</h4>
            <small class="text-muted">Rincian barang dan transaksi</small>
        </div>
        <a href="{{route('purchases.index')}}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="card p-4 mb-3">
    <div class="row">
        <div class="col-md-6">
            <div class="d-flex mb-2">
                <div style="width:140px;" class="fw-semibold text-muted">Invoice</div>
                <div>: <span class="fw-bold">{{$purchases->invoice_number}}</span></div>
            </div>
            <div class="d-flex">
                <div style="width:140px;" class="fw-semibold text-muted">Tanggal</div>
                <div>: {{$purchases->created_at->format('d M Y')}}</div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="text-center">Qty</th>
                        <th>Satuan</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($purchases->items as $item)
                        <tr>
                            <td class="fw-semibold">
                                {{$item->product->nama_barang}}
                            </td>
                            <td class="text-center">
                                {{$item->quantity}}
                            </td>
                            <td>
                                {{$item->productUnit->unit->name ?? '-'}}
                            </td>
                            <td class="text-end">
                                Rp {{number_format($item->price, 0, ',', '.')}}
                            </td>
                            <td class="text-end fw-semibold">
                                Rp {{number_format($item->subtotal, 0, ',', '.')}}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-inbox d-block mb-1"></i>
                                Tidak ada data
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
    
<div class="card">
    {{-- FOOTER TOTAL --}}
    <div class="card-body border-top">
        <div class="d-flex justify-content-end">
            <div class="text-end">
                <small class="text-muted">Total Pembelian</small>
                <h3 class="fw-bold text-success mb-0">
                    Rp {{number_format($total, 0, ',', '.')}}
                </h3>
            </div>
        </div>
    </div>
</div>
@endsection