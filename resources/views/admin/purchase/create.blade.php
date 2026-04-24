@extends('template.layout')

@section('title', 'Tambah Pembelian')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 fw-bold">Tambah Pembelian</h4>
            <p class="text-muted mb-0">Kelola daftar pesanan pembelian barang</p>
        </div>
        <div>
            <a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('purchases.store') }}" method="POST">
        @csrf
        <input type="hidden" name="total_amount" id="total_amount">

        <!-- Items Card -->
        <div class="card mb-4">
            <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center border-0">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-cart-plus me-2 text-primary"></i>Daftar Barang
                </h5>
                <button type="button" class="btn btn-primary btn-sm" onclick="addPurchase()">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Barang
                </button>
            </div>
            
            <div class="card-body">
                <div class="mb-3">
                    <label for="" class="form-label fw-semibold">Nama supplier</label>
                    <select name="supplier_id" id="supplier_id" class="form-select">
                        <option value="">-- Pilih supplier --</option>
                        @foreach ($suppliers as $item)
                            <option value="{{$item->id}}">{{$item->nama_perusahaan}}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Table Header (visible on md and up) -->
                <div class="d-none d-md-flex row fw-semibold text-muted mb-2 pb-2 border-bottom">
                    <div class="col-md-4">Nama Barang</div>
                    <div class="col-md-2">Satuan</div>
                    <div class="col-md-2">Jumlah</div>
                    <div class="col-md-2">Harga Satuan</div>
                    <div class="col-md-2">Aksi</div>
                </div>

                <!-- Dynamic Items Wrapper -->
                <div id="purchase-wrapper">
                    <div class="row item-card mb-3 pb-2 border-bottom pb-3">
                        <div class="col-12 col-md-4 mb-2 mb-md-0">
                            <label class="d-md-none fw-semibold text-muted small">Nama Barang</label>
                            <select name="items[0][product_id]" class="form-select product">
                                <option value="">-- Pilih Barang --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->nama_barang }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-2 mb-2 mb-md-0">
                            <label class="d-md-none fw-semibold text-muted small">Satuan</label>
                            <select name="items[0][product_unit_id]" class="form-select unit">
                                <option value="">-- Pilih satuan --</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-2 mb-2 mb-md-0">
                            <label class="d-md-none fw-semibold text-muted small">Jumlah</label>
                            <input type="text" name="items[0][qty]" class="form-control qty" placeholder="0" oninput="calculateTotal()">
                        </div>
                        <div class="col-6 col-md-2 mb-2 mb-md-0">
                            <label class="d-md-none fw-semibold text-muted small">Harga Satuan</label>
                            <input type="text" name="items[0][price]" class="form-control price" placeholder="0" oninput="calculateTotal()">
                        </div>
                        <div class="col-12 col-md-2 mt-2 mt-md-0">
                            <label class="d-md-none fw-semibold text-muted small invisible">Aksi</label>
                            <div>
                                <button type="button" onclick="removePurchase(this)" class="btn btn-sm btn-outline-danger w-100" disabled>
                                    <i class="bi bi-trash3 me-1"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Summary Card -->
        <div class="card shadow-sm border-0">
            <div class="card-body py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <small class="text-muted text-uppercase small fw-semibold">Total Pembelian</small>
                        <h4 id="total_amount_display" class="mb-0 fw-bold text-success">
                            Rp 0
                        </h4>
                    </div>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-2"></i> Simpan Pembelian
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const products = @json($products);

    // Event listener for product selection (change units)
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('product')) {
            const productId = e.target.value;
            const row = e.target.closest('.item-card');
            const unitSelect = row.querySelector('.unit');

            unitSelect.innerHTML = '<option value="">-- Pilih satuan --</option>';
            const product = products.find(p => p.id == productId);

            if (product && product.units) {
                product.units.forEach(u => {
                    unitSelect.innerHTML += `<option value="${u.id}">${u.unit.name}</option>`;
                });
            }
        }
    });

    function formatRupiah(number) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
    }

    let index = 1;

    function addPurchase() {
        document.getElementById('purchase-wrapper').insertAdjacentHTML('beforeend', `
            <div class="row item-card mb-3 pb-2 border-bottom pb-3">
                <div class="col-12 col-md-4 mb-2 mb-md-0">
                    <label class="d-md-none fw-semibold text-muted small">Nama Barang</label>
                    <select name="items[${index}][product_id]" class="form-select product">
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->nama_barang }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2 mb-2 mb-md-0">
                    <label class="d-md-none fw-semibold text-muted small">Satuan</label>
                    <select name="items[${index}][product_unit_id]" class="form-select unit">
                        <option value="">-- Pilih satuan --</option>
                    </select>
                </div>
                <div class="col-6 col-md-2 mb-2 mb-md-0">
                    <label class="d-md-none fw-semibold text-muted small">Jumlah</label>
                    <input type="text" name="items[${index}][qty]" class="form-control qty" placeholder="0" oninput="calculateTotal()">
                </div>
                <div class="col-6 col-md-2 mb-2 mb-md-0">
                    <label class="d-md-none fw-semibold text-muted small">Harga Satuan</label>
                    <input type="text" name="items[${index}][price]" class="form-control price" placeholder="0" oninput="calculateTotal()">
                </div>
                <div class="col-12 col-md-2 mt-2 mt-md-0">
                    <label class="d-md-none fw-semibold text-muted small invisible">Aksi</label>
                    <div>
                        <button type="button" onclick="removePurchase(this)" class="btn btn-sm btn-outline-danger w-100">
                            <i class="bi bi-trash3 me-1"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        `);
        index++;
    }

    function removePurchase(button) {
        const row = button.closest('.item-card');
        if (row && document.querySelectorAll('.item-card').length > 1) {
            row.remove();
            calculateTotal();
        } else {
            // Optional: show a small toast/alert that at least one item is required
            alert('Minimal satu item barang harus diisi.');
        }
    }

    function calculateTotal() {
        let total = 0;

        document.querySelectorAll('.item-card').forEach(row => {
            let qty = parseFloat(row.querySelector('.qty').value) || 0;
            let price = parseFloat(row.querySelector('.price').value) || 0;
            total += qty * price;
        });

        document.getElementById('total_amount').value = total;
        document.getElementById('total_amount_display').innerHTML = formatRupiah(total);
    }
</script>
@endsection