@extends('template.layout')

@section('title', 'Data Retur Pembelian')

@section('content')
<div class="container-fluid px-4">

    <h4 class="mb-4">
        <i class="bi bi-arrow-return-left me-2 text-danger"></i>
        Data Retur Pembelian
    </h4>

    {{-- FILTER --}}
    <form method="GET" class="row mb-3">
        <div class="col-md-3">
            <input type="date" name="start_date" class="form-control">
        </div>
        <div class="col-md-3">
            <input type="date" name="end_date" class="form-control">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Filter</button>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Invoice</th>
                            <th>Supplier</th>
                            <th>Total</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($returns as $i => $retur)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($retur->date)->format('d M Y') }}</td>
                            <td>{{ $retur->purchase->invoice_number ?? '-' }}</td>
                            <td>{{ $retur->purchase->supplier->nama_perusahaan ?? '-' }}</td>
                            <td>Rp {{ number_format($retur->total) }}</td>

                            <td>
                                <a href="" class="btn btn-info btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection