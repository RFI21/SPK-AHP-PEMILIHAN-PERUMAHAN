@extends('layouts.main')

@section('title', 'Form Preferensi Pembeli')

@section('content')
<div class="container my-5">

    {{-- Header Section --}}
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary">🏠 Form Preferensi Pembeli</h2>
        <p class="text-muted">Isi tingkat kepentingan untuk setiap kriteria agar sistem dapat memberikan rekomendasi perumahan terbaik bagi Anda.</p>
    </div>

    {{-- Form Section --}}
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">

                           {{-- Info Section --}}
                {{-- <div class="alert alert-info mt-4 rounded-4 mb-4 shadow-sm">
                    💡 <strong>Petunjuk:</strong> 
                    Nilai <strong>1</strong> berarti "tidak penting", sedangkan nilai <strong>9</strong> berarti "sangat penting" semakin bertambah nilainya semakin penting.
                </div> --}}

                <div class="alert alert-info mt-4 rounded-4 mb-4 shadow-sm">
    💡 <strong>Petunjuk Pengisian Nilai Kepentingan:</strong><br><br>

    Penilaian digunakan untuk mengetahui seberapa penting setiap kriteria bagi Anda.  
    Pilih nilai dari <strong>1 sampai 9</strong> dengan ketentuan sebagai berikut:
    <br><br>

    • <strong>1</strong> → Tidak penting: Anda tidak terlalu mempertimbangkan kriteria ini.<br>
    • <strong>3</strong> → Kurang penting: Kriteria ini diperhatikan, tetapi bukan prioritas.<br>
    • <strong>5</strong> → Cukup penting: Kriteria memiliki pengaruh standar dalam keputusan Anda.<br>
    • <strong>7</strong> → Penting: Kriteria sangat mempengaruhi keputusan Anda.<br>
    • <strong>9</strong> → Sangat-sangat penting: Kriteria menjadi prioritas utama yang tidak bisa ditawar.<br><br>

    Nilai <strong>2, 4, 6, 8</strong> digunakan bila posisi kepentingannya berada di <strong>antara dua tingkat</strong> seperti 1 dan 3, 3 dan 5 dst.
    <br><br>
    Contoh:<br>
    – Jika lokasi sedikit lebih penting dari pada harga (Misal anda memberi nilai 5 untuk harga), Anda dapat memberi nilai <strong>6 untuk lokasi</strong>.<br>
    – Jika tipe rumah adalah prioritas utama, pilih <strong>9</strong>.<br>
    – Jika fasilitas tidak terlalu Anda perhatikan, pilih <strong>2 atau 3</strong>.
</div>


            <form method="POST" action="{{ route('pembeli.hasil') }}">
                @csrf

                {{-- Nama Pembeli --}}
                <div class="mb-4">
                    {{-- <label class="form-label fw-semibold">Nama:</label> --}}
                    <input type="hidden" name="nama_pembeli" class="form-control form-control-lg rounded-3 shadow-sm" placeholder="Masukkan nama Anda">
                </div>

                {{-- Tabel Kriteria --}}
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-primary text-center">
                            <tr>
                                <th style="width: 60%">Kriteria</th>
                                <th style="width: 40%">Nilai Kepentingan (1–9)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kriteria as $krit)
                            <tr>
                                <td class="fw-semibold">{{ $krit->nama }}</td>
                                <td>
                                    {{-- <input type="number" min="1" max="9" step="1"
                                           name="kriteria[{{ $krit->id }}]"
                                           value="5"
                                           class="form-control text-center rounded-pill shadow-sm"
                                           style="max-width: 120px; margin: auto;"> --}}

                                           <select name="kriteria[{{ $krit->id }}]" 
        class="form-select text-center rounded-pill shadow-sm"
        style="max-width: 260px; margin: auto;">
    
    @php
        $value = $existing->nilai ?? 5;
    @endphp

    <option value="1" {{ $value==1 ? 'selected' : '' }}>1 - Tidak penting</option>
    <option value="2" {{ $value==2 ? 'selected' : '' }}>2 - Hampir tidak penting</option>
    <option value="3" {{ $value==3 ? 'selected' : '' }}>3 - Kurang penting</option>
    <option value="4" {{ $value==4 ? 'selected' : '' }}>4 - Mendekati cukup penting</option>
    <option value="5" {{ $value==5 ? 'selected' : '' }}>5 - Cukup penting</option>
    <option value="6" {{ $value==6 ? 'selected' : '' }}>6 - Mendekati penting</option>
    <option value="7" {{ $value==7 ? 'selected' : '' }}>7 - Penting</option>
    <option value="8" {{ $value==8 ? 'selected' : '' }}>8 - Sangat penting</option>
    <option value="9" {{ $value==9 ? 'selected' : '' }}>9 - Sangat-sangat penting</option>

</select>

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

 

                {{-- Submit Button --}}
                <div class="text-center mt-4 d-flex justify-content-center gap-3">
                    <a href="{{ route('index') }}" class="btn btn-lg btn-secondary px-5 py-2 rounded-pill shadow-sm">
                    🔁 Kembali
                </a>
                    <button type="submit" class="btn btn-lg btn-success px-5 py-2 rounded-pill shadow-sm">
                        🔍 Lihat Rekomendasi
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
