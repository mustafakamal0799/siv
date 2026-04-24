@extends('template.layout')

@section('title', 'Laporan Gaji')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-file-text me-2 text-primary"></i>
                Laporan Gaji Karyawan
            </h4>
            <small class="text-muted">Rekap penggajian per periode</small>
        </div>
        <div>
            <a href="{{ route('payroll.cetak-laporan', request()->all()) }}" target="_blank" class="btn btn-success">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </a>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Periode</label>
                    <input type="month" name="periode" class="form-control" value="{{ request('periode', now()->format('Y-m')) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Karyawan</label>
                    <select name="user_id" class="form-select">
                        <option value="">Semua Karyawan</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                    <a href="{{ route('payroll.laporan') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- RINGKASAN CARD --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 bg-primary bg-opacity-10">
                <div class="card-body">
                    <small class="text-muted">Total Gaji Dibayar</small>
                    <h3 class="fw-bold text-primary">Rp {{ number_format($totalGaji, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-danger bg-opacity-10">
                <div class="card-body">
                    <small class="text-muted">Total Potongan</small>
                    <h3 class="fw-bold text-danger">Rp {{ number_format($totalPotongan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-success bg-opacity-10">
                <div class="card-body">
                    <small class="text-muted">Total Lembur</small>
                    <h3 class="fw-bold text-success">Rp {{ number_format($totalLembur, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Karyawan</th>
                            <th>Periode</th>
                            <th class="text-center">Hari Kerja</th>
                            <th class="text-end">Gaji Pokok</th>
                            <th class="text-end">Potongan</th>
                            <th class="text-end">Lembur</th>
                            <th class="text-end">Total Gaji</th>
                            <th>Tanggal Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payrolls as $i => $p)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $p->user->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->periode)->translatedFormat('F Y') }}</td>
                            <td class="text-center">{{ $p->hari_kerja }}</td>
                            <td class="text-end">Rp {{ number_format($p->gaji_pokok, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($p->potongan, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($p->lembur_uang, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($p->total_gaji, 0, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('d/m/Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection