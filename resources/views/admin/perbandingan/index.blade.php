@extends('layouts.app')

@section('title', 'Perbandingan Kriteria')

@section('content')
<div class="welcome-box">
    <h2>Perbandingan Kriteria</h2>
    <p>Isi nilai perbandingan antar kriteria (skala 1–9 menurut skala Saaty).  
    Gunakan pecahan seperti <b>1/3</b> atau <b>1/5</b> jika Kriteria 1 kurang penting dari Kriteria 2.</p>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('perbandingan.update') }}">
    @csrf

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th style="width:35%">Kriteria 1</th>
                <th style="width:35%">Kriteria 2</th>
                <th style="width:30%">Nilai (1–9 atau 1/x)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kriteria as $i => $k1)
                @for($j = $i + 1; $j < count($kriteria); $j++)
                    @php
                        $k2 = $kriteria[$j];
                        $existing = $perbandingan
                            ->where('kriteria_1_id', $k1->id)
                            ->where('kriteria_2_id', $k2->id)
                            ->first();
                    @endphp
                    <tr>
                        <td>{{ $k1->nama }}</td>
                        <td>{{ $k2->nama }}</td>
                        <td>
                            <input 
                                type="text"
                                name="nilai_{{ $k1->id }}_{{ $k2->id }}"
                                {{-- value="{{ $existing->nilai ?? '' }}" --}}
                        value="{{ isset($existing->nilai) ? number_format($existing->nilai, 2) : '' }}"

                                class="form-control"
                                placeholder="cth: 3 atau 1/3"
                                required>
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

        <button type="submit" formaction="{{ route('perbandingan.hitung') }}" class="btn btn-success">
            ⚙️ Hitung Bobot Kriteria
        </button>
    </div>
</form>

{{-- <div class="d-flex gap-2 mt-3">
    <form action="{{ route('perbandingan.update') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">
            💾 Update Perbandingan
        </button>
    </form>

    <form action="{{ route('perbandingan.hitung') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-success">
            ⚙️ Hitung Bobot Kriteria
        </button>
    </form>
</div> --}}

{{-- <form action="{{ route('perbandingan.hitung') }}" method="POST" style="margin-top:20px;">
    @csrf
    <button type="submit" class="btn btn-success">Hitung Bobot Kriteria</button>
</form> --}}
@endsection
