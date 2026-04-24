@extends('template.layout')

@section('title', 'Master Data Karyawan')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-people-fill me-2 text-primary"></i>
                Master Data Karyawan
            </h4>
            <small class="text-muted">
                <i class="bi bi-database me-1"></i> 
                Kelola data karyawan dan akun pengguna
            </small>
        </div>
        <a href="{{ route('karyawan.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle me-2"></i> Tambah Karyawan
        </a>
    </div>

    {{-- STATISTIK CARD --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 bg-primary bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Total Karyawan</small>
                            <h3 class="mb-0 fw-bold text-primary">{{ $karyawan->total() }}</h3>
                        </div>
                        <i class="bi bi-people fs-1 text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-success bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Dengan Akun User</small>
                            <h3 class="mb-0 fw-bold text-success">{{ $karyawan->whereNotNull('user_id')->count() }}</h3>
                        </div>
                        <i class="bi bi-person-check fs-1 text-success opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-info bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Jenis Posisi</small>
                            <h3 class="mb-0 fw-bold text-info">{{ $positions->count() }}</h3>
                        </div>
                        <i class="bi bi-briefcase fs-1 text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-warning bg-opacity-10 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Laki-laki / Perempuan</small>
                            <h5 class="mb-0 fw-bold text-dark">
                                {{ $karyawan->where('jenis_kelamin', 'L')->count() }} / {{ $karyawan->where('jenis_kelamin', 'P')->count() }}
                            </h5>
                        </div>
                        <i class="bi bi-gender-ambiguous fs-1 text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER SECTION --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex align-items-center">
                <i class="bi bi-funnel-fill text-primary me-2"></i>
                <h6 class="mb-0 fw-semibold">Filter Data</h6>
            </div>
        </div>
        <div class="card-body pt-0">
            <form method="GET" action="{{ route('karyawan.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-search me-1"></i> Pencarian
                    </label>
                    <input type="text" 
                           class="form-control" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Cari nama, email, atau no. HP...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-briefcase me-1"></i> Posisi
                    </label>
                    <select class="form-select" name="position_id">
                        <option value="">Semua Posisi</option>
                        @foreach($positions as $position)
                            <option value="{{ $position->id }}" 
                                {{ request('position_id') == $position->id ? 'selected' : '' }}>
                                {{ $position->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-gender-ambiguous me-1"></i> Jenis Kelamin
                    </label>
                    <select class="form-select" name="jenis_kelamin">
                        <option value="">Semua</option>
                        <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 w-100">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                        <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-repeat"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLE KARYAWAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <i class="bi bi-table me-2 text-primary"></i>
                    <span class="fw-semibold">Daftar Karyawan</span>
                </div>
                <div class="text-muted small">
                    <i class="bi bi-info-circle me-1"></i>
                    Menampilkan {{ $karyawan->firstItem() }} - {{ $karyawan->lastItem() }} dari {{ $karyawan->total() }} data
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="8%">Foto</th>
                            <th>Nama Karyawan</th>
                            <th>Posisi</th>
                            <th>Jenis Kelamin</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Akun User</th>
                            <th width="12%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($karyawan as $index => $item)
                        <tr>
                            <td class="text-center">{{ $karyawan->firstItem() + $index }}</td>
                            <td>
                                @if($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" 
                                         class="rounded-circle" 
                                         style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-secondary bg-opacity-25 d-flex align-items-center justify-content-center"
                                         style="width: 40px; height: 40px;">
                                        <i class="bi bi-person text-secondary"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="fw-semibold">{{ $item->nama }}</span>
                                <br>
                                <small class="text-muted">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('d/m/Y') : '-' }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                    <i class="bi bi-briefcase me-1"></i>
                                    {{ $item->position->name ?? '-' }}
                                </span>
                            </td>
                            <td>
                                @if($item->jenis_kelamin == 'L')
                                    <span class="badge bg-info bg-opacity-10 text-info">
                                        <i class="bi bi-gender-male"></i> Laki-laki
                                    </span>
                                @elseif($item->jenis_kelamin == 'P')
                                    <span class="badge bg-warning bg-opacity-10 text-warning">
                                        <i class="bi bi-gender-female"></i> Perempuan
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">-</span>
                                @endif
                            </td>
                            <td>{{ $item->email ?? '-' }}</td>
                            <td>{{ $item->hp ?? '-' }}</td>
                            <td>
                                @if($item->user_id)
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i> Aktif
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-x-circle me-1"></i> Tidak
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('karyawan.detail', $item->id) }}" 
                                       class="btn btn-sm btn-outline-info" 
                                       data-bs-toggle="tooltip" 
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('karyawan.edit', $item->id) }}" 
                                       class="btn btn-sm btn-outline-warning"
                                       data-bs-toggle="tooltip" 
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal{{ $item->id }}"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- MODAL DELETE --}}
                        <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Apakah Anda yakin ingin menghapus data karyawan <strong>{{ $item->nama }}</strong>?</p>
                                        <p class="text-muted small mb-0">Data yang dihapus tidak dapat dikembalikan.</p>
                                        @if($item->user_id)
                                            <p class="text-danger small mb-0 mt-2">
                                                <i class="bi bi-exclamation-triangle me-1"></i>
                                                Akun user yang terkait juga akan dihapus.
                                            </p>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form action="{{ route('karyawan.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <h5 class="mt-2">Tidak Ada Data Karyawan</h5>
                                <p class="text-muted">Coba ubah filter pencarian atau klik tombol "Tambah Karyawan"</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    @if(request('search') || request('position_id') || request('jenis_kelamin'))
                        <a href="{{ route('karyawan.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i> Hapus Filter
                        </a>
                    @endif
                </div>
                <div>
                    {{ $karyawan->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Aktifkan tooltip
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
@endpush

@endsection