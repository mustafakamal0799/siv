@extends('template.layout')

@section('title', 'Arus Kas')

@section('content')

{{-- HEADER dengan Filter & Print --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-wallet2 me-2 text-primary"></i>
            Laporan Arus Kas
        </h4>
        <small class="text-muted">
            <i class="bi bi-calendar3 me-1"></i> 
            {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}
            @if($filterType)
                - {{ $filterType == 'in' ? 'Pemasukan Saja' : 'Pengeluaran Saja' }}
            @endif
        </small>
    </div>
    <div class="d-flex gap-2">
        {{-- FILTER TYPE --}}
        <div class="btn-group btn-group-sm shadow-sm" role="group">
            <a href="{{ route('cash.index', array_merge(request()->all(), ['type' => null, 'month' => $month, 'year' => $year])) }}" 
               class="btn {{ !$filterType ? 'btn-primary' : 'btn-outline-secondary' }}">
                <i class="bi bi-layers me-1"></i> Semua
            </a>
            <a href="{{ route('cash.index', array_merge(request()->all(), ['type' => 'in', 'month' => $month, 'year' => $year])) }}" 
               class="btn {{ $filterType == 'in' ? 'btn-success' : 'btn-outline-secondary' }}">
                <i class="bi bi-arrow-up me-1"></i> Pemasukan
            </a>
            <a href="{{ route('cash.index', array_merge(request()->all(), ['type' => 'out', 'month' => $month, 'year' => $year])) }}" 
               class="btn {{ $filterType == 'out' ? 'btn-danger' : 'btn-outline-secondary' }}">
                <i class="bi bi-arrow-down me-1"></i> Pengeluaran
            </a>
        </div>

        {{-- FILTER BULAN & TAHUN --}}
        <form method="GET" action="{{ route('cash.index') }}" class="d-flex gap-2">
            @if($filterType)
                <input type="hidden" name="type" value="{{ $filterType }}">
            @endif
            <select name="month" class="form-select form-select-sm" style="width: auto;">
                @foreach($months as $key => $value)
                    <option value="{{ $key }}" {{ $month == $key ? 'selected' : '' }}>
                        {{ $value }}
                    </option>
                @endforeach
            </select>
            <select name="year" class="form-select form-select-sm" style="width: auto;">
                @foreach($years as $y)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary">
                <i class="bi bi-search me-1"></i> Tampilkan
            </button>
        </form>

        <a href="{{ route('cash.print', ['month' => $month, 'year' => $year, 'type' => $filterType]) }}" 
           target="_blank" 
           class="btn btn-danger btn-sm shadow-sm">
            <i class="bi bi-file-pdf me-2"></i> PDF
        </a>
    </div>
</div>

{{-- STATISTIC CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <small class="text-muted text-uppercase">Saldo Awal</small>
                <h4 class="fw-bold mb-0 mt-1">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <small class="text-muted text-uppercase">Total Pemasukan</small>
                <h4 class="fw-bold mb-0 mt-1 text-success">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <small class="text-muted text-uppercase">Total Pengeluaran</small>
                <h4 class="fw-bold mb-0 mt-1 text-danger">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 bg-primary text-white">
            <div class="card-body">
                <small class="text-white-50 text-uppercase">Saldo Akhir</small>
                <h4 class="fw-bold mb-0 mt-1">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
</div>

{{-- TABEL DATA --}}
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 px-4">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-table me-2 text-primary"></i>
                    Detail Arus Kas
                    @if($filterType == 'in')
                        <span class="badge bg-success ms-2">Pemasukan Saja</span>
                    @elseif($filterType == 'out')
                        <span class="badge bg-danger ms-2">Pengeluaran Saja</span>
                    @endif
                </h5>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="py-3 px-4">No</th>
                        <th class="py-3">Tanggal</th>
                        <th class="py-3">Keterangan</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3 text-end">Pemasukan</th>
                        <th class="py-3 text-end">Pengeluaran</th>
                        <th class="py-3 text-end">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cashflows as $cash)
                    <tr>
                        <td class="px-4">{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($cash->date)->translatedFormat('d F Y') }}</td>
                        <td>{{ $cash->description }}</td>
                        <td>
                            <span class="badge bg-secondary bg-opacity-10 text-dark px-3 py-2">
                                {{ ucfirst($cash->category) }}
                            </span>
                        </td>
                        <td class="text-end">
                            @if($cash->type === 'in')
                                <span class="fw-semibold text-success">Rp {{ number_format($cash->amount, 0, ',', '.') }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($cash->type === 'out')
                                <span class="fw-semibold text-danger">Rp {{ number_format($cash->amount, 0, ',', '.') }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end fw-semibold">Rp {{ number_format($cash->saldo, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <i class="bi bi-inbox fs-1 text-muted mb-2"></i>
                                <p class="text-muted mb-0">Tidak ada data arus kas</p>
                                <small class="text-muted">Silakan pilih periode atau filter yang lain</small>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if(count($cashflows) > 0)
                <tfoot class="table-light fw-semibold">
                    <tr>
                        <td colspan="4" class="text-end px-4">TOTAL</td>
                        <td class="text-end text-success">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</td>
                        <td class="text-end text-danger">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</td>
                        <td class="text-end text-primary">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

@endsection