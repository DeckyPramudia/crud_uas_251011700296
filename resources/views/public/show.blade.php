@extends('layouts.app')
@section('title', $sarana->nama_sarana)
@section('content')
@php
    $imageName = $sarana->gambar ? basename(str_replace('\\', '/', $sarana->gambar)) : 'placeholder.svg';
    $imageUrl = file_exists(public_path('images/sarana/'.$imageName))
        ? asset('images/sarana/'.$imageName)
        : asset('images/sarana/placeholder.svg');
@endphp
<section class="hero py-5">
    <div class="container">
        <a href="{{ route('public.data') }}" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar data</a>
    </div>
</section>
<section class="container py-5">
    <div class="card asset-card overflow-hidden">
        <div class="row g-0">
            <div class="col-lg-6">
                <img src="{{ $imageUrl }}" class="img-fluid w-100 h-100" style="min-height:420px;height:420px;object-fit:cover" alt="{{ $sarana->nama_sarana }}" loading="lazy">
            </div>
            <div class="col-lg-6">
                <div class="card-body p-4 p-lg-5">
                    @php $badge = match($sarana->kondisi) { 'Baik' => 'success', 'Rusak Ringan' => 'warning', default => 'danger' }; @endphp
                    <span class="badge text-bg-{{ $badge }} mb-3">{{ $sarana->kondisi }}</span>
                    <h1 class="h2 fw-bold">{{ $sarana->nama_sarana }}</h1>
                    <p class="text-secondary mb-4">Detail informasi sarana dan prasarana.</p>
                    <dl class="row mb-0">
                        <dt class="col-sm-4 py-3 border-top">ID Sarana</dt><dd class="col-sm-8 py-3 border-top">{{ $sarana->id_sarana }}</dd>
                        <dt class="col-sm-4 py-3 border-top">Jenis</dt><dd class="col-sm-8 py-3 border-top">{{ $sarana->jenis }}</dd>
                        <dt class="col-sm-4 py-3 border-top">Kondisi</dt><dd class="col-sm-8 py-3 border-top">{{ $sarana->kondisi }}</dd>
                        <dt class="col-sm-4 py-3 border-top border-bottom">Lokasi</dt><dd class="col-sm-8 py-3 border-top border-bottom">{{ $sarana->lokasi }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
