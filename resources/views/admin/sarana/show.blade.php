@extends('layouts.app')
@section('title', 'Detail Sarana')
@section('content')
@php
    $imageName = $sarana->gambar ? basename(str_replace('\\', '/', $sarana->gambar)) : 'placeholder.svg';
    $imageUrl = file_exists(public_path('images/sarana/'.$imageName))
        ? asset('images/sarana/'.$imageName)
        : asset('images/sarana/placeholder.svg');
@endphp
<div class="container py-5">
    <div class="card shadow-sm border-0">
        <div class="row g-0">
            <div class="col-md-5"><img src="{{ $imageUrl }}" class="img-fluid rounded-start w-100 h-100" style="height:420px;object-fit:cover" alt="{{ $sarana->nama_sarana }}" loading="lazy"></div>
            <div class="col-md-7"><div class="card-body p-4">
                <h1 class="h3">{{ $sarana->nama_sarana }}</h1>
                <table class="table">
                    <tr><th>ID Sarana</th><td>{{ $sarana->id_sarana }}</td></tr>
                    <tr><th>Jenis</th><td>{{ $sarana->jenis }}</td></tr>
                    <tr><th>Kondisi</th><td>{{ $sarana->kondisi }}</td></tr>
                    <tr><th>Lokasi</th><td>{{ $sarana->lokasi }}</td></tr>
                </table>
                <a href="{{ route('admin.sarana.edit', $sarana) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('admin.sarana.index') }}" class="btn btn-secondary">Kembali</a>
            </div></div>
        </div>
    </div>
</div>
@endsection
