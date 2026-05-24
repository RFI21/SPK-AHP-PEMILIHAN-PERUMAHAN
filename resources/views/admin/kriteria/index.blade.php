@extends('layouts.app')

@section('content')
<div class="welcome-box">
  <h3>Data Kriteria</h3>
</div>
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <a href="{{ route('kriteria.create') }}" class="btn btn-primary mb-3">Tambah Kriteria</a>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Kriteria</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($data as $k)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $k->nama }}</td>
        <td>{{ $k->deskripsi }}</td>
        <td>
          <a href="{{ route('kriteria.edit', $k->id) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('kriteria.destroy', $k->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus kriteria ini?')">Hapus</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="4" class="text-center">Belum ada data</td></tr>
      @endforelse
    </tbody>
  </table>
@endsection
