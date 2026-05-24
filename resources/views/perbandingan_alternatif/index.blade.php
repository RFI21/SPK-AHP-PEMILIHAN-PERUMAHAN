@extends('layouts.app')

@section('title', 'Perbandingan Alternatif')

@section('content')
<div class="welcome-box">
    <h2>Perbandingan Alternatif</h2>
    <p>Pilih kriteria untuk membandingkan alternatif perumahan.</p>
</div>

<form method="GET" action="{{ route('perbandingan-alternatif.index') }}">
    <label>Pilih Kriteria:</label>
    <select name="kriteria_id" onchange="this.form.submit()">
        @foreach($kriteriaList as $krit)
            <option value="{{ $krit->id }}" {{ $krit->id == $selectedKriteria ? 'selected' : '' }}>
                {{ $krit->nama }}
            </option>
        @endforeach
    </select>
</form>

@if($kriteriaList->isEmpty())
  <div class="alert alert-info">Belum ada kriteria. Silakan tambahkan kriteria terlebih dahulu.</div>
@else
  <!-- form & table di sini -->
@endif


@if(session('success'))
<div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('perbandingan-alternatif.update') }}" class="mt-4">
    @csrf
    <input type="hidden" name="kriteria_id" value="{{ $selectedKriteria }}">

    <table class="table table-bordered">
        <thead   class="table-dark">
            <tr >
                <th>Alternatif 1</th>
                <th>Alternatif 2</th>
                <th>Nilai (1–9)</th>
            </tr>
        </thead>
<tbody>
@foreach($alternatif as $i => $a1)
    @for($j = $i + 1; $j < count($alternatif); $j++)
        @php $a2 = $alternatif[$j]; @endphp

                @php
                    // cari objek perbandingan yang sesuai pada collection $perbandingan
                    $existing = $perbandingan->first(function($p) use ($a1, $a2) {
                        return $p->alternatif_1_id == $a1->id && $p->alternatif_2_id == $a2->id;
                    });
                @endphp
                <tr>
                    <td>{{ $a1->nama }}</td>
                    <td>{{ $a2->nama }}</td>
                    <td>
                    <input type="text" 
                        name="nilai_{{ $a1->id }}_{{ $a2->id }}"
                        {{-- value="{{ old('nilai_'.$a1->id.'_'.$a2->id) ?? ($existing->nilai ?? '') }}" --}}
                        value="{{ isset($existing->nilai) ? number_format($existing->nilai, 2) : '' }}"
                        class="form-control"
                        placeholder="cth: 3 atau 1/3">

                    </td>
                </tr>
            
    @endfor
    @endforeach
</tbody>

    </table>

        <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary">
            💾 Simpan Perbandingan
        </button>

        <button type="submit" formaction="{{ route('perbandingan-alternatif.hitung') }}" class="btn btn-success">
            ⚙️ Hitung Bobot & Hasil Akhir
        </button>
    </div>

</form>

<div class="d-flex gap-2 mt-3">
    {{-- <form action="{{ route('perbandingan-alternatif.store') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">💾 Simpan Perbandingan</button>
    </form> --}}

    {{-- <form action="{{ route('perbandingan-alternatif.update') }}" method="POST">
        @csrf
        <input type="hidden" name="kriteria_id" value="{{ $selectedKriteria }}">
        <button type="submit" class="btn btn-warning text-white">🔁 Update Perbandingan</button>
    </form>

    <form action="{{ route('perbandingan-alternatif.hitung') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-success">⚙️ Hitung Bobot & Hasil Akhir</button>
    </form> --}}
</div>


{{-- <form action="{{ route('perbandingan-alternatif.hitung') }}" method="POST" class="mt-3">
    @csrf
    <button type="submit" class="btn btn-success">Hitung Bobot & Hasil Akhir</button>
</form> --}}
@endsection
