@extends('template.layout')

@section('title', 'Satuan')

@section('content')

<form action="{{route('units.store')}}" method="post">
    @csrf
    <div>
        <label for="" class="form-label">Masukkan satuan</label>
        <input type="text" name="name" id="name" class="form-control">
    </div>
    <button class="btn btn-primary">Simpan</button>
</form>

@endsection