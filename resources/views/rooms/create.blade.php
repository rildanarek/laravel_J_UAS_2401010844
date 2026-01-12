@extends('layouts.app')

@section('content')
<h3>Tambah Kamar</h3>

<form action="{{ route('rooms.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nama Kamar</label>
        <input type="text" name="nama_kamar" class="form-control">
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control">
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option>Kosong</option>
            <option>Terisi</option>
        </select>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="/rooms" class="btn btn-secondary">Kembali</a>
</form>
@endsection
