@extends('template.layout')

@section('title', 'Pendapatan')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-wallet2 me-2 text-success"></i>
                Pendapatan
            </h4>
            <small class="text-muted">
                <i class="bi bi-calendar3 me-1"></i> 
                Kelola semua pendapatan toko
            </small>
        </div>
        <div>
            <a href="{{ route('pendapatan.create') }}" class="btn btn-success shadow-sm">
                <i class="bi bi-plus-lg me-2"></i> Tambah Pendapatan
            </a>
        </div>
    </div>

    {{-- RINGKASAN CARD --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-success bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Total Pendapatan</small>
                            <h3 class="mb-0 fw-bold text-success">
                                Rp {{ number_format($cashIncome->sum('amount'), 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Semua kategori</small>
                        </div>
                        <i class="bi bi-cash-stack fs-1 text-success opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-primary bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Modal</small>
                            <h3 class="mb-0 fw-bold text-primary">
                                Rp {{ number_format($cashIncome->where('category', 'modal')->sum('amount'), 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Modal usaha</small>
                        </div>
                        <i class="bi bi-building fs-1 text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-warning bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Bonus & Komisi</small>
                            <h3 class="mb-0 fw-bold text-warning">
                                Rp {{ number_format($cashIncome->whereIn('category', ['bonus', 'komisi'])->sum('amount'), 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Bonus & komisi</small>
                        </div>
                        <i class="bi bi-gift fs-1 text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-info bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Pendapatan Lainnya</small>
                            <h3 class="mb-0 fw-bold text-info">
                                Rp {{ number_format($cashIncome->where('category', 'pendapatan_lainnya')->sum('amount'), 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Lain-lain</small>
                        </div>
                        <i class="bi bi-currency-exchange fs-1 text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL PENDAPATAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center">
                    <i class="bi bi-table text-success me-2"></i>
                    <h6 class="mb-0 fw-semibold">Data Pendapatan</h6>
                </div>
                <div class="d-flex gap-2">
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari pendapatan...">
                    </div>
                    <select id="categoryFilter" class="form-select form-select-sm" style="width: 180px;">
                        <option value="all">Semua Kategori</option>
                        <option value="modal">Modal</option>
                        <option value="bonus">Bonus</option>
                        <option value="komisi">Komisi</option>
                        <option value="pendapatan_lainnya">Pendapatan Lainnya</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="pendapatanTable">
                    <thead class="table-light">
                        <tr class="text-nowrap">
                            <th class="ps-3" width="5%">
                                <i class="bi bi-hash me-1"></i> No
                            </th>
                            <th width="20%">
                                <i class="bi bi-calendar3 me-1"></i> Tanggal
                            </th>
                            <th width="20%">
                                <i class="bi bi-cash-stack me-1"></i> Jumlah
                            </th>
                            <th width="15%">
                                <i class="bi bi-tag me-1"></i> Kategori
                            </th>
                            <th width="30%">
                                <i class="bi bi-file-text me-1"></i> Deskripsi
                            </th>
                            <th width="10%" class="text-center pe-3">
                                <i class="bi bi-printer me-1"></i> Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cashIncome as $i => $income)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $i + 1 }}</td>
                            <td class="text-nowrap">
                                <span class="fw-semibold">
                                    {{ $income->created_at->translatedFormat('d M Y') }}
                                </span>
                                <br>
                                <small class="text-muted">
                                    {{ $income->created_at->translatedFormat('H:i') }}
                                </small>
                            </td>
                            <td>
                                <span class="fw-bold text-success">
                                    Rp {{ number_format($income->amount, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $categoryIcon = [
                                        'modal' => 'bi-building',
                                        'bonus' => 'bi-gift',
                                        'komisi' => 'bi-people',
                                        'pendapatan_lainnya' => 'bi-currency-exchange'
                                    ][$income->category] ?? 'bi-tag';
                                    
                                    $categoryColor = [
                                        'modal' => 'primary',
                                        'bonus' => 'warning',
                                        'komisi' => 'info',
                                        'pendapatan_lainnya' => 'secondary'
                                    ][$income->category] ?? 'secondary';
                                    
                                    $categoryName = [
                                        'modal' => 'Modal',
                                        'bonus' => 'Bonus',
                                        'komisi' => 'Komisi',
                                        'pendapatan_lainnya' => 'Pendapatan Lainnya'
                                    ][$income->category] ?? ucfirst($income->category);
                                @endphp
                                <span class="badge bg-{{ $categoryColor }} bg-opacity-10 text-{{ $categoryColor }} px-3 py-2">
                                    <i class="{{ $categoryIcon }} me-1"></i>
                                    {{ $categoryName }}
                                </span>
                            </td>
                            <td>
                                {{ $income->description ?: '-' }}
                                @if(strlen($income->description) > 50)
                                    <span class="text-muted">...</span>
                                @endif
                            </td>
                            <td class="text-center pe-3">
                                <a href="{{ route('pendapatan.print', $income->id) }}" 
                                   class="btn btn-sm btn-outline-success" 
                                   target="_blank"
                                   title="Cetak">
                                    <i class="bi bi-printer me-1"></i> Cetak
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <h5 class="mt-2 text-muted">Tidak Ada Data</h5>
                                <small class="text-muted">Belum ada pendapatan yang tercatat</small>
                                <div class="mt-3">
                                    <a href="{{ route('pendapatan.create') }}" class="btn btn-sm btn-success">
                                        <i class="bi bi-plus-lg me-1"></i> Tambah Pendapatan
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        {{-- FOOTER --}}
        @if($cashIncome->count() > 0)
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <small class="text-muted">
                        <i class="bi bi-database me-1"></i>
                        Menampilkan <span class="fw-semibold" id="totalDisplay">{{ $cashIncome->count() }}</span> pendapatan
                    </small>
                </div>
                <div>
                    <small class="text-muted">
                        <i class="bi bi-cash-stack text-success me-1"></i>
                        Total: <span class="fw-semibold">Rp {{ number_format($cashIncome->sum('amount'), 0, ',', '.') }}</span>
                    </small>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- SCRIPT SEARCH & FILTER --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const table = document.getElementById('pendapatanTable');
        const tbody = table.querySelector('tbody');
        const rows = tbody.querySelectorAll('tr:not(.empty-row)');
        const totalDisplay = document.getElementById('totalDisplay');

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const category = categoryFilter.value;
            let visibleCount = 0;

            rows.forEach(row => {
                // Skip if it's empty row
                if (row.querySelector('td[colspan]')) return;
                
                const tanggal = row.cells[1]?.innerText.toLowerCase() || '';
                const jumlah = row.cells[2]?.innerText.toLowerCase() || '';
                const kategori = row.cells[3]?.innerText.toLowerCase() || '';
                const deskripsi = row.cells[4]?.innerText.toLowerCase() || '';
                
                const matchesSearch = searchTerm === '' || 
                    tanggal.includes(searchTerm) || 
                    jumlah.includes(searchTerm) || 
                    kategori.includes(searchTerm) || 
                    deskripsi.includes(searchTerm);
                
                let matchesCategory = category === 'all';
                if (!matchesCategory) {
                    const categoryText = row.cells[3]?.innerText.toLowerCase() || '';
                    matchesCategory = categoryText.includes(category);
                }
                
                if (matchesSearch && matchesCategory) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Update total display
            if (totalDisplay) {
                totalDisplay.textContent = visibleCount;
            }
            
            // Show empty message if no results
            let emptyRow = tbody.querySelector('.no-results-row');
            if (visibleCount === 0 && rows.length > 0) {
                if (!emptyRow) {
                    emptyRow = document.createElement('tr');
                    emptyRow.className = 'no-results-row';
                    emptyRow.innerHTML = `
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-search fs-1 text-muted"></i>
                            <h5 class="mt-2 text-muted">Tidak Ada Hasil</h5>
                            <small class="text-muted">Tidak ditemukan pendapatan yang sesuai</small>
                        </td>
                    `;
                    tbody.appendChild(emptyRow);
                }
            } else if (emptyRow) {
                emptyRow.remove();
            }
        }
        
        searchInput.addEventListener('keyup', filterTable);
        categoryFilter.addEventListener('change', filterTable);
    });
</script>
@endsection