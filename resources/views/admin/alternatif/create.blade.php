@extends('layouts.app')

@section('title', 'Tambah Alternatif')

@section('content')
<div class="welcome-box">
    <h2>Tambah Alternatif</h2>
</div>

<form method="POST" action="{{ route('alternatif.store') }}">
    @csrf
    <div class="mb-3">
        <label>Nama Alternatif</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control">
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" step="0.01">
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('alternatif.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
