@extends('template.layout')

@section('title', 'Tambah Penjualan')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-cart-plus me-2 text-success"></i>
                Transaksi Penjualan
            </h4>
            <small class="text-muted">
                <i class="bi bi-info-circle me-1"></i> 
                Isi form berikut untuk melakukan transaksi penjualan
            </small>
        </div>
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
        @csrf
        
        {{-- LIST ITEM --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-bag-check me-2 text-success"></i>
                        <span class="fw-semibold">Daftar Produk</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-primary" onclick="addSales()">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Item
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div id="sale-wrapper">
                    {{-- ITEM PERTAMA --}}
                    <div class="row g-3 align-items-end item-card mb-3 pb-3 border-bottom">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Produk <span class="text-danger">*</span></label>
                            <select name="items[0][product_id]" class="form-select product" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->nama_barang }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Tarif / Unit</label>
                            <select class="form-select price-select">
                                <option value="">-- Pilih --</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold small">Harga</label>
                            <input type="hidden" name="items[0][price]" class="price">
                            <input type="text" class="form-control price_display text-end bg-light" readonly placeholder="0">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold small">Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="items[0][qty]" class="form-control qty text-end" value="1" oninput="calculateTotal()">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold small">&nbsp;</label>
                            <button type="button" class="btn btn-danger w-100" onclick="removeSales(this)" style="display: none;">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </div>

                        <input type="hidden" name="items[0][product_price_id]" class="product_price_id">
                        <input type="hidden" name="items[0][product_unit_id]" class="product_unit_id">
                    </div>
                </div>
            </div>
        </div>

        {{-- RINGKASAN PEMBAYARAN --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <i class="bi bi-calculator-fill me-2 text-success"></i>
                <span class="fw-semibold">Ringkasan Pembayaran</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 offset-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="50%"><strong>Total Belanja</strong></td>
                                <td class="text-end">
                                    <h3 id="total_amount_display" class="fw-bold text-success mb-0">Rp 0</h3>
                                    <input type="hidden" name="total_amount" id="total_amount">
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Metode Pembayaran</strong></td>
                                <td class="text-end">
                                    <select name="payment_method" class="form-select" style="width: 200px; margin-left: auto;" required>
                                        <option value="cash">💵 Tunai (Cash)</option>
                                        <option value="transfer">🏦 Transfer Bank</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Jumlah Bayar</strong></td>
                                <td class="text-end">
                                    <div class="input-group" style="width: 300px; margin-left: auto;">
                                        <span class="input-group-text">Rp</span>
                                        <input type="text" id="paid" 
                                               oninput="calculatePayment()" 
                                               class="form-control text-end" 
                                               placeholder="0">
                                    </div>
                                    <input type="hidden" name="paid_amount" id="paid_amount">
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Kembalian</strong></td>
                                <td class="text-end">
                                    <div class="input-group" style="width: 300px; margin-left: auto;">
                                        <span class="input-group-text">Rp</span>
                                        <input type="text" id="change" 
                                               readonly 
                                               class="form-control text-end text-success fw-bold" 
                                               value="0">
                                    </div>
                                    <input type="hidden" name="change_amount" id="change_amount">
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-2"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle me-2"></i> Proses Transaksi
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let products = @json($products);
    let index = 1;

    function formatRupiah(number) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
    }

    function addSales() {
        const wrapper = document.getElementById('sale-wrapper');
        const newRow = document.createElement('div');
        newRow.className = 'row g-3 align-items-end item-card mb-3 pb-3 border-bottom';
        newRow.innerHTML = `
            <div class="col-md-3">
                <select name="items[${index}][product_id]" class="form-select product" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->nama_barang }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <select class="form-select price-select">
                    <option value="">-- Pilih --</option>
                </select>
            </div>

            <div class="col-md-2">
                <input type="hidden" name="items[${index}][price]" class="price">
                <input type="text" class="form-control price_display text-end bg-light" readonly placeholder="0">
            </div>

            <div class="col-md-2">
                <input type="number" name="items[${index}][qty]" class="form-control qty text-end" value="1" oninput="calculateTotal()">
            </div>

            <div class="col-md-2">
                <button type="button" class="btn btn-danger w-100" onclick="removeSales(this)">
                    <i class="bi bi-trash me-1"></i> Hapus
                </button>
            </div>

            <input type="hidden" name="items[${index}][product_price_id]" class="product_price_id">
            <input type="hidden" name="items[${index}][product_unit_id]" class="product_unit_id">
        `;
        wrapper.appendChild(newRow);
        index++;
        
        // Sembunyikan tombol hapus pada item pertama jika ada item lain
        checkFirstItemDeleteButton();
    }

    function removeSales(button) {
        button.closest('.item-card').remove();
        calculateTotal();
        checkFirstItemDeleteButton();
    }

    function checkFirstItemDeleteButton() {
        const items = document.querySelectorAll('.item-card');
        const firstItemDeleteBtn = items[0]?.querySelector('.btn-danger');
        
        if (items.length > 1) {
            if (firstItemDeleteBtn) firstItemDeleteBtn.style.display = 'block';
        } else {
            if (firstItemDeleteBtn) firstItemDeleteBtn.style.display = 'none';
        }
    }

    // Event listener untuk product dan price select
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('product')) {
            const row = e.target.closest('.item-card');
            const priceSelect = row.querySelector('.price-select');
            priceSelect.innerHTML = '<option value="">-- Pilih --</option>';
            
            const product = products.find(p => p.id == e.target.value);
            if (!product) return;
            
            if (product.type === 'barang') {
                product.units.forEach(unit => {
                    priceSelect.innerHTML += `<option value="${unit.id}" data-price="${unit.price}" data-type="unit">${unit.unit.name}</option>`;
                });
            }
            
            if (product.type === 'jasa') {
                product.prices.forEach(price => {
                    priceSelect.innerHTML += `<option value="${price.id}" data-price="${price.price}" data-type="price">${price.name}</option>`;
                });
            }
        }
        
        if (e.target.classList.contains('price-select')) {
            const row = e.target.closest('.item-card');
            const selected = e.target.options[e.target.selectedIndex];
            const price = selected.getAttribute('data-price');
            const type = selected.getAttribute('data-type');
            const id = selected.value;
            
            row.querySelector('.price_display').value = formatRupiah(price);
            row.querySelector('.price').value = price || '';
            row.querySelector('.product_unit_id').value = '';
            row.querySelector('.product_price_id').value = '';
            
            if (type === 'unit') row.querySelector('.product_unit_id').value = id;
            if (type === 'price') row.querySelector('.product_price_id').value = id;
            
            calculateTotal();
        }
    });

    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.item-card').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty').value) || 0;
            const price = parseFloat(row.querySelector('.price').value) || 0;
            total += qty * price;
        });
        
        document.getElementById('total_amount').value = total;
        document.getElementById('total_amount_display').innerHTML = formatRupiah(total);
        calculatePayment();
    }

    function calculatePayment() {
        const paid = parseFloat(document.getElementById('paid').value.replace(/[^0-9]/g, '')) || 0;
        const total = parseFloat(document.getElementById('total_amount').value) || 0;
        const change = paid - total;
        
        document.getElementById('paid_amount').value = paid;
        
        if (change < 0) {
            document.getElementById('change').value = 'Kurang ' + formatRupiah(Math.abs(change));
            document.getElementById('change').classList.add('text-danger');
            document.getElementById('change').classList.remove('text-success');
            document.getElementById('change_amount').value = 0;
        } else {
            document.getElementById('change').value = formatRupiah(change);
            document.getElementById('change').classList.remove('text-danger');
            document.getElementById('change').classList.add('text-success');
            document.getElementById('change_amount').value = change;
        }
    }

    // Format input paid sebagai rupiah
    document.getElementById('paid').addEventListener('input', function(e) {
        let value = this.value.replace(/[^0-9]/g, '');
        if (value) {
            this.value = new Intl.NumberFormat('id-ID').format(value);
        } else {
            this.value = '';
        }
        calculatePayment();
    });

    // Validasi submit
    document.getElementById('saleForm').addEventListener('submit', function(e) {
        const paid = parseFloat(document.getElementById('paid_amount').value) || 0;
        const total = parseFloat(document.getElementById('total_amount').value) || 0;
        
        if (paid < total) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Pembayaran Kurang!',
                text: 'Jumlah uang yang dibayarkan belum mencukupi total belanja.',
                confirmButtonColor: '#d33'
            });
        }
    });

    // Inisialisasi tombol hapus pada item pertama
    checkFirstItemDeleteButton();
</script>
@endpush

@endsection