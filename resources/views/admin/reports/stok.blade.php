@extends('template.layout')

@section('title', 'Laporan Stok')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-box-seam me-2 text-primary"></i>
                Laporan Stok Barang
            </h4>
            <small class="text-muted">
                <i class="bi bi-calendar3 me-1"></i> 
                {{ now()->format('d F Y') }}
            </small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('report.stok.print', request()->all()) }}" 
               target="_blank" 
               class="btn btn-primary shadow-sm">
                <i class="bi bi-printer me-2"></i> Cetak Laporan
            </a>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex align-items-center">
                <i class="bi bi-funnel-fill text-primary me-2"></i>
                <h6 class="mb-0 fw-semibold">Filter Laporan</h6>
            </div>
        </div>
        <div class="card-body pt-0">
            <form method="GET" action="{{ route('report.stok') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-tag me-1"></i> Tipe Produk
                    </label>
                    <select name="type" class="form-select">
                        <option value="all" {{ request('type') == 'all' || !request('type') ? 'selected' : '' }}>Semua Tipe</option>
                        <option value="barang" {{ request('type') == 'barang' ? 'selected' : '' }}>Barang (Ada Stok)</option>
                        <option value="jasa" {{ request('type') == 'jasa' ? 'selected' : '' }}>Jasa (Tanpa Stok)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>
                        <a href="{{ route('report.stok') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-repeat me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- RINGKASAN CARD (Hanya untuk BARANG) --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-primary bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Total Barang</small>
                            <h3 class="mb-0 fw-bold text-primary">
                                {{ $totalBarang }}
                            </h3>
                            <small class="text-muted">Produk fisik</small>
                        </div>
                        <i class="bi bi-boxes fs-1 text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-danger bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Stok Habis</small>
                            <h3 class="mb-0 fw-bold text-danger">
                                {{ $habis }}
                            </h3>
                            <small class="text-muted">Perlu restock</small>
                        </div>
                        <i class="bi bi-exclamation-circle fs-1 text-danger opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-warning bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Stok Menipis</small>
                            <h3 class="mb-0 fw-bold text-warning">
                                {{ $menipis }}
                            </h3>
                            <small class="text-muted">Segera restock</small>
                        </div>
                        <i class="bi bi-hourglass-split fs-1 text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-secondary bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Total Jasa</small>
                            <h3 class="mb-0 fw-bold text-secondary">
                                {{ $totalJasa }}
                            </h3>
                            <small class="text-muted">Layanan (tanpa stok)</small>
                        </div>
                        <i class="bi bi-tools fs-1 text-secondary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL STOK --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex align-items-center">
                <i class="bi bi-database-fill text-primary me-2"></i>
                <h6 class="mb-0 fw-semibold">Daftar Produk</h6>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-nowrap">
                            <th class="ps-3" width="5%">
                                <i class="bi bi-hash me-1"></i> No
                            </th>
                            <th width="30%">
                                <i class="bi bi-box me-1"></i> Nama Produk
                            </th>
                            <th width="15%" class="text-center">
                                <i class="bi bi-tag me-1"></i> Tipe
                            </th>
                            @if(request('type') != 'jasa')
                            <th width="12%" class="text-center">
                                <i class="bi bi-cube me-1"></i> Stok
                            </th>
                            <th width="12%" class="text-center">
                                <i class="bi bi-flag me-1"></i> Minimal
                            </th>
                            <th width="10%" class="text-center">
                                <i class="bi bi-graph-up me-1"></i> Status
                            </th>
                            @endif
                            <th width="30%" class="text-center pe-3">
                                <i class="bi bi-eye me-1"></i> Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $i => $p)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $i + 1 }}</td>
                            <td>
                                {{ $p->nama_barang }}
                                @if($p->sku)
                                    <br>
                                    <small class="text-muted">
                                        <i class="bi bi-upc-scan"></i> {{ $p->sku }}
                                    </small>
                                @endif
                            </td>
                            <td class="text-center">
                                @php
                                    $typeClass = $p->type == 'barang' ? 'primary' : 'info';
                                    $typeIcon = $p->type == 'barang' ? 'bi-box' : 'bi-tools';
                                @endphp
                                <span class="badge bg-{{ $typeClass }} bg-opacity-10 text-{{ $typeClass }} px-3 py-2">
                                    <i class="{{ $typeIcon }} me-1"></i>
                                    {{ ucfirst($p->type) }}
                                </span>
                            </td>
                            
                            @if(request('type') != 'jasa')
                                @if($p->type == 'barang')
                                    <td class="text-center">
                                        <span class="fw-bold {{ $p->stok_barang <= $p->minimal_barang ? 'text-danger' : 'text-dark' }}">
                                            {{ number_format($p->stok_barang) }}
                                        </span>
                                    </td>
                                    <td class="text-center">{{ number_format($p->minimal_barang) }}</td>
                                    <td class="text-center">
                                        @if ($p->stok_barang == 0)
                                            <span class="badge bg-danger px-3 py-2">
                                                <i class="bi bi-x-circle me-1"></i> Habis
                                            </span>
                                        @elseif ($p->stok_barang <= $p->minimal_barang)
                                            <span class="badge bg-warning text-dark px-3 py-2">
                                                <i class="bi bi-exclamation-triangle me-1"></i> Menipis
                                            </span>
                                        @else
                                            <span class="badge bg-success px-3 py-2">
                                                <i class="bi bi-check-circle me-1"></i> Aman
                                            </span>
                                        @endif
                                    </td>
                                @else
                                    <td class="text-center" colspan="3">
                                        <span class="text-muted">
                                            <i class="bi bi-dash-circle me-1"></i> Jasa tidak memiliki stok
                                        </span>
                                    </td>
                                @endif
                            @endif
                            
                            <td class="text-center pe-3">
                                @if($p->type == 'barang')
                                    <a href="{{ route('report.kartuStok', $p->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-journal-bookmark-fill me-1"></i> Kartu Stok
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-outline-secondary" disabled>
                                        <i class="bi bi-journal-bookmark-fill me-1"></i> Tidak Ada Stok
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <h5 class="mt-2 text-muted">Tidak Ada Data</h5>
                                <small class="text-muted">Belum ada produk yang tersedia</small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        {{-- FOOTER --}}
        @if($products->count() > 0)
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <small class="text-muted">
                        <i class="bi bi-database me-1"></i>
                        Menampilkan <span class="fw-semibold">{{ $products->count() }}</span> produk
                        ({{ $totalBarang }} barang, {{ $totalJasa }} jasa)
                    </small>
                </div>
                <div>
                    <small class="text-muted">
                        <i class="bi bi-exclamation-circle text-danger me-1"></i>
                        Habis: {{ $habis }} | 
                        <i class="bi bi-exclamation-triangle text-warning ms-2 me-1"></i>
                        Menipis: {{ $menipis }}
                    </small>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
    let products = @json($products);
    console.log('Total produk:', products.length);
    console.log('Total barang (dengan stok):', {{ $totalBarang }});
    console.log('Total jasa (tanpa stok):', {{ $totalJasa }});
</script>
@endsection