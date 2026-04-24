@extends('template.layout')

@section('title', 'Produk')

@section('content')
<div class="card p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4>Barang & Jasa</h4>
            <p>Kelola halaman barang & jasa</p>
        </div>
        <div>
            <a href="/product-create" class="btn btn-outline-primary">
                <i class="bi bi-plus-circle pe-2"></i>
                Tambah
            </a>
        </div>
    </div>
</div>
<div class="card p-4 mb-3 shadow-sm">
    <form method="GET" class="row g-2">
    
        <!-- SEARCH -->
        <div class="col-md-4">
            <input type="text" name="search" class="form-control"
                placeholder="Cari nama / kode..."
                value="{{ request('search') }}">
        </div>
    
        <!-- TYPE -->
        <div class="col-md-3">
            <select name="type" class="form-select">
                <option value="">-- Semua Type --</option>
                <option value="barang" {{ request('type') == 'barang' ? 'selected' : '' }}>Barang</option>
                <option value="jasa" {{ request('type') == 'jasa' ? 'selected' : '' }}>Jasa</option>
            </select>
        </div>
    
        <!-- STATUS -->
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">-- Semua Status --</option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Aktif</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Non Aktif</option>
            </select>
        </div>
    
        <!-- BUTTON -->
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary w-100">
                <i class="bi bi-search"></i>
            </button>
            <a href="{{ route('product.index') }}" class="btn btn-secondary w-100">
                Reset
            </a>
        </div>
    
    </form>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <div class="table">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col" class="text-center">No</th>
                        <th scope="col" class="text-center">Nama Barang</th>
                        <th scope="col" class="text-center">Kode Barang</th>
                        <th scope="col" class="text-center">Tipe Barang</th>
                        <th scope="col" class="text-center">Stok Barang</th>
                        <th scope="col" class="text-center">Satuan</th>
                        <th scope="col" class="text-center">Status</th>
                        <th scope="col" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                @if($products->count()>0)
                    @foreach ($products as $data)
                    <tr>
                        <td class="col text-center">{{$loop->iteration}}</td>
                        <td class="col">{{$data->nama_barang}}</td>
                        <td class="col text-center">{{$data->kode_barang}}</td>
                        <td class="col text-center">{{strtoupper($data->type)}}</td>
                        <td class="col text-center">{{$data->stok_barang}}</td>
                        <td class="col text-center">{{$data->unit->name ?? "-"}}</td>
                        <td class="col text-center">
                            @if ($data->suspended === 0)
                                Aktif
                            @else
                                Non aktif
                            @endif
                        </td>
                        <td class="col-3 text-center">
                            <div class="btn-group" role="group" aria-label="basic example">
                                <a href="/product-edit/{{$data->id}}" class="btn btn-sm">
                                    <i class="bi bi-pencil-square" style="color: orange;"></i> 
                                </a>
                                <a href="{{route('product.show', $data->id)}}" class="btn btn-sm">
                                    <i class="bi bi-info-circle" style="color: rgb(0, 174, 255);"></i> 
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td class="text-center" colspan="10">Data Masih Kosong</td>
                    </tr>
                @endif
                </tbody>
            </table>
            <div class="mt-3">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

@endsection