@extends('template.layout')

@section('title', 'Retur Pembelian')

@section('content')
<div class="container-fluid px-4">

    <h4 class="mb-4">
        <i class="bi bi-arrow-return-left me-2 text-danger"></i>
        Retur Pembelian
    </h4>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            {{-- INFO --}}
            <div class="mb-3">
                <strong>Invoice:</strong> {{ $purchase->invoice_number }}
                <br>
                <strong>Tanggal:</strong> {{ $purchase->created_at->format('d M Y') }}
            </div>

            <form action="{{ route('purchase-return.store') }}" method="POST">
                @csrf

                <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">

                {{-- TABLE --}}
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Qty Beli</th>
                                <th>Sisa</th>
                                <th>Harga</th>
                                <th>Qty Retur</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchase->items as $i => $item)
                            <tr>
                                <td>{{ $item->product->nama_barang }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->qty_sisa ?? $item->quantity }}</td>
                                <td>{{ number_format($item->price) }}</td>

                                <td>
                                    <input type="number"
                                           name="items[{{ $i }}][qty_return]"
                                           class="form-control qty-return"
                                           min="0"
                                           max="{{ $item->qty_sisa ?? $item->quantity }}"
                                           value="0">

                                    <input type="hidden" name="items[{{ $i }}][product_id]" value="{{ $item->product_id }}">
                                    <input type="hidden" name="items[{{ $i }}][qty_beli]" value="{{ $item->qty_sisa ?? $item->quantity }}">
                                    <input type="hidden" name="items[{{ $i }}][price]" value="{{ $item->price }}">
                                    <input type="hidden" name="items[{{ $i }}][product_unit_id]" value="{{ $item->product_unit_id }}">
                                </td>

                                <td>
                                    <span class="subtotal">0</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- TOTAL --}}
                <div class="text-end mb-3">
                    <h5>Total Retur: <span id="totalRetur">0</span></h5>
                </div>

                {{-- REFUND --}}
                <div class="form-check mb-3">
                    <input type="checkbox" name="refund" value="1" class="form-check-input" id="refund">
                    <label class="form-check-label" for="refund">
                        Refund (uang dikembalikan)
                    </label>
                </div>

                {{-- BUTTON --}}
                <div class="text-end">
                    <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-danger">
                        Simpan Retur
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    const inputs = document.querySelectorAll('.qty-return');
    const totalEl = document.getElementById('totalRetur');

    function format(number) {
        return new Intl.NumberFormat('id-ID').format(number);
    }

    function calculate() {
        let total = 0;

        inputs.forEach(input => {
            const row = input.closest('tr');
            const price = parseFloat(row.querySelector('input[name*="[price]"]').value);
            const max = parseInt(input.getAttribute('max'));
            let qty = parseInt(input.value) || 0;

            if (qty > max) {
                qty = max;
                input.value = max;
            }

            const subtotal = qty * price;

            row.querySelector('.subtotal').innerText = format(subtotal);

            total += subtotal;
        });

        totalEl.innerText = format(total);
    }

    inputs.forEach(input => {
        input.addEventListener('input', calculate);
    });

});
</script>
@endpush

@endsection