@extends('template.layout')

@section('title', 'Shift Karyawan')

@section('content')

<h2>Tambah Shift Karyawan</h2>

<form action="{{ route('shift-employees.store') }}" method="POST">
    @csrf

    <label>User</label>
    <select name="user_id">
        @foreach($users as $u)
            <option value="{{ $u->id }}">{{ $u->name }}</option>
        @endforeach
    </select>

    <label>Shift</label>
    <select name="shift_id">
        @foreach($shifts as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
        @endforeach
    </select>

    <label>Tanggal</label>
    <input type="date" name="tanggal">

    <label>Status</label>
    <select name="status">
        <option value="aktif">Aktif</option>
        <option value="libur">Libur</option>
        <option value="tukar">Tukar</option>
    </select>

    <label>Catatan</label>
    <input type="text" name="catatan">

    <button type="submit">Simpan</button>
</form>

@endsection