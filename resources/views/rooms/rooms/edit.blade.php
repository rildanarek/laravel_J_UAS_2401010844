@extends('layouts.app')

@section('content')
<h3>Edit Kamar</h3>

<form action="{{ route('rooms.update', $room->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Kamar</label>
        <input type="text" name="nama_kamar" class="form-control" value="{{ $room->nama_kamar }}">
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ $room->harga }}">
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option {{ $room->status == 'Kosong' ? 'selected' : '' }}>Kosong</option>
            <option {{ $room->status == 'Terisi' ? 'selected' : '' }}>Terisi</option>
        </select>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="/rooms" class="btn btn-secondary">Kembali</a>
</form>
@endsection
