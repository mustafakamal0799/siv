@extends('template.layout')

@section('title', 'Laporan Pengeluaran')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-receipt me-2 text-danger"></i>
                Laporan Pengeluaran
            </h4>
            <small class="text-muted">
                <i class="bi bi-calendar3 me-1"></i> 
                {{ now()->format('d F Y') }}
            </small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('report.expense.print', request()->all()) }}" 
               target="_blank" 
               class="btn btn-success shadow-sm">
                <i class="bi bi-printer me-2"></i> Cetak
            </a>
            <a href="{{ route('report.expense.export', request()->all()) }}" 
               class="btn btn-danger shadow-sm">
                <i class="bi bi-file-pdf me-2"></i> PDF
            </a>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex align-items-center">
                <i class="bi bi-funnel-fill text-danger me-2"></i>
                <h6 class="mb-0 fw-semibold">Filter Laporan</h6>
            </div>
        </div>
        <div class="card-body pt-0">
            <form method="GET" action="{{ route('report.expense') }}" class="row g-3 align-items-end">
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
                        <button type="submit" class="btn btn-danger px-4">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>
                        <a href="{{ route('report.expense') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-repeat me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <small class="text-muted">Total Pengeluaran</small>
                            <h5 class="fw-bold text-danger">Rp {{ number_format($cashExpense->sum('amount'), 0, ',', '.') }}</h5>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Total Transaksi</small>
                            <h5 class="fw-bold">{{ $cashExpense->count() }} transaksi</h5>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Rata-rata per Transaksi</small>
                            <h5 class="fw-bold">Rp {{ number_format($cashExpense->avg('amount') ?? 0, 0, ',', '.') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL DATA --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <span class="fw-semibold">Detail Pengeluaran</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Tanggal</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-center pe-3">User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cashExpense as $expense)
                        <tr>
                            <td class="ps-3">{{ \Carbon\Carbon::parse($expense->date)->format('d/m/Y') }}</td>
                            <td>{{ ucfirst($expense->category ?? 'Pengeluaran') }}</td>
                            <td>
                                {{ $expense->description ?? '-' }}
                                @if($expense->reference_number)
                                    <br><small class="text-muted">Ref: {{ $expense->reference_number }}</small>
                                @endif
                            </td>
                            <td class="text-end text-danger fw-bold">
                                - Rp {{ number_format($expense->amount, 0, ',', '.') }}
                            </td>
                            <td class="text-center">{{ $expense->user->name ?? 'Admin' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                Tidak ada data pengeluaran
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            <div class="text-end">
                <small class="text-muted">Total Pengeluaran</small>
                <h5 class="fw-bold text-danger">Rp {{ number_format($cashExpense->sum('amount'), 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>
</div>
@endsection