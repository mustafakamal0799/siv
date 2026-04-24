@extends('template.layout')

@section('title', 'Pengeluaran')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-wallet2 me-2 text-danger"></i>
                Pengeluaran
            </h4>
            <small class="text-muted">
                <i class="bi bi-calendar3 me-1"></i> 
                Kelola semua pengeluaran toko
            </small>
        </div>
        <div>
            <a href="{{ route('pengeluaran.create') }}" class="btn btn-danger shadow-sm">
                <i class="bi bi-plus-lg me-2"></i> Tambah Pengeluaran
            </a>
        </div>
    </div>

    {{-- RINGKASAN CARD --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-danger bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Total Pengeluaran</small>
                            <h3 class="mb-0 fw-bold text-danger">
                                Rp {{ number_format($cashExpense->sum('amount'), 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Semua kategori</small>
                        </div>
                        <i class="bi bi-cash-stack fs-1 text-danger opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-warning bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Operasional</small>
                            <h3 class="mb-0 fw-bold text-warning">
                                Rp {{ number_format($cashExpense->where('category', 'operational')->sum('amount'), 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Biaya sehari-hari</small>
                        </div>
                        <i class="bi bi-gear fs-1 text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-info bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Listrik & PDAM</small>
                            <h3 class="mb-0 fw-bold text-info">
                                Rp {{ number_format($cashExpense->whereIn('category', ['listrik', 'pdam'])->sum('amount'), 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Utilitas</small>
                        </div>
                        <i class="bi bi-lightbulb fs-1 text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 bg-success bg-opacity-10 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted text-uppercase">Sewa</small>
                            <h3 class="mb-0 fw-bold text-success">
                                Rp {{ number_format($cashExpense->where('category', 'sewa')->sum('amount'), 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Biaya sewa tempat</small>
                        </div>
                        <i class="bi bi-building fs-1 text-success opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL PENGELUARAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center">
                    <i class="bi bi-table text-danger me-2"></i>
                    <h6 class="mb-0 fw-semibold">Data Pengeluaran</h6>
                </div>
                <div class="d-flex gap-2">
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari pengeluaran...">
                    </div>
                    <select id="categoryFilter" class="form-select form-select-sm" style="width: 150px;">
                        <option value="all">Semua Kategori</option>
                        <option value="operational">Operasional</option>
                        <option value="listrik">Listrik</option>
                        <option value="pdam">PDAM</option>
                        <option value="sewa">Sewa</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="pengeluaranTable">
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
                        @forelse ($cashExpense as $i => $expense)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $i + 1 }}</td>
                            <td class="text-nowrap">
                                <span class="fw-semibold">
                                    {{ $expense->created_at->translatedFormat('d M Y') }}
                                </span>
                                <br>
                                <small class="text-muted">
                                    {{ $expense->created_at->translatedFormat('H:i') }}
                                </small>
                            </td>
                            <td>
                                <span class="fw-bold text-danger">
                                    Rp {{ number_format($expense->amount, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $categoryIcon = [
                                        'operational' => 'bi-gear',
                                        'listrik' => 'bi-lightbulb',
                                        'pdam' => 'bi-droplet',
                                        'sewa' => 'bi-building'
                                    ][$expense->category] ?? 'bi-tag';
                                    
                                    $categoryColor = [
                                        'operational' => 'warning',
                                        'listrik' => 'info',
                                        'pdam' => 'primary',
                                        'sewa' => 'success'
                                    ][$expense->category] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $categoryColor }} bg-opacity-10 text-{{ $categoryColor }} px-3 py-2">
                                    <i class="{{ $categoryIcon }} me-1"></i>
                                    {{ ucfirst($expense->category) }}
                                </span>
                            </td>
                            <td>
                                {{ $expense->description ?: '-' }}
                                @if(strlen($expense->description) > 50)
                                    <span class="text-muted">...</span>
                                @endif
                            </td>
                            <td class="text-center pe-3">
                                <a href="{{ route('pengeluaran.print', $expense->id) }}" 
                                   class="btn btn-sm btn-outline-info" 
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
                                <small class="text-muted">Belum ada pengeluaran yang tercatat</small>
                                <div class="mt-3">
                                    <a href="{{ route('pengeluaran.create') }}" class="btn btn-sm btn-danger">
                                        <i class="bi bi-plus-lg me-1"></i> Tambah Pengeluaran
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
        @if($cashExpense->count() > 0)
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <small class="text-muted">
                        <i class="bi bi-database me-1"></i>
                        Menampilkan <span class="fw-semibold" id="totalDisplay">{{ $cashExpense->count() }}</span> pengeluaran
                    </small>
                </div>
                <div>
                    <small class="text-muted">
                        <i class="bi bi-cash-stack text-danger me-1"></i>
                        Total: <span class="fw-semibold">Rp {{ number_format($cashExpense->sum('amount'), 0, ',', '.') }}</span>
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
        const table = document.getElementById('pengeluaranTable');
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
                            <small class="text-muted">Tidak ditemukan pengeluaran yang sesuai</small>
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