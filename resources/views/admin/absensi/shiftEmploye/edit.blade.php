@extends('template.layout')

@section('title', 'Edit Shift Karyawan')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-pencil-square me-2 text-warning"></i>
                Edit Shift Karyawan
            </h4>
            <small class="text-muted">
                <i class="bi bi-calendar-week me-1"></i> 
                Ubah status kehadiran karyawan
            </small>
        </div>
        <div>
            <a href="{{ route('shift-employees.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex align-items-center">
                <i class="bi bi-person-badge text-warning me-2"></i>
                <h6 class="mb-0 fw-semibold">Form Edit Shift</h6>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('shift-employees.update', $shiftEmployee->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-person me-1"></i> Karyawan
                        </label>
                        <input type="text" class="form-control" value="{{ $shiftEmployee->user->name }}" readonly disabled>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-calendar3 me-1"></i> Tanggal
                        </label>
                        <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($shiftEmployee->tanggal)->translatedFormat('l, d M Y') }}" readonly disabled>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-clock me-1"></i> Shift
                        </label>
                        <input type="text" class="form-control" value="{{ $shiftEmployee->shift->name }}" readonly disabled>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-flag me-1"></i> Status Kehadiran
                        </label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="hadir" {{ $shiftEmployee->status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="izin" {{ $shiftEmployee->status == 'izin' ? 'selected' : '' }}>Izin</option>
                            <option value="sakit" {{ $shiftEmployee->status == 'sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="alpha" {{ $shiftEmployee->status == 'alpha' ? 'selected' : '' }}>Alpha</option>
                        </select>
                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-12">
                        <hr>
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('shift-employees.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save me-1"></i> Update Status
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection