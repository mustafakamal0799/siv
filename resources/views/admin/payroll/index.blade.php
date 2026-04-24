@extends('template.layout')

@section('title', 'Riwayat Gaji')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-cash-stack me-2 text-success"></i>
                Riwayat Gaji Karyawan
            </h4>
            <small class="text-muted">Daftar gaji yang sudah dibayarkan</small>
        </div>
        <div>
            <a href="{{ route('payroll.proses') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-calculator me-1"></i> Proses Gaji
            </a>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted">Periode</label>
                    <input type="month" name="periode" class="form-control" value="{{ request('periode') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted">Karyawan</label>
                    <select name="user_id" class="form-select">
                        <option value="">Semua Karyawan</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
                        <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Karyawan</th>
                            <th>Periode</th>
                            <th class="text-center">Hari Kerja</th>
                            <th class="text-end">Gaji Pokok</th>
                            <th class="text-end">Potongan</th>
                            <th class="text-end">Lembur</th>
                            <th class="text-end">Total Gaji</th>
                            <th>Tanggal Bayar</th>
                            <th class="text-center pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payrolls as $i => $p)
                        <tr>
                            <td class="ps-3">{{ $i + 1 + ($payrolls->currentPage() - 1) * $payrolls->perPage() }}</td>
                            <td>{{ $p->user->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->periode)->translatedFormat('F Y') }}</td>
                            <td class="text-center">{{ $p->hari_kerja }}</td>
                            <td class="text-end">Rp {{ number_format($p->gaji_pokok, 0, ',', '.') }}</td>
                            <td class="text-end text-danger">- Rp {{ number_format($p->potongan, 0, ',', '.') }}</td>
                            <td class="text-end text-success">+ Rp {{ number_format($p->lembur_uang, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold text-primary">Rp {{ number_format($p->total_gaji, 0, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('d/m/Y') }}</td>
                            <td class="text-center pe-3">
                                <button onclick="cetakStruk({{ $p->id }})" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-printer"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">Belum ada data gaji</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light">
                        <tr class="fw-bold">
                            <td colspan="7" class="text-end ps-3">TOTAL SEMUA</td>
                            <td class="text-end">Rp {{ number_format($totalSemua, 0, ',', '.') }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $payrolls->links() }}
        </div>
    </div>
</div>

<script>
    function cetakStruk(id) {
        window.open('{{ url("payroll/cetak") }}/' + id, '_blank');
    }
</script>
@endsection