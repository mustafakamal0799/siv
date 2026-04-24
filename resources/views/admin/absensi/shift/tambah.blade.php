@extends('template.layout')

@section('title', 'Tambah Shift')

@section('content')
<form action="{{route('shifts.store')}}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card">
        <div class="card-header">
            <h3 class="title text-center" style="font-size : 30px; ">Tambah Shift</h3>
        </div>
        <div class="card-body">
            <div class="input">
                <label for="name" class="form-label" style="font-size:15px">Nama</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>
            <div class="input">
                <label for="time_in" class="form-label" style="font-size:15px">Jam Masuk</label>
                <input type="time" name="time_in" id="time_in" class="form-control" required>
            </div>
            <div class="input">
                <label for="time_out" class="form-label" style="font-size:15px">Jam Keluar</label>
                <input type="time" name="time_out" id="time_out" class="form-control" required>
            </div>
            <div class="input">
                <label for="tolerance_minutes" class="form-label" style="font-size:15px">Toleransi Telat</label>
                <input type="time" name="tolerance_minutes" id="tolerance_minutes" class="form-control">
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-outline-primary">Simpan</button>
            <a href="{{route('shifts.index')}}" class="btn btn-outline-danger">Batal</a>
        </div>
    </div>
</form>

@endsection