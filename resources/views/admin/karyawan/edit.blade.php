@extends('template.layout')

@section('title', 'Edit Karyawan')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-pencil-square me-2 text-warning"></i>
                Edit Karyawan
            </h4>
            <small class="text-muted">
                <i class="bi bi-info-circle me-1"></i> 
                Perbarui data karyawan yang sudah ada
            </small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('karyawan.detail', $karyawan->id) }}" class="btn btn-info">
                <i class="bi bi-eye me-2"></i> Detail
            </a>
            <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>

    {{-- FORM EDIT --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex align-items-center">
                <i class="bi bi-person-gear text-warning me-2 fs-5"></i>
                <span class="fw-semibold">Form Edit Data Karyawan</span>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('karyawan.update', $karyawan->id) }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- KOLOM KIRI - FOTO --}}
                    <div class="col-md-3 text-center">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Foto Karyawan</label>
                            <div class="text-center mb-3">
                                @if($karyawan->foto)
                                    <img id="fotoPreview" 
                                         src="{{ asset('storage/' . $karyawan->foto) }}" 
                                         class="rounded-circle img-thumbnail mb-2"
                                         style="width: 180px; height: 180px; object-fit: cover;">
                                @else
                                    <img id="fotoPreview" 
                                         src="{{ asset('default-avatar.png') }}" 
                                         class="rounded-circle img-thumbnail mb-2"
                                         style="width: 180px; height: 180px; object-fit: cover;">
                                @endif
                                
                                <input type="file" 
                                       class="form-control @error('foto') is-invalid @enderror mt-2" 
                                       name="foto" 
                                       id="foto"
                                       accept="image/*">
                                <small class="text-muted d-block mt-1">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Format: JPG, PNG (Max 2MB)
                                </small>
                                @if($karyawan->foto)
                                    <small class="text-danger d-block mt-1">
                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                        Kosongkan jika tidak ingin mengganti foto
                                    </small>
                                @endif
                                @error('foto')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- STATUS AKUN --}}
                        <div class="alert {{ $karyawan->user_id ? 'alert-success' : 'alert-secondary' }} mt-3">
                            <i class="bi {{ $karyawan->user_id ? 'bi-check-circle' : 'bi-x-circle' }} me-2"></i>
                            {{ $karyawan->user_id ? 'Memiliki Akun User' : 'Belum Memiliki Akun User' }}
                        </div>
                    </div>

                    {{-- KOLOM KANAN - DATA DIRI --}}
                    <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-person me-1 text-danger"></i> Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('nama') is-invalid @enderror" 
                                       name="nama" 
                                       value="{{ old('nama', $karyawan->nama) }}"
                                       placeholder="Masukkan nama lengkap">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-briefcase me-1 text-danger"></i> Posisi <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('position_id') is-invalid @enderror" name="position_id">
                                    <option value="">Pilih Posisi</option>
                                    @foreach($positions as $position)
                                        <option value="{{ $position->id }}" 
                                            {{ old('position_id', $karyawan->position_id) == $position->id ? 'selected' : '' }}>
                                            {{ $position->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('position_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-calendar me-1 text-danger"></i> Tanggal Lahir
                                </label>
                                <input type="date" 
                                       class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                                       name="tanggal_lahir" 
                                       value="{{ old('tanggal_lahir', $karyawan->tanggal_lahir) }}">
                                @error('tanggal_lahir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-gender-ambiguous me-1 text-danger"></i> Jenis Kelamin
                                </label>
                                <select class="form-select @error('jenis_kelamin') is-invalid @enderror" name="jenis_kelamin">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" {{ old('jenis_kelamin', $karyawan->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin', $karyawan->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-envelope me-1 text-danger"></i> Email
                                </label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       name="email" 
                                       value="{{ old('email', $karyawan->email) }}"
                                       placeholder="karyawan@email.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-telephone me-1 text-danger"></i> No. HP
                                </label>
                                <input type="text" 
                                       class="form-control @error('hp') is-invalid @enderror" 
                                       name="hp" 
                                       value="{{ old('hp', $karyawan->hp) }}"
                                       placeholder="08123456789">
                                @error('hp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-geo-alt me-1 text-danger"></i> Alamat
                                </label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                          name="alamat" 
                                          rows="3"
                                          placeholder="Masukkan alamat lengkap">{{ old('alamat', $karyawan->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        @if(!$karyawan->user_id)
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-info border-0">
                                    <strong>Buat Akun User?</strong><br>
                                    <small>Centang untuk membuat akun login karyawan ini</small>
                                </div>

                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="create_user_account" name="create_user_account">
                                    <label class="form-check-label fw-semibold">
                                        Buat Akun User
                                    </label>
                                </div>

                                <div id="userAccountFields" style="display:none;">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Username</label>
                                            <input type="text" name="username" class="form-control">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Password</label>
                                            <input type="password" name="password" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- OPSI UPDATE PASSWORD (jika punya akun) --}}
                        @if($karyawan->user_id)
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-warning border-0">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-shield-lock fs-4 me-3"></i>
                                        <div>
                                            <strong>Reset Password Akun User</strong><br>
                                            <small>Isi password di bawah jika ingin merubah password akun user</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-key me-1"></i> Password Baru
                                    </label>
                                    <input type="password" 
                                           class="form-control" 
                                           name="password" 
                                           placeholder="Kosongkan jika tidak ingin mengganti password">
                                    <small class="text-muted">Minimal 6 karakter</small>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- BUTTON SUBMIT --}}
                <hr>
                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-2"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Preview foto sebelum upload
    document.getElementById('foto').addEventListener('change', function(e) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('fotoPreview').src = e.target.result;
        }
        reader.readAsDataURL(e.target.files[0]);
    });

    document.addEventListener('DOMContentLoaded', function() {
        const checkbox = document.getElementById('create_user_account');
        const fields = document.getElementById('userAccountFields');

        if (checkbox) {
            checkbox.addEventListener('change', function() {
                fields.style.display = this.checked ? 'block' : 'none';
            });
        }
    });
</script>
@endpush

@endsection