@extends('template.layout')

@section('title', 'Pembelian')

@section('content')
<div class="card p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4>Pembelian</h4>
            <p>Kelola table pembelian barang</p>
        </div>
        <div>
            <a href="{{route('purchases.create')}}" class="btn btn-primary">Tambah</a>
        </div>
    </div>
</div>
<div class="card p-0 overflow-hidden shadow rounded">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Number</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchases as $p)
                    <tr>
                        <td>{{$p->invoice_number}}</td>
                        <td>{{$p->created_at->format('d-m-Y')}}</td>
                        <td>Rp {{number_format($p->total_amount, 0, ',', '.')}}</td>
                        <td class="text-center">
                            <a href="{{route('purchases.show', $p->id)}}" class="btn btn-sm">
                                <i class="bi bi-info-circle" style="color: rgb(0, 174, 255);"></i> 
                            </a>
                            <a href="{{ route('purchase-return.create', $p->id) }}" class="btn btn-warning">
                                Retur
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection