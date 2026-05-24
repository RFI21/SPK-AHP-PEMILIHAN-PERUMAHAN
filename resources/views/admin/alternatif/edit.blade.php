@extends('layouts.app')

@section('title', 'Edit Alternatif')

@section('content')
<div class="welcome-box">
    <h2>Edit Alternatif</h2>
</div>

<form method="POST" action="{{ route('alternatif.update', $alternatif->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Alternatif</label>
        <input type="text" name="nama" value="{{ $alternatif->nama }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" value="{{ $alternatif->alamat }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" value="{{ $alternatif->harga }}" class="form-control" step="0.01">
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control">{{ $alternatif->deskripsi }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('alternatif.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
