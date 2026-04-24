@extends('template.layout')

@section('title', 'Penjualan')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-cart-check-fill me-2 text-success"></i>
                Penjualan
            </h4>
            <small class="text-muted">
                <i class="bi bi-receipt me-1"></i> 
                Kelola data transaksi penjualan
            </small>
        </div>
        <a href="{{ route('sales.create') }}" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-circle me-2"></i> Transaksi Baru
        </a>
    </div>

    {{-- STATISTIK CARD --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-success bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Total Penjualan</small>
                            <h3 class="mb-0 fw-bold text-success">
                                Rp {{ number_format($sales->sum('total_amount'), 0, ',', '.') }}
                            </h3>
                        </div>
                        <i class="bi bi-cash-stack fs-1 text-success opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-primary bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Total Transaksi</small>
                            <h3 class="mb-0 fw-bold text-primary">{{ $sales->count() }}</h3>
                        </div>
                        <i class="bi bi-receipt fs-1 text-primary opacity-50"></i>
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
                                Rp {{ number_format($sales->avg('total_amount') ?? 0, 0, ',', '.') }}
                            </h5>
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
                            <small class="text-muted text-uppercase">Hari Ini</small>
                            <h5 class="mb-0 fw-bold text-dark">
                                Rp {{ number_format($sales->where('created_at', '>=', now()->startOfDay())->sum('total_amount'), 0, ',', '.') }}
                            </h5>
                        </div>
                        <i class="bi bi-calendar-day fs-1 text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL PENJUALAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="bi bi-table me-2 text-success"></i>
                    <span class="fw-semibold">Daftar Transaksi Penjualan</span>
                </div>
                <div class="text-muted small">
                    <i class="bi bi-info-circle me-1"></i>
                    Total {{ $sales->count() }} transaksi
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No. Invoice</th>
                            <th>Tanggal</th>
                            <th>Metode Pembayaran</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Dibayar</th>
                            <th class="text-end">Kembalian</th>
                            <th class="text-center pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sales as $sale)
                        <tr>
                            <td class="ps-3">
                                <span class="fw-semibold">{{ $sale->invoice_number }}</span>
                                <br>
                                <small class="text-muted">#{{ $sale->id }}</small>
                            </td>
                            <td>
                                <i class="bi bi-calendar3 me-1 text-muted"></i>
                                {{ $sale->created_at->format('d/m/Y') }}
                                <br>
                                <small class="text-muted">{{ $sale->created_at->format('H:i') }}</small>
                            </td>
                            <td>
                                @if($sale->payment_method == 'cash')
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                        <i class="bi bi-cash me-1"></i> Tunai
                                    </span>
                                @elseif($sale->payment_method == 'transfer')
                                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                        <i class="bi bi-bank me-1"></i> Transfer
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                        {{ $sale->payment_method ?? '-' }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-end fw-bold text-success">
                                Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="text-end">
                                Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}
                            </td>
                            <td class="text-end">
                                @if($sale->change_amount > 0)
                                    <span class="text-success">Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center pe-3">
                                <a href="{{ route('sales.show', $sale->id) }}" 
                                   class="btn btn-sm btn-outline-info"
                                   data-bs-toggle="tooltip" 
                                   title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button type="button" 
                                        class="btn btn-sm btn-outline-secondary"
                                        data-bs-toggle="tooltip" 
                                        title="Cetak Invoice"
                                        onclick="window.open('{{ route('sales.print', $sale->id) }}', '_blank')">
                                    <i class="bi bi-printer"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <h5 class="mt-2">Belum Ada Transaksi</h5>
                                <p class="text-muted">Klik tombol "Transaksi Baru" untuk memulai penjualan</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Aktifkan tooltip
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })

    function printInvoice(id) {
        // Buka halaman print invoice
        window.open('{{ url("sales") }}/' + id + '/print', '_blank');
    }
</script>
@endpush

@endsection