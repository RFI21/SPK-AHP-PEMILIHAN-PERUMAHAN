@extends('layouts.app')

@section('title', 'Data Alternatif')

@section('content')
<div class="welcome-box">
    <h2>Data Alternatif</h2>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('alternatif.create') }}" class="btn btn-primary mb-3">Tambah Alternatif</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr >
            <th>No</th>
            <th>Nama Alternatif</th>
            <th>Alamat</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $a)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $a->nama }}</td>
            <td>{{ $a->alamat }}</td>
            <td>{{ number_format($a->harga, 0, ',', '.') }}</td>
            <td>{{ $a->deskripsi }}</td>
            <td>
                <a href="{{ route('alternatif.edit', $a->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('alternatif.destroy', $a->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">Belum ada data alternatif</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
