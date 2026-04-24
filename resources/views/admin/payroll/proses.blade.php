@extends('template.layout')

@section('title', 'Proses Gaji Karyawan')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-calculator-fill me-2 text-primary"></i>
                Proses Gaji Karyawan
            </h4>
            <small class="text-muted">
                <i class="bi bi-cash-stack me-1"></i> 
                Hitung dan bayar gaji karyawan
            </small>
        </div>
        <div>
            <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="bi bi-list-ul me-1"></i> Riwayat Gaji
            </a>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('payroll.proses') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-calendar-month me-1"></i> Periode Gaji
                    </label>
                    <input type="month" name="bulan" class="form-control" value="{{ $bulan }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-person me-1"></i> Karyawan
                    </label>
                    <select name="user_id" class="form-select">
                        <option value="">Semua Karyawan</option>
                        @foreach($usersList as $u)
                            <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-search me-1"></i> Hitung
                        </button>
                        <a href="{{ route('payroll.proses') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-repeat me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- FORM BAYAR SEMUA --}}
    <form id="bayarSemuaForm" method="POST" action="{{ route('payroll.bayar-semua') }}">
        @csrf
        <input type="hidden" name="bulan" value="{{ $bulan }}">
        <input type="hidden" name="users_data" id="usersData">
    </form>

    {{-- TABEL PROSES GAJI --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center">
                    <i class="bi bi-table text-primary me-2"></i>
                    <h6 class="mb-0 fw-semibold">Rekap Gaji - Periode {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}</h6>
                </div>
                <div>
                    <button type="button" id="bayarSemuaBtn" class="btn btn-success">
                        <i class="bi bi-cash-stack me-1"></i> Bayar Semua
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-nowrap">
                            <th class="ps-3" width="5%">No</th>
                            <th width="20%">Karyawan</th>
                            <th class="text-center">Hari Kerja</th>
                            <th class="text-end">Gaji Pokok</th>
                            <th class="text-end">Potongan</th>
                            <th class="text-end">Lembur</th>
                            <th class="text-end">Total Gaji</th>
                            <th class="text-center">Status</th>
                            <th class="text-center pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $i => $d)
                        <tr>
                            <td class="ps-3">{{ $i + 1 }}</td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-semibold">{{ $d->user->name }}</span>
                                    <small class="text-muted">{{ $d->user->email }}</small>
                                </div>
                            </td>
                            <td class="text-center">{{ $d->hari_kerja }} hari</td>
                            <td class="text-end">Rp {{ number_format($d->gaji_pokok, 0, ',', '.') }}</td>
                            <td class="text-end text-danger">- Rp {{ number_format($d->potongan, 0, ',', '.') }}</td>
                            <td class="text-end text-success">+ Rp {{ number_format($d->lembur, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <span class="fw-bold text-primary">
                                    Rp {{ number_format($d->total_gaji, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($d->status == 'dibayar')
                                    <span class="badge bg-success px-3 py-2">
                                        <i class="bi bi-check-circle me-1"></i> Dibayar
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark px-3 py-2">
                                        <i class="bi bi-hourglass-split me-1"></i> Draft
                                    </span>
                                @endif
                            </td>
                            <td class="text-center pe-3">
                                @if($d->status != 'dibayar')
                                    <button type="button" 
                                            class="btn btn-sm btn-success"
                                            onclick="bayarSatu(
                                                '{{ $d->user->id }}', 
                                                '{{ $d->user->name }}', 
                                                {{ $d->hari_kerja }},
                                                {{ $d->total_telat ?? 0 }},
                                                {{ $d->total_lembur ?? 0 }},
                                                {{ $d->gaji_pokok }}, 
                                                {{ $d->potongan }}, 
                                                {{ $d->lembur }}, 
                                                {{ $d->total_gaji }})">
                                        <i class="bi bi-cash me-1"></i> Bayar
                                    </button>
                                @else
                                    <button class="btn btn-sm btn-secondary" disabled>
                                        <i class="bi bi-check-circle me-1"></i> Lunas
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <h5 class="mt-2">Tidak Ada Data</h5>
                                <small>Tidak ada karyawan dengan data gaji</small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light">
                        <tr class="fw-bold">
                            <td colspan="6" class="text-end ps-3">GRAND TOTAL</td>
                            <td class="text-end">
                                Rp {{ number_format(collect($data)->sum('total_gaji'), 0, ',', '.') }}
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL BAYAR GAJI --}}
<div class="modal fade" id="bayarModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="bi bi-cash-stack me-2"></i>
                    Konfirmasi Pembayaran Gaji
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('payroll.bayar') }}">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="user_id" id="modalUserId">
                    <input type="hidden" name="periode" value="{{ $bulan }}">
                    <input type="hidden" name="hari_kerja" id="modalHariKerja">
                    <input type="hidden" name="total_telat" id="modalTotalTelat">
                    <input type="hidden" name="total_lembur" id="modalTotalLembur">
                    <input type="hidden" name="gaji_pokok" id="modalGajiPokok">
                    <input type="hidden" name="potongan" id="modalPotongan">
                    <input type="hidden" name="lembur" id="modalLembur">
                    <input type="hidden" name="total_gaji" id="modalTotalGaji">
                    
                    <div class="mb-3">
                        <label class="form-label">Karyawan</label>
                        <input type="text" id="modalNama" class="form-control" readonly disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Periode</label>
                        <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}" readonly disabled>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <label>Hari Kerja</label>
                            <h6 id="modalHariKerjaText" class="mb-0"></h6>
                        </div>
                        <div class="col-6">
                            <label>Total Gaji</label>
                            <h5 id="modalTotalGajiText" class="mb-0 text-success"></h5>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i> Konfirmasi Bayar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function bayarSatu(userId, userName, hariKerja, totalTelat, totalLembur, gajiPokok, potongan, lembur, totalGaji) {
        document.getElementById('modalUserId').value = userId;
        document.getElementById('modalNama').value = userName;
        document.getElementById('modalHariKerja').value = hariKerja;
        document.getElementById('modalHariKerjaText').innerHTML = hariKerja + ' hari';
        document.getElementById('modalTotalTelat').value = totalTelat;
        document.getElementById('modalTotalLembur').value = totalLembur;
        document.getElementById('modalGajiPokok').value = gajiPokok;
        document.getElementById('modalPotongan').value = potongan;
        document.getElementById('modalLembur').value = lembur;
        document.getElementById('modalTotalGaji').value = totalGaji;
        document.getElementById('modalTotalGajiText').innerHTML = 'Rp ' + formatNumber(totalGaji);
        
        new bootstrap.Modal(document.getElementById('bayarModal')).show();
    }
    
    function formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }
    
    // Bayar Semua
    document.getElementById('bayarSemuaBtn').addEventListener('click', function() {
        @php
            $sudahDibayar = 0;
            foreach($data as $d) {
                if($d->status == 'dibayar') $sudahDibayar++;
            }
        @endphp
        
        @if($sudahDibayar > 0)
            Swal.fire({
                icon: 'warning',
                title: 'Ada Gaji Sudah Dibayar',
                text: 'Beberapa karyawan sudah dibayar. Lanjutkan bayar yang belum?',
                showCancelButton: true,
                confirmButtonText: 'Ya, Lanjutkan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    submitBayarSemua();
                }
            });
        @else
            submitBayarSemua();
        @endif
    });
    
    function submitBayarSemua() {
        const usersData = [];
        @foreach($data as $d)
            @if($d->status != 'dibayar')
            usersData.push({
                user_id: {{ $d->user->id }},
                hari_kerja: {{ $d->hari_kerja }},
                total_telat: {{ $d->total_telat ?? 0 }},
                total_lembur: {{ $d->total_lembur ?? 0 }},
                gaji_pokok: {{ $d->gaji_pokok }},
                potongan: {{ $d->potongan }},
                lembur: {{ $d->lembur }},
                total_gaji: {{ $d->total_gaji }}
            });
            @endif
        @endforeach
        
        document.getElementById('usersData').value = JSON.stringify(usersData);
        document.getElementById('bayarSemuaForm').submit();
    }
    
    @if(session('success'))
        Swal.fire('Berhasil!', '{{ session('success') }}', 'success');
    @endif
</script>
@endsection