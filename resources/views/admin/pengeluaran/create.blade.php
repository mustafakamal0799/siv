@extends('template.layout')

@section('title', 'Tambah Pengeluaran')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-plus-circle me-2 text-danger"></i>
                Tambah Pengeluaran
            </h4>
            <small class="text-muted">
                <i class="bi bi-wallet2 me-1"></i> 
                Catat pengeluaran baru
            </small>
        </div>
        <div>
            <a href="{{ route('pengeluaran.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>

    {{-- FORM --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex align-items-center">
                <i class="bi bi-file-text-fill text-danger me-2"></i>
                <h6 class="mb-0 fw-semibold">Form Pengeluaran</h6>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('pengeluaran.store') }}" method="POST">
                @csrf
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-cash-stack text-danger me-1"></i> Jumlah Pengeluaran
                            <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">Rp</span>
                            <input type="number" 
                                   name="amount" 
                                   class="form-control @error('amount') is-invalid @enderror" 
                                   placeholder="0"
                                   value="{{ old('amount') }}"
                                   required>
                        </div>
                        @error('amount')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-tag text-danger me-1"></i> Kategori
                            <span class="text-danger">*</span>
                        </label>
                        <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                            <option value="">Pilih Kategori</option>
                            <option value="operational" {{ old('category') == 'operational' ? 'selected' : '' }}>Operasional</option>
                            <option value="listrik" {{ old('category') == 'listrik' ? 'selected' : '' }}>Listrik</option>
                            <option value="pdam" {{ old('category') == 'pdam' ? 'selected' : '' }}>PDAM</option>
                            <option value="sewa" {{ old('category') == 'sewa' ? 'selected' : '' }}>Sewa</option>
                        </select>
                        @error('category')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-file-text text-danger me-1"></i> Deskripsi
                        </label>
                        <textarea name="description" 
                                  class="form-control @error('description') is-invalid @enderror" 
                                  rows="4"
                                  placeholder="Contoh: Beli ATK, Bayar Listrik bulan Januari, dll.">{{ old('description') }}</textarea>
                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <small class="text-muted">Deskripsi opsional, tapi disarankan untuk diisi</small>
                    </div>

                    <div class="col-12">
                        <hr>
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('pengeluaran.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-save me-1"></i> Simpan Pengeluaran
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection