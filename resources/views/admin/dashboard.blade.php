{{-- resources/views/admin/dashboard.blade.php --}}
@extends('template.layout')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-0">
    {{-- Header dengan sapaan dan date --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-semibold mb-1">Dashboard</h4>
            <p class="text-muted mb-0">
                Selamat datang kembali, {{ Auth::user()->name ?? 'Admin' }}! 
                <span class="badge bg-primary bg-opacity-10 text-primary ms-2">
                    {{ Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </span>
            </p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary btn-sm" id="refreshData">
                <i class="bi bi-arrow-repeat"></i> Refresh
            </button>
        </div>
    </div>

    {{-- Statistik Cards Utama --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small">Total Produk</p>
                            <h3 class="mb-0 fw-bold">{{ number_format($totalProduct) }}</h3>
                            <small class="text-success">
                                <i class="bi bi-box"></i> Barang & Jasa
                            </small>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded p-3">
                            <i class="bi bi-box-seam fs-4 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small">Stok Siap</p>
                            <h3 class="mb-0 fw-bold">{{ number_format($stokReady) }}</h3>
                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i> Total unit
                            </small>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded p-3">
                            <i class="bi bi-check-circle fs-4 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small">Stok Habis</p>
                            <h3 class="mb-0 fw-bold {{ $stokHabis > 0 ? 'text-danger' : '' }}">{{ number_format($stokHabis) }}</h3>
                            <small class="text-danger">
                                <i class="bi bi-exclamation-triangle"></i> Perlu restock
                            </small>
                        </div>
                        <div class="bg-danger bg-opacity-10 rounded p-3">
                            <i class="bi bi-x-circle fs-4 text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small">Stok Menipis</p>
                            <h3 class="mb-0 fw-bold {{ $stokMenipis > 0 ? 'text-warning' : '' }}">{{ number_format($stokMenipis) }}</h3>
                            <small class="text-warning">
                                <i class="bi bi-droplet"></i> ≤ minimal stok
                            </small>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded p-3">
                            <i class="bi bi-exclamation-lg fs-4 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cards Keuangan dengan Trend --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small">Pemasukan Hari Ini</span>
                        <i class="bi bi-calendar-day text-success"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Rp {{ number_format($incomeToday, 0, ',', '.') }}</h4>
                    <small class="text-muted">
                        @php
                            $targetToday = $incomeMonth / 30;
                            $persenToday = $targetToday > 0 ? ($incomeToday / $targetToday) * 100 : 0;
                        @endphp
                        <span class="text-info">{{ round($persenToday) }}%</span> dari rata-rata harian
                    </small>
                    <div class="progress mt-2" style="height: 4px;">
                        <div class="progress-bar bg-success" style="width: {{ min($persenToday, 100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small">Pemasukan Bulan Ini</span>
                        <i class="bi bi-calendar-month text-success"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Rp {{ number_format($incomeMonth, 0, ',', '.') }}</h4>
                    <small class="{{ $percentageIncrease >= 0 ? 'text-success' : 'text-danger' }}">
                        <i class="bi bi-{{ $percentageIncrease >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                        {{ number_format(abs($percentageIncrease), 1) }}% dari bulan lalu
                    </small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small">Total Pengeluaran</span>
                        <i class="bi bi-receipt text-danger"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Rp {{ number_format($expense, 0, ',', '.') }}</h4>
                    <small class="text-muted">Semua waktu</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100 " style="background: linear-gradient(135deg, #284ff8 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-white-50 small">Saldo Bulan Ini</span>
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Rp {{ number_format($saldo, 0, ',', '.') }}</h4>
                    <small class="text-white-50">Pendapatan - Pengeluaran</small>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK SECTION --}}
    <div class="row g-3 mb-4">
        {{-- Grafik Penjualan 7 Hari --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="fw-semibold mb-0">
                            <i class="bi bi-graph-up me-2 text-primary"></i> Tren Penjualan (7 Hari Terakhir)
                        </h6>
                        <span class="badge bg-light text-dark">Omset Harian</span>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="250"></canvas>
                </div>
            </div>
        </div>
        
        {{-- Statistik Cepat --}}
        <div class="col-lg-5">
            <div class="row g-3 h-100">
                <div class="col-12">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <div class="text-center mb-3">
                                <div class="display-6 fw-bold text-primary">{{ number_format($avgDailySales, 0, ',', '.') }}</div>
                                <p class="text-muted mb-0">Rata-rata Pemasukan per Hari (Bulan Ini)</p>
                            </div>
                            <hr>
                            <div class="row text-center">
                                <div class="col-6">
                                    <small class="text-muted">Bulan Lalu</small>
                                    <h6>Rp {{ number_format($incomeLastMonth ?? 0, 0, ',', '.') }}</h6>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Bulan Ini</small>
                                    <h6>Rp {{ number_format($incomeMonth, 0, ',', '.') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Pendapatan vs Pengeluaran --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-bar-chart-steps me-2 text-success"></i> Pendapatan vs Pengeluaran (6 Bulan Terakhir)
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="incomeExpenseChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Top Produk & Stok Menipis --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-trophy me-2 text-warning"></i> Top 5 Produk Terlaris
                    </h6>
                </div>
                <div class="card-body">
                    @if(count($topProductNames) > 0)
                        <canvas id="topProductsChart" height="250"></canvas>
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1"></i>
                            <p class="mt-2">Belum ada data penjualan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-exclamation-diamond me-2 text-danger"></i> Stok Kritis (≤ Minimal Stok)
                    </h6>
                </div>
                <div class="card-body p-0">
                    @if(count($lowStockNames) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Stok Saat Ini</th>
                                        <th>Minimal Stok</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lowStockProducts as $product)
                                    <tr>
                                        <td>{{ $product->nama_barang }}</td>
                                        <td class="fw-bold text-danger">{{ number_format($product->stok_barang) }}</td>
                                        <td>{{ number_format($product->minimal_stok) }}</td>
                                        <td>
                                            <span class="badge bg-danger">Segera Restock</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-check-circle fs-1 text-success"></i>
                            <p class="mt-2">Semua stok aman</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Transaksi Terbaru --}}
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-cart-check me-2 text-primary"></i> Penjualan Terbaru
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($saleLatest as $sale)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="fw-semibold">Rp {{ number_format($sale->total_amount ?? $sale->total ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Belum ada data penjualan</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-bag-plus me-2 text-success"></i> Pembelian Terbaru
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($purchaseLatest as $purchase)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $purchase->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="fw-semibold">Rp {{ number_format($purchase->total_amount ?? $purchase->total ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Belum ada data pembelian</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Grafik Penjualan 7 Hari (Line Chart)
    const salesCtx = document.getElementById('salesChart')?.getContext('2d');
    if (salesCtx) {
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: @json($salesChartLabels),
                datasets: [{
                    label: 'Omset (Rp)',
                    data: @json($salesChartData),
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#4f46e5',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    }
                }
            }
        });
    }

    // 2. Grafik Pendapatan vs Pengeluaran (Bar Chart)
    const ieCtx = document.getElementById('incomeExpenseChart')?.getContext('2d');
    if (ieCtx) {
        new Chart(ieCtx, {
            type: 'bar',
            data: {
                labels: @json($monthLabels),
                datasets: [
                    {
                        label: 'Pendapatan',
                        data: @json($incomeChartData),
                        backgroundColor: 'rgba(34, 197, 94, 0.7)',
                        borderColor: '#22c55e',
                        borderWidth: 1,
                        borderRadius: 8
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($expenseChartData),
                        backgroundColor: 'rgba(239, 68, 68, 0.7)',
                        borderColor: '#ef4444',
                        borderWidth: 1,
                        borderRadius: 8
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    }
                }
            }
        });
    }

    // 3. Grafik Top 5 Produk Terlaris (Horizontal Bar)
    const topCtx = document.getElementById('topProductsChart')?.getContext('2d');
    if (topCtx && @json(count($topProductNames)) > 0) {
        new Chart(topCtx, {
            type: 'bar',
            data: {
                labels: @json($topProductNames),
                datasets: [{
                    label: 'Jumlah Terjual',
                    data: @json($topProductSales),
                    backgroundColor: 'rgba(245, 158, 11, 0.7)',
                    borderColor: '#f59e0b',
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.raw + ' unit terjual';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        title: { display: true, text: 'Jumlah Terjual (unit)' }
                    }
                }
            }
        });
    }
});
</script>
@endpush

@endsection