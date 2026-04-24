@extends('template.layout')

@section('title', 'Detail Karyawan')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-person-badge me-2 text-primary"></i>
                Detail Karyawan
            </h4>
            <small class="text-muted">
                <i class="bi bi-info-circle me-1"></i> 
                Informasi lengkap data karyawan
            </small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-2"></i> Edit
            </a>
            <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>

    {{-- DETAIL CARD --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row">
                {{-- FOTO --}}
                <div class="col-md-3 text-center border-end">
                    @if($karyawan->foto)
                        <img src="{{ asset('storage/' . $karyawan->foto) }}" 
                             class="rounded-circle img-thumbnail mb-3"
                             style="width: 200px; height: 200px; object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-secondary bg-opacity-25 d-flex align-items-center justify-content-center mx-auto mb-3"
                             style="width: 200px; height: 200px;">
                            <i class="bi bi-person fs-1 text-secondary"></i>
                        </div>
                    @endif
                    
                    <h5 class="mb-1">{{ $karyawan->nama }}</h5>
                    <span class="badge bg-primary mb-3">{{ $karyawan->position->name ?? '-' }}</span>
                    
                    @if($karyawan->user_id)
                        <div class="alert alert-success py-2">
                            <i class="bi bi-check-circle me-1"></i> Memiliki Akun User
                            <br>
                            <small>Username: {{ $karyawan->user->username ?? '-' }}</small>
                        </div>
                    @else
                        <div class="alert alert-secondary py-2">
                            <i class="bi bi-x-circle me-1"></i> Belum Memiliki Akun User
                        </div>
                    @endif
                </div>

                {{-- DATA DIRI --}}
                <div class="col-md-9">
                    <h5 class="mb-3">
                        <i class="bi bi-person-lines-fill me-2 text-primary"></i>
                        Data Diri
                    </h5>
                    <table class="table table-borderless">
                        <tr>
                            <td width="200"><strong>Nama Lengkap</strong></td>
                            <td>: {{ $karyawan->nama }}</td>
                        </tr>
                        <tr>
                            <td><strong>Posisi</strong></td>
                            <td>: {{ $karyawan->position->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Lahir</strong></td>
                            <td>: {{ $karyawan->tanggal_lahir ? \Carbon\Carbon::parse($karyawan->tanggal_lahir)->format('d F Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jenis Kelamin</strong></td>
                            <td>: {{ $karyawan->jenis_kelamin == 'L' ? 'Laki-laki' : ($karyawan->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email</strong></td>
                            <td>: {{ $karyawan->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>No. HP</strong></td>
                            <td>: {{ $karyawan->hp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Alamat</strong></td>
                            <td>: {{ $karyawan->alamat ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Dibuat</strong></td>
                            <td>: {{ $karyawan->created_at->format('d F Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Terakhir Diupdate</strong></td>
                            <td>: {{ $karyawan->updated_at->format('d F Y H:i:s') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection