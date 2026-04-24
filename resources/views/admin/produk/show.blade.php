@extends('template.layout')

@section('title', 'Detail')

@section('content')
<!-- Header -->
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4>
                <i class="bi bi-box-seam me-2" style="color: var(--primary);"></i>
                Detail Produk
            </h4>
            <p>Informasi lengkap dan riwayat produk</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('product.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

<!-- Informasi Produk Card -->
    <div class="card mb-3">
        <div class="card-header">
            <h4>
                <i class="bi bi-info-circle"></i>
                Informasi Produk
            </h4>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <!-- Kolom Gambar -->
                <div class="col-md-3">
                    <div class="product-image-wrapper">
                        @if($product->foto_barang && Storage::disk('public')->exists($product->foto_barang))
                            <img src="{{ asset('storage/' . $product->foto_barang) }}" 
                                 alt="{{ $product->nama_barang }}" 
                                 class="product-image">
                        @else
                            <div class="product-image-placeholder">
                                <i class="bi bi-image"></i>
                                <span class="small">Tidak ada gambar</span>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Kolom Informasi -->
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table">
                                <tr>
                                    <td>Kode Barang</td>
                                    <td><strong>{{ $product->kode_barang }}</strong></td>
                                </tr>
                                <tr>
                                    <td>Nama Produk</td>
                                    <td><strong>{{ $product->nama_barang }}</strong></td>
                                </tr>
                                <tr>
                                    <td>Tipe Barang</td>
                                    <td>
                                        @if($product->type == 'barang')
                                            <span class="badge-product badge-barang">
                                                Barang
                                            </span>
                                        @else
                                            <span class="badge-product badge-jasa">
                                                Jasa
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>Satuan Utama</td>
                                    <td>{{ $product->unit->name ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            @if($product->type== 'barang')
                            <table class="table">
                                <tr>
                                    <td>Stok Saat Ini</td>
                                    <td>
                                        @if($product->stok_barang <= $product->minimal_barang)
                                            <span class="badge-product badge-stock-low">
                                                <i class="bi bi-exclamation-triangle"></i> {{ $product->stok_barang }}
                                            </span>
                                        @else
                                            <span class="badge-product badge-stock-high">
                                                <i class="bi bi-check-circle"></i> {{ $product->stok_barang }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>Minimal Stok</td>
                                    <td>{{ $product->minimal_barang ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td>Harga Beli</td>
                                    <td>Rp {{ number_format($product->harga_beli ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            </table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <h4><i class="bi bi-card-checklist"></i> Riwayat Stok</h4>
        <p>Informasi pergerakan stok</p>
    </div>
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th rowspan="2">Tanggal</th>
                            <th rowspan="2">Referensi</th>
                            <th colspan="2" class="text-center">Kuantitas</th>
                        </tr>
                        <tr>
                            <th class="text-center">Masuk</th>
                            <th class="text-center">Keluar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($product->stockMovements as $item)
                            <tr>
                                <td>{{$item->date}}</td>
                                <td>{{$item->reference}}</td>
                                <td class="text-center">{{$item->type === 'in' ? $item->qty : '-'}}</td>
                                <td class="text-center">{{$item->type === 'out' ? $item->qty : '-'}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection