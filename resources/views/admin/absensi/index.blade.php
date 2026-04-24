@extends('template.layout')

@section('title', 'Absensi Hari Ini')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-fingerprint me-2 text-primary"></i>
                Absensi Karyawan
            </h4>
            <small class="text-muted">
                <i class="bi bi-calendar3 me-1"></i> 
                {{ now()->translatedFormat('l, d F Y') }}
            </small>
        </div>
        <div>
            <a href="" class="btn btn-outline-secondary shadow-sm">
                <i class="bi bi-house me-1"></i> Kembali
            </a>
        </div>
    </div>

    @if(!$shift)
        {{-- TIDAK ADA JADWAL --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-calendar-x fs-1 text-muted"></i>
                </div>
                <h5 class="text-muted">Tidak Ada Jadwal Hari Ini</h5>
                <p class="text-muted mb-0">Anda tidak memiliki jadwal shift untuk hari ini.</p>
                <small class="text-muted">Silahkan hubungi admin untuk informasi lebih lanjut.</small>
            </div>
        </div>

    @elseif(now()->lt(\Carbon\Carbon::parse($shift->shift->time_in)))
    {{-- BELUM WAKTU ABSEN MASUK --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <div class="mb-3">
                <i class="bi bi-clock-history fs-1 text-warning"></i>
            </div>
            <h5 class="text-warning">⏰ Belum Waktunya Absen</h5>
            <p class="text-muted mb-2">
                Jam absen masuk dimulai pukul 
                <strong>{{ \Carbon\Carbon::parse($shift->shift->time_in)->format('H:i') }}</strong>
            </p>
            <p class="text-muted mb-0">
                <i class="bi bi-info-circle me-1"></i>
                Silahkan kembali saat jam absen telah tiba
            </p>
            <div class="mt-3">
                <div class="alert alert-warning d-inline-block">
                    <i class="bi bi-hourglass-split me-1"></i>
                    Sisa waktu: 
                    <strong>{{ now()->diffInMinutes(\Carbon\Carbon::parse($shift->shift->time_in), false) }} menit</strong>
                    lagi
                </div>
            </div>
        </div>
    </div>

    @elseif($shift->status == 'libur')
        {{-- HARI LIBUR --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-umbrella fs-1 text-warning"></i>
                </div>
                <h5 class="text-warning">Hari Libur</h5>
                <p class="text-muted mb-0">Selamat menikmati hari libur Anda!</p>
                <small class="text-muted">Tidak ada aktivitas absensi hari ini.</small>
            </div>
        </div>

    @else
        {{-- ADA JADWAL SHIFT --}}
        <div class="row g-4">
            {{-- CARD INFO SHIFT --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-clock-history text-primary me-2"></i>
                            <h6 class="mb-0 fw-semibold">Info Shift Hari Ini</h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="text-muted small mb-1">Nama Shift</label>
                            <h5 class="fw-bold mb-0">{{ $shift->shift->name }}</h5>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label class="text-muted small mb-1">Jam Masuk</label>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-box-arrow-in-right text-success me-2"></i>
                                    <span class="fs-5 fw-semibold">
                                        {{ \Carbon\Carbon::parse($shift->shift->time_in)->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="text-muted small mb-1">Jam Pulang</label>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-box-arrow-right text-danger me-2"></i>
                                    <span class="fs-5 fw-semibold">
                                        {{ \Carbon\Carbon::parse($shift->shift->time_out)->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="mt-2">
                            <label class="text-muted small mb-1">Status Hari Ini</label>
                            <div>
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                    <i class="bi bi-calendar-check me-1"></i> Shift Aktif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CARD ABSEN MASUK --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-box-arrow-in-right text-success me-2"></i>
                            <h6 class="mb-0 fw-semibold">Absen Masuk</h6>
                        </div>
                    </div>
                    <div class="card-body text-center">
                        @if(!$attendance || !$attendance->jam_masuk)
                            {{-- BELUM ABSEN MASUK --}}
                            <div class="my-4">
                                <i class="bi bi-clock fs-1 text-muted"></i>
                                <h4 class="mt-2">Belum Absen</h4>
                                <p class="text-muted small">Anda belum melakukan absen masuk</p>
                            </div>
                            <form method="POST" action="{{ route('absen.masuk') }}">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg w-100">
                                    <i class="bi bi-fingerprint me-2"></i> Absen Masuk
                                </button>
                            </form>
                            <small class="text-muted d-block mt-3">
                                <i class="bi bi-info-circle me-1"></i>
                                Klik tombol di atas untuk melakukan absen masuk
                            </small>
                        @else
                            {{-- SUDAH ABSEN MASUK --}}
                            <div class="my-4">
                                <div class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success fs-1"></i>
                                </div>
                                <h4 class="text-success">Sudah Absen</h4>
                                <p class="mb-1">
                                    <strong>Jam Masuk:</strong> 
                                    {{ \Carbon\Carbon::parse($attendance->jam_masuk)->format('H:i:s') }}
                                </p>
                                @if($attendance->terlambat > 0)
                                    <p class="text-warning mb-0">
                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                        Terlambat {{ $attendance->terlambat }} menit
                                    </p>
                                @else
                                    <p class="text-success mb-0">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Tepat waktu
                                    </p>
                                @endif
                            </div>
                            <div class="alert alert-success mb-0">
                                <i class="bi bi-check-circle me-1"></i>
                                Absen masuk telah dicatat pada 
                                {{ \Carbon\Carbon::parse($attendance->jam_masuk)->format('H:i:s') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- CARD ABSEN PULANG --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-box-arrow-right text-danger me-2"></i>
                            <h6 class="mb-0 fw-semibold">Absen Pulang</h6>
                        </div>
                    </div>
                    <div class="card-body text-center">
                        @if(!$attendance || !$attendance->jam_masuk)
                            {{-- BELUM ABSEN MASUK --}}
                            <div class="my-4">
                                <i class="bi bi-lock fs-1 text-muted"></i>
                                <h5 class="mt-2 text-muted">Terkunci</h5>
                                <p class="text-muted small">Silahkan absen masuk terlebih dahulu</p>
                            </div>
                            <button class="btn btn-secondary btn-lg w-100" disabled>
                                <i class="bi bi-box-arrow-right me-2"></i> Absen Pulang
                            </button>
                            <small class="text-muted d-block mt-3">
                                <i class="bi bi-info-circle me-1"></i>
                                Absen pulang hanya bisa dilakukan setelah absen masuk
                            </small>
                        @elseif(!$attendance->jam_keluar)
                            {{-- SUDAH ABSEN MASUK, BELUM ABSEN PULANG --}}
                            <div class="my-4">
                                <i class="bi bi-hourglass-split fs-1 text-warning"></i>
                                <h4 class="mt-2">Belum Pulang</h4>
                                <p class="text-muted small">Silahkan absen pulang setelah selesai bekerja</p>
                            </div>
                            <form method="POST" action="{{ route('absen.keluar') }}">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-lg w-100">
                                    <i class="bi bi-fingerprint me-2"></i> Absen Pulang
                                </button>
                            </form>
                            <small class="text-muted d-block mt-3">
                                <i class="bi bi-info-circle me-1"></i>
                                Klik tombol di atas untuk melakukan absen pulang
                            </small>
                        @else
                            {{-- SUDAH ABSEN PULANG --}}
                            <div class="my-4">
                                <div class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success fs-1"></i>
                                </div>
                                <h4 class="text-success">Sudah Absen Pulang</h4>
                                <p class="mb-1">
                                    <strong>Jam Pulang:</strong> 
                                    {{ \Carbon\Carbon::parse($attendance->jam_keluar)->format('H:i:s') }}
                                </p>
                                @if($attendance->lembur > 0)
                                    <p class="text-info mb-0">
                                        <i class="bi bi-clock-history me-1"></i>
                                        Lembur {{ $attendance->lembur }} menit
                                    </p>
                                @elseif ($attendance->jam_keluar !== $shift->shift->time_out)
                                    <p class="text-warning mb-0">
                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                        Pulang lebih awal
                                    </p>
                                @else
                                    <p class="text-success mb-0">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Tepat waktu
                                    </p>
                                @endif
                            </div>
                            <div class="alert alert-success mb-0">
                                <i class="bi bi-check-circle me-1"></i>
                                Absen pulang telah dicatat pada 
                                {{ \Carbon\Carbon::parse($attendance->jam_keluar)->format('H:i:s') }}
                                <br>
                                <small>Total jam kerja: 
                                    @php
                                        $masuk = \Carbon\Carbon::parse($attendance->jam_masuk);
                                        $keluar = \Carbon\Carbon::parse($attendance->jam_keluar);
                                        $durasi = $masuk->diffInMinutes($keluar);
                                        $jam = floor($durasi / 60);
                                        $menit = $durasi % 60;
                                    @endphp
                                    {{ $jam }} jam {{ $menit }} menit
                                </small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- RINGKASAN HARI INI (Jika sudah absen masuk & pulang) --}}
        @if($attendance && $attendance->jam_masuk && $attendance->jam_keluar)
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white py-3 border-0">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-graph-up text-primary me-2"></i>
                        <h6 class="mb-0 fw-semibold">Ringkasan Absensi Hari Ini</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="p-3">
                                <small class="text-muted">Jam Masuk</small>
                                <h5 class="mb-0">{{ \Carbon\Carbon::parse($attendance->jam_masuk)->format('H:i:s') }}</h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3">
                                <small class="text-muted">Jam Pulang</small>
                                <h5 class="mb-0">{{ \Carbon\Carbon::parse($attendance->jam_keluar)->format('H:i:s') }}</h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3">
                                <small class="text-muted">Total Jam Kerja</small>
                                @php
                                    $masuk = \Carbon\Carbon::parse($attendance->jam_masuk);
                                    $keluar = \Carbon\Carbon::parse($attendance->jam_keluar);
                                    $durasi = $masuk->diffInMinutes($keluar);
                                    $jam = floor($durasi / 60);
                                    $menit = $durasi % 60;
                                @endphp
                                <h5 class="mb-0">{{ $jam }} Jam {{ $menit }} Menit</h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3">
                                <small class="text-muted">Status</small>
                                <h5 class="mb-0">
                                    @if($attendance->terlambat > 0 || $attendance->lembur > 0)
                                        @if($attendance->terlambat > 0)
                                            <span class="badge bg-warning text-dark">Terlambat {{ $attendance->terlambat }} menit</span>
                                        @endif
                                        @if($attendance->lembur > 0)
                                            <span class="badge bg-info">Lembur {{ $attendance->lembur }} menit</span>
                                        @endif
                                    @else
                                        <span class="badge bg-success">Tepat Waktu</span>
                                    @endif
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>

{{-- SCRIPT untuk SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    // Cek waktu untuk rekomendasi absen pulang
    @if($attendance && $attendance->jam_masuk && !$attendance->jam_keluar && $shift && $shift->status != 'libur')
        const jamPulang = "{{ \Carbon\Carbon::parse($shift->shift->time_out)->format('H:i') }}";
        const now = "{{ now()->format('H:i') }}";
        if (now >= jamPulang) {
            Swal.fire({
                icon: 'info',
                title: 'Waktunya Pulang!',
                text: 'Jam kerja telah selesai. Jangan lupa absen pulang.',
                timer: 5000,
                showConfirmButton: true
            });
        }
    @endif
</script>
@endsection