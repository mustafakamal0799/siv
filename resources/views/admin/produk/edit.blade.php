@extends('template.layout')

@section('title', 'Update Produk')

@section('content')
<form action="/product-update/{{$products->id}}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="card p-4">
        <div>
            <h4>Informasi produk</h4>
        </div>
        <hr>
        <div class="row">
            <div class="col">
                <div class="input">
                    <label for="nama_barang" class="form-label" style="font-size:15px">Nama Produk</label>
                    <input type="text" name="nama_barang" id="nama_barang" class="form-control" value="{{$products->nama_barang}}">
                </div>
            </div>
            <div class="col">
                <div class="input">
                    <label for="foto_barang" class="form-label" style="font-size:15px">Foto Produk</label>
                    <input type="file" name="foto_barang" id="foto_barang" class="form-control" value="{{$products->foto_barang}}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="input mt-2">
                    <label for="type" class="form-label">Type</label>
                    <select name="type" id="type" class="form-select">
                        <option value="">-- Pilih type --</option>
                        <option value="barang" {{$products->type == 'barang' ? 'selected' : ''}}>Barang</option>
                        <option value="jasa" {{$products->type == 'jasa' ? 'selected' : ''}}>Jasa</option>
                    </select>
                </div>
            </div>
            <div class="col">
                <div class="input mt-2" id="unit" style="display: block">
                    <label for="unitIds" class="form-label">Satuan</label>
                    <select name="unitIds" id="unitIds" class="form-select">
                        <option value="">-- Pilih satuan --</option>
                        @foreach ($units as $unit)
                            <option value="{{$unit->id}}" {{$products->unit_id == $unit->id ? 'selected' : ''}}>{{$unit->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
            
    <div class="mt-2" id="section-barang" style="display: none">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5>Harga satuan</h5>
                <button type="button" onclick="addUnit()" class="btn btn-sm btn-primary mb-2">Tambah</button>
            </div>
            <hr class="mt-2">
            <div id="wrapper-barang">
                @foreach ($products->units as $unit)
                <div class="row unit-item mb-2">
                    <div class="col-md-3">
                        <select name="unit_id[]" class="form-select">
                            <option value="">-- Pilih satuan --</option>
                            @foreach ($units as $u)
                                <option value="{{$u->id}}" {{$unit->unit_id == $u->id ? 'selected' : ''}}>
                                    {{$u->name}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <input type="number" name="conversi[]" 
                            value="{{$unit->conversi}}" 
                            class="form-control" placeholder="Konversi">
                    </div>

                    <div class="col-md-3">
                        <input type="text" name="price[]" 
                            value="{{$unit->price}}" 
                            class="form-control" placeholder="Harga">
                    </div>

                    <div class="col-md-1">
                        <button type="button" onclick="removeUnit(this)" 
                            class="btn btn-sm btn-danger w-100">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-2" id="section-jasa" style="display: none">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5>Harga</h5>
                <button type="button" onclick="addPrice()" class="btn btn-sm btn-primary mb-2">Tambah</button>
            </div>
            <hr class="mt-2">
            <div id="wrapper-jasa">
                @foreach ($products->prices as $price)
                <div class="row price-item mb-2">
                    <div class="col-md-3">
                        <input type="text" name="name[]" 
                            value="{{$price->name}}" 
                            class="form-control" placeholder="Nama">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="service_price[]" 
                            value="{{$price->price}}" 
                            class="form-control" placeholder="Harga">
                    </div>
                    <div class="col-md-1">
                        <button type="button" onclick="removePrice(this)" 
                            class="btn btn-sm btn-danger w-100">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div id="recipe-section" class="{{ $products->type == 'barang' ? 'd-none' : '' }} mt-3">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <span>
                    <h5>Bahan yang digunakan</h5>
                </span>
                <button type="button" onclick="addRecipe()" class="btn btn-sm btn-info">
                    <i class="bi bi-plus-circle"></i> Tambah Bahan
                </button>
            </div>
            <hr>
            <div id="recipe-wrapper">
                @foreach($products->recipes as $recipe)
                <div class="item-row">
                    <div class="row align-items-end">
                        <div class="col-md-5">
                            <label class="form-label mb-1">Bahan</label>
                            <select name="material_product[]" class="form-select">
                                @foreach($materials as $material)
                                    <option value="{{ $material->id }}"
                                        {{ $recipe->material_product == $material->id ? 'selected' : '' }}>
                                        {{ $material->nama_barang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label mb-1">Jumlah</label>
                            <input type="number" name="quantity[]" value="{{ $recipe->quantity }}" 
                                    class="form-control" placeholder="Jumlah bahan">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger" onclick="removeRow(this)">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="card p-4 mt-3">
        <div class="d-flex align-items-center gap-2 justify-content-end">
            <button type="submit" class="btn btn-outline-primary">Ubah</button>
            <a href="/product" class="btn btn-outline-danger">Batal</a>
        </div>
    </div>
</form>

<script>
    let type = document.getElementById('type');
    let barang = document.getElementById('section-barang');
    let jasa = document.getElementById('section-jasa');
    let unit = document.getElementById('unit');
    let recipe = document.getElementById('section-recipe');

    function toggleType() {
        if (type.value === 'barang') {
            barang.style.display = 'block';
            jasa.style.display = 'none';
            unit.style.display = 'block';
        } else if (type.value === 'jasa') {
            jasa.style.display = 'block';
            barang.style.display = 'none';
            unit.style.display = 'none';
        } else {
            barang.style.display = 'none';
            jasa.style.display = 'none';
            unit.style.display = 'block';
        }
    }

    type.addEventListener('change', toggleType);

    toggleType();

    function addUnit() {
        document.getElementById('wrapper-barang').insertAdjacentHTML('beforeend', `
            <div class="row unit-item mt-2">
                <div class="col-md-3">
                    <select name="unit_id[]" class="form-select">
                        <option value="">-- Pilih satuan --</option>
                        @foreach ($units as $unit)
                            <option value="{{$unit->id}}">{{$unit->name}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <input type="number" name="conversi[]" class="form-control" placeholder="Konversi">
                </div>

                <div class="col-md-3">
                    <input type="text" name="price[]" class="form-control" placeholder="Harga">
                </div>

                <div class="col-md-1">
                    <button type="button" onclick="removeUnit(this)" class="btn btn-sm btn-danger w-100">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </div>
            </div>
        `);
    }

    function removeUnit(button) {
        button.closest('.unit-item').remove();
    }

    function addPrice() {
        document.getElementById('wrapper-jasa').insertAdjacentHTML('beforeend', `
            <div class="row price-item mt-2">
                <div class="col-md-3">
                    <input type="text" name="name[]" class="form-control" placeholder="Nama">
                </div>

                <div class="col-md-3">
                    <input type="text" name="service_price[]" class="form-control" placeholder="Harga">
                </div>

                <div class="col-md-1">
                    <button type="button" onclick="removePrice(this)" class="btn btn-danger w-100">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </div>
            </div>
        `);
    }

    function removePrice(button) {
        button.closest('.price-item').remove();
    }

    function removeRow(button) {
        button.closest('.item-row').remove();
    }

    function addRecipe() {
        let options = `
            @foreach($materials as $material)
                <option value="{{ $material->id }}">{{ $material->nama_barang }}</option>
            @endforeach
        `;

        document.getElementById('recipe-wrapper').insertAdjacentHTML('beforeend', `
            <div class="item-row mt-2">
                <div class="row align-items-end">
                    <div class="col-md-5">
                        <select name="material_product[]" class="form-select">
                            ${options}
                        </select>
                    </div>
                    <div class="col-md-5">
                        <input type="number" name="quantity[]" class="form-control" placeholder="Jumlah bahan">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger" onclick="removeRow(this)">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        `);
    }

</script>

@endsection