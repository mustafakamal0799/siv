@extends('template.layout')

@section('title', 'Laporan Absensi')

@section('name-content', 'Laporan Absensi')

@section('content')

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 px-4">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-calendar-check me-2 text-primary"></i>Filter Laporan Absensi
                </h5>
            </div>
        </div>
    </div>
    <div class="card-body p-4">
        <form method="GET" action="{{ route('report.absensi.print') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="start_date" class="form-label fw-semibold text-muted small">
                    <i class="bi bi-calendar me-1"></i>Tanggal Mulai
                </label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date', date('Y-m-01')) }}">
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label fw-semibold text-muted small">
                    <i class="bi bi-calendar me-1"></i>Tanggal Akhir
                </label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date', date('Y-m-d')) }}">
            </div>
            <div class="col-md-6">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-search me-1"></i>Filter & Tampilkan
                    </button>
                    <a href="{{ route('report.absensi.print') }}" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-repeat me-1"></i>Reset
                    </a>
                    <a href="{{ route('report.absensi.pdf', ['start_date' => request('start_date', date('Y-m-01')), 'end_date' => request('end_date', date('Y-m-d'))]) }}" 
                       class="btn btn-danger px-4" 
                       target="_blank">
                        <i class="bi bi-file-pdf me-1"></i>PDF
                    </a>
                    <a href="{{ route('report.absensi.print', ['start_date' => request('start_date', date('Y-m-01')), 'end_date' => request('end_date', date('Y-m-d'))]) }}" 
                       class="btn btn-success px-4" 
                       target="_blank">
                        <i class="bi bi-printer me-2"></i>PRINT
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3 mt-4">
    <div class="card-header bg-white py-3 px-4">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-table me-2 text-primary"></i>Data Absensi
                </h5>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                    <i class="bi bi-calendar-range me-1"></i>
                    {{ \Carbon\Carbon::parse(request('start_date', date('Y-m-01')))->format('d/m/Y') }} - {{ \Carbon\Carbon::parse(request('end_date', date('Y-m-d')))->format('d/m/Y') }}
                </span>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="py-3 px-4">No</th>
                        <th class="py-3">Nama Karyawan</th>
                        <th class="py-3">Tanggal</th>
                        <th class="py-3">Jam Masuk</th>
                        <th class="py-3">Jam Keluar</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-center">Terlambat (menit)</th>
                        <th class="py-3 text-center">Lembur</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $row)
                    <tr>
                        <td class="px-4">{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $row->user->name ?? 'Tidak Diketahui' }}</td>
                        <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                        <td>
                            @if($row->jam_masuk)
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                    <i class="bi bi-clock-history me-1"></i>{{ $row->jam_masuk ? \Carbon\Carbon::parse($row->jam_masuk)->format('H:i:s') : '-' }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($row->jam_keluar)
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                    <i class="bi bi-clock me-1"></i>{{ $row->jam_keluar ? \Carbon\Carbon::parse($row->jam_keluar)->format('H:i:s') : '-' }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $statusClass = match($row->status) {
                                    'Hadir' => 'success',
                                    'Terlambat' => 'warning',
                                    'Izin' => 'info',
                                    'Sakit' => 'primary',
                                    'Alpha' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $statusClass }}-opacity-10 text-{{ $statusClass }} px-3 py-2">
                                {{ $row->status ?? '-' }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if(($row->terlambat ?? 0) > 0)
                                <span class="fw-semibold text-warning">{{ $row->terlambat }} menit</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if(($row->lembur ?? 0) > 0)
                                <span class="fw-semibold text-info">{{ $row->lembur }} menit</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <i class="bi bi-inbox fs-1 text-muted mb-2"></i>
                                <p class="text-muted mb-0">Tidak ada data absensi</p>
                                <small class="text-muted">Silakan pilih rentang tanggal yang lain</small>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(count($data) > 0)
    <div class="card-footer bg-white py-3 px-4">
        <div class="row align-items-center">
            <div class="col">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Menampilkan {{ count($data) }} data absensi
                </small>
            </div>
        </div>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof flatpickr !== 'undefined') {
            flatpickr("#start_date", {
                dateFormat: "Y-m-d",
                allowInput: true
            });
            flatpickr("#end_date", {
                dateFormat: "Y-m-d",
                allowInput: true
            });
        }
    });
</script>
@endpush