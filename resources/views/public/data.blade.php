@extends('layouts.app')
@section('title', 'Data Sarana Prasarana')
@section('content')
<section class="hero py-5">
    <div class="container py-3">
        <div class="eyebrow mb-2">Inventaris Publik</div>
        <h1 class="display-title display-5 fw-bold mt-2 mb-2">Data Sarana &amp; Prasarana</h1>
        <p class="hero-lead mb-0">Pilih satu aset untuk melihat informasi lengkap pada halaman tersendiri.</p>
    </div>
</section>
<section class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h2 class="h4 fw-bold mb-0">Daftar Aset</h2>
        <span class="badge text-bg-primary px-3 py-2">{{ $data->count() }} data</span>
    </div>
    <form method="GET" class="card stat-card p-3 mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label small fw-bold">Cari aset</label>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama, ID, atau lokasi">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Kondisi</label>
                <select name="kondisi" class="form-select">
                    <option value="">Semua kondisi</option>
                    @foreach(['Baik','Rusak Ringan','Rusak Berat'] as $kondisi)
                        <option value="{{ $kondisi }}" @selected(request('kondisi') === $kondisi)>{{ $kondisi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('public.data') }}" class="btn btn-light border" title="Reset"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
        </div>
    </form>
    <div class="row g-4">
        @forelse($data as $item)
            @php $badge = match($item->kondisi) { 'Baik' => 'success', 'Rusak Ringan' => 'warning', default => 'danger' }; @endphp
            @php
                $imageName = $item->gambar ? basename(str_replace('\\', '/', $item->gambar)) : 'placeholder.svg';
                $imageUrl = file_exists(public_path('images/sarana/'.$imageName))
                    ? asset('images/sarana/'.$imageName)
                    : asset('images/sarana/placeholder.svg');
            @endphp
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('public.show', $item) }}" class="text-decoration-none text-dark">
                    <article class="card asset-card h-100">
                        <img src="{{ $imageUrl }}" class="card-img-top img-fluid" style="height:220px;object-fit:cover" alt="{{ $item->nama_sarana }}" loading="lazy">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <span class="badge rounded-pill text-bg-light border">{{ $item->id_sarana }}</span>
                                <span class="badge text-bg-{{ $badge }}">{{ $item->kondisi }}</span>
                            </div>
                            <h3 class="h5 fw-bold mt-3">{{ $item->nama_sarana }}</h3>
                            <p class="text-secondary mb-2"><i class="bi bi-tag me-2 text-primary"></i>{{ $item->jenis }}</p>
                            <p class="text-secondary mb-3"><i class="bi bi-geo-alt me-2 text-primary"></i>{{ $item->lokasi }}</p>
                            <span class="text-primary fw-semibold">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></span>
                        </div>
                    </article>
                </a>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-info">Belum ada data sarana prasarana.</div></div>
        @endforelse
    </div>
</section>
@endsection
