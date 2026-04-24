@extends('template.layout')

@section('title', 'Laporan Absensi')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-clipboard-data me-2 text-primary"></i>
                Laporan Absensi
            </h4>
            <small class="text-muted">
                <i class="bi bi-calendar3 me-1"></i> 
                Rekap absensi karyawan per periode
            </small>
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-success shadow-sm">
                <i class="bi bi-printer me-2"></i> Cetak Laporan
            </button>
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
            <form method="GET" action="{{ route('absensi.report') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-person me-1"></i> Karyawan
                    </label>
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
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-calendar-month me-1"></i> Periode Bulan
                    </label>
                    <input type="month" 
                           name="bulan" 
                           class="form-control" 
                           value="{{ request('bulan') ?? now()->format('Y-m') }}">
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>
                        <a href="{{ route('absensi.report') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-repeat me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($grouped->count() > 0)
        @foreach($grouped as $userId => $items)
            @php
                $user = $items->first()->user;
                $hadir = $items->where('status', 'hadir')->count();
                $telat = $items->where('status', 'telat')->count();
                $totalTelat = $items->sum('terlambat');
                $totalLembur = $items->sum('lembur');
                $totalHadir = $hadir + $telat;
                $persenKehadiran = $items->count() > 0 ? round(($totalHadir / $items->count()) * 100) : 0;
            @endphp

            {{-- CARD PER KARYAWAN --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-0">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                                <i class="bi bi-person-circle text-primary fs-4"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">{{ $user->name }}</h5>
                                <small class="text-muted">
                                    <i class="bi bi-envelope me-1"></i> {{ $user->email ?? 'No email' }}
                                </small>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="text-center">
                                <small class="text-muted">Hari Kerja</small>
                                <h6 class="mb-0">{{ $items->count() }}</h6>
                            </div>
                            <div class="text-center">
                                <small class="text-muted">Hadir</small>
                                <h6 class="mb-0 text-success">{{ $totalHadir }}</h6>
                            </div>
                            <div class="text-center">
                                <small class="text-muted">Persentase</small>
                                <h6 class="mb-0 text-primary">{{ $persenKehadiran }}%</h6>
                            </div>
                        </div>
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
                                        <i class="bi bi-clock-history me-1"></i> Shift
                                    </th>
                                    <th>
                                        <i class="bi bi-box-arrow-in-right me-1"></i> Jam Masuk
                                    </th>
                                    <th>
                                        <i class="bi bi-box-arrow-right me-1"></i> Jam Keluar
                                    </th>
                                    <th>
                                        <i class="bi bi-flag me-1"></i> Status
                                    </th>
                                    <th class="text-center">
                                        <i class="bi bi-clock me-1"></i> Telat
                                    </th>
                                    <th class="text-center pe-3">
                                        <i class="bi bi-hourglass-top me-1"></i> Lembur
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                <tr>
                                    <td class="ps-3 text-nowrap">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                                        <br>
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l') }}
                                        </small>
                                    </td>
                                    <td>
                                        @if($item->shiftEmployee && $item->shiftEmployee->shift)
                                            <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                                <i class="bi bi-clock-history me-1"></i>
                                                {{ $item->shiftEmployee->shift->name }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        @if($item->jam_masuk)
                                            <span class="fw-semibold">
                                                {{ \Carbon\Carbon::parse($item->jam_masuk)->format('H:i:s') }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        @if($item->jam_keluar)
                                            <span class="fw-semibold">
                                                {{ \Carbon\Carbon::parse($item->jam_keluar)->format('H:i:s') }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->status == 'hadir')
                                            <span class="badge bg-success px-3 py-2">
                                                <i class="bi bi-check-circle me-1"></i> Hadir
                                            </span>
                                        @elseif($item->status == 'telat')
                                            <span class="badge bg-warning text-dark px-3 py-2">
                                                <i class="bi bi-exclamation-triangle me-1"></i> Telat
                                            </span>
                                        @else
                                            <span class="badge bg-secondary px-3 py-2">
                                                <i class="bi bi-question-circle me-1"></i> {{ ucfirst($item->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($item->terlambat > 0)
                                            <span class="fw-bold text-warning">
                                                {{ $item->terlambat }} mnt
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center pe-3">
                                        @if($item->lembur > 0)
                                            <span class="fw-bold text-info">
                                                {{ $item->lembur }} mnt
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex flex-wrap gap-3">
                                <div>
                                    <small class="text-muted">
                                        <i class="bi bi-check-circle text-success me-1"></i>
                                        Hadir: <span class="fw-semibold">{{ $hadir }}</span>
                                    </small>
                                </div>
                                <div>
                                    <small class="text-muted">
                                        <i class="bi bi-exclamation-triangle text-warning me-1"></i>
                                        Telat: <span class="fw-semibold">{{ $telat }}</span>
                                    </small>
                                </div>
                                <div>
                                    <small class="text-muted">
                                        <i class="bi bi-clock text-warning me-1"></i>
                                        Total Telat: <span class="fw-semibold">{{ $totalTelat }} menit</span>
                                    </small>
                                </div>
                                <div>
                                    <small class="text-muted">
                                        <i class="bi bi-hourglass-top text-info me-1"></i>
                                        Total Lembur: <span class="fw-semibold">{{ $totalLembur }} menit</span>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" 
                                     role="progressbar" 
                                     style="width: {{ $persenKehadiran }}%"
                                     aria-valuenow="{{ $persenKehadiran }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                </div>
                                <div class="progress-bar bg-warning" 
                                     role="progressbar" 
                                     style="width: {{ $items->count() > 0 ? round(($telat / $items->count()) * 100) : 0 }}%">
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <small class="text-success">Hadir {{ $persenKehadiran }}%</small>
                                <small class="text-warning">Telat {{ $items->count() > 0 ? round(($telat / $items->count()) * 100) : 0 }}%</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- REKAP SEMUA KARYAWAN --}}
        @php
            $allAttendances = $grouped->flatten();
            $totalKaryawan = $grouped->count();
            $totalHadirAll = $allAttendances->where('status', 'hadir')->count();
            $totalTelatAll = $allAttendances->where('status', 'telat')->count();
            $totalTelatMenitAll = $allAttendances->sum('terlambat');
            $totalLemburMenitAll = $allAttendances->sum('lembur');
            $totalHariKerja = $allAttendances->count();
        @endphp

        <div class="card border-0 shadow-sm bg-primary bg-opacity-10">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="p-3">
                            <small class="text-muted">Total Karyawan</small>
                            <h3 class="mb-0 fw-bold text-primary">{{ $totalKaryawan }}</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3">
                            <small class="text-muted">Total Kehadiran</small>
                            <h3 class="mb-0 fw-bold text-success">{{ $totalHadirAll + $totalTelatAll }}</h3>
                            <small>dari {{ $totalHariKerja }} hari</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3">
                            <small class="text-muted">Total Keterlambatan</small>
                            <h3 class="mb-0 fw-bold text-warning">{{ $totalTelatMenitAll }} mnt</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3">
                            <small class="text-muted">Total Lembur</small>
                            <h3 class="mb-0 fw-bold text-info">{{ $totalLemburMenitAll }} mnt</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <h5 class="mt-2 text-muted">Tidak Ada Data</h5>
                <small class="text-muted">Belum ada data absensi untuk periode yang dipilih</small>
            </div>
        </div>
    @endif
</div>

{{-- PRINT STYLE --}}
<style media="print">
    @media print {
        .btn, 
        form, 
        .no-print,
        button {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
            page-break-inside: avoid;
        }
        .table-responsive {
            overflow: visible !important;
        }
        body {
            padding: 0;
            margin: 0;
            font-size: 10pt;
        }
        .container-fluid {
            padding: 0 !important;
        }
        .progress {
            display: none;
        }
    }
</style>

<script>
    // Data untuk debugging
    console.log('Total karyawan:', {{ $grouped->count() }});
    console.log('Total absensi:', {{ $grouped->flatten()->count() }});
</script>
@endsection