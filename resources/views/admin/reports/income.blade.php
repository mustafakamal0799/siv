{{-- resources/views/admin/reports/income.blade.php --}}
@extends('template.layout')

@section('title', 'Laporan Pendapatan')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-graph-up-arrow me-2 text-success"></i>
                Laporan Pendapatan
            </h4>
            <small class="text-muted">
                <i class="bi bi-calendar3 me-1"></i> 
                {{ now()->format('d F Y') }}
            </small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('report.income.print', array_merge(request()->all())) }}" 
               target="_blank" 
               class="btn btn-success shadow-sm">
                <i class="bi bi-printer me-2"></i> Cetak
            </a>
            <a href="{{ route('report.income.export', request()->all()) }}" 
               class="btn btn-info shadow-sm text-white" target="_blank">
                <i class="bi bi-file-excel me-2"></i> Export PDF
            </a>
        </div>
    </div>

    {{-- RINGKASAN CARD --}}
    @php
        $totalPendapatan = $cashIncome->sum('amount');
        $rataRata = $cashIncome->avg('amount') ?? 0;
        $totalTransaksi = $cashIncome->count();
        $uniqueCategories = $cashIncome->groupBy('category')->count();
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-success bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Total Pendapatan</small>
                            <h3 class="mb-0 fw-bold text-success">
                                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Keseluruhan</small>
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
                            <h3 class="mb-0 fw-bold text-primary">
                                {{ $totalTransaksi }}
                            </h3>
                            <small class="text-muted">Pemasukan</small>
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
                                Rp {{ number_format($rataRata, 0, ',', '.') }}
                            </h5>
                            <small class="text-muted">Per Transaksi</small>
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
                            <small class="text-muted text-uppercase">Kategori</small>
                            <h3 class="mb-0 fw-bold text-dark">
                                {{ $uniqueCategories }}
                            </h3>
                            <small class="text-muted">Jenis Pendapatan</small>
                        </div>
                        <i class="bi bi-tags fs-1 text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex align-items-center">
                <i class="bi bi-funnel-fill text-success me-2"></i>
                <h6 class="mb-0 fw-semibold">Filter Laporan</h6>
            </div>
        </div>
        <div class="card-body pt-0">
            <form method="GET" action="{{ route('report.income') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-calendar-plus me-1"></i> Dari Tanggal
                    </label>
                    <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-calendar-minus me-1"></i> Sampai Tanggal
                    </label>
                    <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-person-badge me-1"></i> User
                    </label>
                    <select class="form-select" name="user_id">
                        <option value="">Semua User</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>
                        <a href="{{ route('report.income') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-repeat me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL DATA PENDAPATAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="bi bi-table text-success me-2"></i>
                    <span class="fw-semibold">Detail Pendapatan</span>
                </div>
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                    <i class="bi bi-info-circle me-1"></i>
                    {{ $cashIncome->count() }} data ditemukan
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3"><i class="bi bi-calendar3"></i> Tanggal</th>
                            <th><i class="bi bi-tag"></i> Kategori</th>
                            <th><i class="bi bi-card-text"></i> Deskripsi</th>
                            <th class="text-end"><i class="bi bi-cash"></i> Jumlah</th>
                            <th class="text-center pe-3"><i class="bi bi-person"></i> User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cashIncome as $income)
                        <tr>
                            <td class="ps-3 text-nowrap">
                                <i class="bi bi-calendar-check text-success me-1"></i>
                                {{ \Carbon\Carbon::parse($income->date)->format('d/m/Y') }}
                                <br>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($income->created_at)->format('H:i') }}
                                </small>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($income->category == 'penjualan') bg-primary bg-opacity-10 text-primary
                                    @elseif($income->category == 'modal') bg-info bg-opacity-10 text-info
                                    @elseif($income->category == 'lainnya') bg-secondary bg-opacity-10 text-secondary
                                    @else bg-success bg-opacity-10 text-success
                                    @endif px-3 py-2">
                                    <i class="bi 
                                        @if($income->category == 'penjualan') bi-cart-check
                                        @elseif($income->category == 'modal') bi-bank
                                        @else bi-three-dots
                                        @endif me-1"></i>
                                    {{ ucfirst($income->category ?? 'Pendapatan') }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $income->description ?? '-' }}</span>
                                @if($income->reference_number)
                                    <br>
                                    <small class="text-muted">
                                        <i class="bi bi-upc-scan me-1"></i>
                                        Ref: {{ $income->reference_number }}
                                    </small>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <span class="fw-bold text-success">
                                    + Rp {{ number_format($income->amount, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="text-center pe-3">
                                <span class="small text-muted">
                                    <i class="bi bi-person-circle me-1"></i>
                                    {{ $income->user->name ?? 'Admin' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <h5 class="mt-2">Tidak Ada Data Pendapatan</h5>
                                <p class="text-muted small">Belum ada transaksi pemasukan pada periode yang dipilih</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <small class="text-muted">
                        <i class="bi bi-info-square me-1"></i>
                        Menampilkan {{ $cashIncome->count() }} transaksi pemasukan
                    </small>
                </div>
                <div class="text-end">
                    <small class="text-muted">Grand Total Pendapatan</small>
                    <h4 class="mb-0 fw-bold text-success">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- STYLE UNTUK PRINT --}}
<style media="print">
    @media print {
        .btn, .btn-group, button, .d-print-none, .card-footer .btn {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .badge {
            border: none;
            background-color: #f0f0f0 !important;
            color: #000 !important;
        }
    }
</style>
@endsection