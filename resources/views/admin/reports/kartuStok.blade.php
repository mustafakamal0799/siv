@extends('template.layout')

@section('title', 'Kartu Stok - ' . $product->nama_barang)

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-journal-bookmark-fill me-2 text-primary"></i>
                Kartu Stok
            </h4>
            <small class="text-muted">
                <i class="bi bi-box me-1"></i> {{ $product->nama_barang }}
            </small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('report.stok') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('report.kartuStok.print', $product->id) }}" 
               target="_blank" 
               class="btn btn-primary shadow-sm">
                <i class="bi bi-printer me-2"></i> Cetak Kartu Stok
            </a>
        </div>
    </div>

    {{-- INFO PRODUK --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 bg-primary bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Nama Barang</small>
                    <h5 class="mb-0 fw-bold">{{ $product->nama_barang }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-info bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Tipe</small>
                    <h5 class="mb-0 fw-bold">{{ ucfirst($product->type) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-success bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Stok Saat Ini</small>
                    <h5 class="mb-0 fw-bold text-success">{{ number_format($product->stok_barang) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-warning bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <small class="text-muted">Minimal Stok</small>
                    <h5 class="mb-0 fw-bold">{{ number_format($product->minimal_barang) }}</h5>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL MOVEMENT --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex align-items-center">
                <i class="bi bi-arrow-left-right text-primary me-2"></i>
                <h6 class="mb-0 fw-semibold">Riwayat Mutasi Stok</h6>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-nowrap">
                            <th class="ps-3">
                                <i class="bi bi-calendar3 me-1"></i> Tanggal
                            </th>
                            <th>
                                <i class="bi bi-receipt me-1"></i> Referensi
                            </th>
                            <th class="text-center">
                                <i class="bi bi-arrow-up-circle text-success me-1"></i> Masuk
                            </th>
                            <th class="text-center">
                                <i class="bi bi-arrow-down-circle text-danger me-1"></i> Keluar
                            </th>
                            <th class="text-center">
                                <i class="bi bi-calculator me-1"></i> Saldo
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($movements as $m)
                        <tr>
                            <td class="ps-3 text-nowrap">
                                {{ \Carbon\Carbon::parse($m->date)->format('d/m/Y') }}
                                <br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($m->date)->format('H:i') }}</small>
                            </td>
                            <td>
                                @if($m->reference_type == 'purchase')
                                    <span class="badge bg-success bg-opacity-10 text-success">
                                        <i class="bi bi-cart-plus"></i> Pembelian
                                    </span>
                                @elseif($m->reference_type == 'sale')
                                    <span class="badge bg-info bg-opacity-10 text-info">
                                        <i class="bi bi-cart-check"></i> Penjualan
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                        <i class="bi bi-arrow-repeat"></i> Penyesuaian
                                    </span>
                                @endif
                                <br>
                                <small class="text-muted">{{ $m->reference ?? '-' }}</small>
                            </td>
                            <td class="text-center">
                                @if($m->type == 'in')
                                    <span class="fw-bold text-success">
                                        + {{ number_format($m->qty) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                @if($m->type == 'out')
                                    <span class="fw-bold text-danger">
                                        - {{ number_format($m->qty) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="fw-bold">
                                    {{ number_format($m->saldo) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <h5 class="mt-2 text-muted">Tidak Ada Mutasi</h5>
                                <small class="text-muted">Belum ada riwayat pergerakan stok</small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        {{-- FOOTER --}}
        @if($movements->count() > 0)
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">
                        <i class="bi bi-database me-1"></i>
                        Menampilkan <span class="fw-semibold">{{ $movements->count() }}</span> transaksi
                    </small>
                </div>
                <div>
                    <small class="text-muted">
                        <i class="bi bi-calendar-range me-1"></i>
                        Periode: 
                        {{ $movements->first()->date ?? '-' }} 
                        s/d 
                        {{ $movements->last()->date ?? '-' }}
                    </small>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection