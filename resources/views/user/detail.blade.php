@extends('layouts.main')

@section('title', 'Detail Perumahan')

@section('content')

<style>
    .detail-container {
    display: flex;
    justify-content: center;
    padding: 20px;
}

.detail-card {
    width: 95%;
    max-width: 900px;
    background: #ffffff;
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.detail-image-wrapper {
    width: 100%;
    height: 350px;
    overflow: hidden;
    border-radius: 15px;
}

.detail-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.detail-info {
    padding: 20px 5px;
}

.detail-title {
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 10px;
}

.detail-price {
    font-size: 18px;
    margin-bottom: 10px;
}

.detail-address {
    font-size: 16px;
    margin-bottom: 15px;
}

.detail-description {
    background: #f9f9f9;
    padding: 15px;
    border-radius: 10px;
}

.detail-description h4 {
    margin-bottom: 10px;
}

.btn-secondary {
    border-radius: 10px;
    padding: 8px 20px;
}

</style>

<div class="detail-container">

    <div class="detail-card">

        {{-- Gambar --}}
        <div class="detail-image-wrapper">
            @if($perumahan->gambar && filter_var($perumahan->gambar, FILTER_VALIDATE_URL))
                <img src="{{ $perumahan->gambar }}" class="detail-image" alt="{{ $perumahan->nama }}">
            @else
                <img src="https://dieng.blob.core.windows.net/storageciputramks/2023/05/CitraLand-Tallasa-City-1.jpeg" 
                     class="detail-image" alt="Default">
            @endif
        </div>

        {{-- Info Detail --}}
        <div class="detail-info">

            <h2 class="detail-title">{{ $perumahan->nama }}</h2>

            <p class="detail-price">
                💰 Harga : <b>Rp {{ number_format($perumahan->harga, 0, ',', '.') }}</b>
            </p>

            <p class="detail-address">
                📍 Alamat : {{ $perumahan->alamat }}
            </p>

            <div class="detail-description">
                <h4>📝 Deskripsi</h4>
                <p>{{ $perumahan->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
            </div>

           

     @php
    $from = session('from_page', 'index'); 
@endphp

@if($from == 'hasil')
    <form action="{{ route('pembeli.hasil') }}" method="POST">
        @csrf
        <button class="btn btn-secondary mt-3">⬅ Kembali ke Hasil</button>
    </form>
@else
    <a href="{{ route('index') }}" class="btn btn-secondary mt-3">
        ⬅ Kembali ke Beranda
    </a>
@endif



        </div>

    </div>
</div>

@endsection
