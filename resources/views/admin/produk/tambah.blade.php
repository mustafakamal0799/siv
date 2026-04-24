@extends('template.layout')

@section('title', 'Tambah Produk')

@section('content')
<form action="/product-store" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card">
        <div class="card-header">
            <h3 class="title text-center" style="font-size : 30px; ">Tambah Produk</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="input">
                        <label for="nama_barang" class="form-label" style="font-size:15px">Nama Barang</label>
                        <input type="text" name="nama_barang" id="nama_barang" class="form-control" required>
                    </div>
                </div>
                <div class="col">
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="input mt-2">
                        <label for="type" class="form-label">Type</label>
                        <select name="type" id="type" class="form-select">
                            <option value="barang">Barang</option>
                            <option value="jasa">Jasa</option>
                        </select>
                    </div>
                </div>
                <div class="col">
                    <div class="input mt-2" id="unit" style="display: block">
                        <label for="unitIds" class="form-label">Satuan</label>
                        <select name="unitIds" id="unitIds" class="form-select">
                            <option value="">-- Pilih satuan --</option>
                            @foreach ($units as $unit)
                                <option value="{{$unit->id}}">{{$unit->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <hr>
            <div class="mt-2" id="section-barang" style="display: none">
                <div class="d-flex justify-content-between align-items-center">
                    <h6>Tarif Persatuan</h6>
                    <button type="button" onclick="addUnit()" class="btn btn-sm btn-primary">Tambah</button>
                </div>
                <div id="wrapper-barang">
                    <div class="row unit-item">
                        <div class="col-md-3">
                            <select name="unit_id[]" id="" class="form-select">
                                <option value="">-- Pilih satuan --</option>
                                @foreach ($units as $unit)
                                    <option value="{{$unit->id}}">{{$unit->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="conversi[]" id="" class="form-control" placeholder="konversi">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="price[]" id="" class="form-control" placeholder="harga">
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-2" id="section-jasa" style="display: none">
                <div class="d-flex justify-content-between align-items-center">
                        <h6>Tarif Pervariant</h6>
                    <button type="button" onclick="addPrice()" class="btn btn-sm btn-primary">Tambah</button>
                </div>
                <div id="wrapper-jasa">
                    <div class="row price-item">
                        <div class="col-md-3">
                            <input type="text" name="name[]" id="" class="form-control" placeholder="nama">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="service_price[]" id="" class="form-control" placeholder="harga">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-outline-primary">Simpan</button>
            <a href="/product" class="btn btn-outline-danger">Batal</a>
        </div>
    </div>
</form>

<script>
    let type = document.getElementById('type');
    let barang = document.getElementById('section-barang');
    let jasa = document.getElementById('section-jasa');
    let unit = document.getElementById('unit');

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
                    <select name="unit_id[]" id="" class="form-select">
                        <option value="">-- Pilih satuan --</option>
                        @foreach ($units as $unit)
                            <option value="{{$unit->id}}">{{$unit->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="conversi[]" id="" class="form-control" placeholder="konversi">
                </div>
                <div class="col-md-3">
                    <input type="text" name="price[]" id="" class="form-control" placeholder="harga">
                </div>
                <div class="col-md-3">
                    <button type="button" onclick="removeUnit(this)" class="btn btn-sm btn-danger">Hapus</button>
                </div>
            </div>
        `);
    }

    function removeUnit(button) {
        button.closest('.unit-item').remove();
    }

    function addPrice() {
        document.getElementById('wrapper-jasa').insertAdjacentHTML('beforeend', `
            <div class="row price-item">
                <div class="col-md-3">
                    <input type="text" name="name[]" id="" class="form-control" placeholder="nama">
                </div>
                <div class="col-md-3">
                    <input type="text" name="service_price[]" id="" class="form-control" placeholder="harga">
                </div>
                <div class="col-md-3">
                    <button type="button" onclick="removePrice(this)" class="btn btn-sm btn-danger">Hapus</button>
                </div>
            </div>`
        );
    }

    function removePrice(button) {
        button.closest('.price-item').remove();
    }

</script>

@endsection