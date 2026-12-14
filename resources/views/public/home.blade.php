@extends('layouts.app')
@section('title', 'Informasi Sarana dan Prasarana')
@section('content')
<header class="hero py-5">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="eyebrow mb-3"><i class="bi bi-stars me-2"></i>Sistem Informasi Aset Gedung</div>
                <h1 class="display-title display-4 fw-bold mb-3">Informasi Sarana<br>&amp; Prasarana</h1>
                <p class="hero-lead lead mb-4">Akses informasi aset secara cepat, terstruktur, dan transparan untuk mendukung pengelolaan fasilitas gedung.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('public.data') }}" class="btn btn-primary px-4 py-3"><i class="bi bi-grid me-2"></i>Jelajahi Data</a>
                    <a href="{{ route('public.about') }}" class="btn btn-light border px-4 py-3"><i class="bi bi-info-circle me-2"></i>Tentang Sistem</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-visual">
                    <img src="{{ asset('images/gedung.jpe') }}" alt="Gedung sarana prasarana" class="w-100 h-100" style="object-fit:cover">
                </div>
            </div>
        </div>
    </div>
</header>
<section class="container py-4">
    @php
        $baik = $data->where('kondisi', 'Baik')->count();
        $ringan = $data->where('kondisi', 'Rusak Ringan')->count();
        $berat = $data->where('kondisi', 'Rusak Berat')->count();
    @endphp
    <div class="row g-3 mb-2">
        <div class="col-6 col-lg-3"><div class="card stat-card"><div class="card-body d-flex align-items-center gap-3"><span class="fs-3 text-primary"><i class="bi bi-box-seam"></i></span><div><div class="fw-bold fs-4">{{ $data->count() }}</div><small class="text-secondary">Total Aset</small></div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card stat-card"><div class="card-body d-flex align-items-center gap-3"><span class="fs-3 text-success"><i class="bi bi-check-circle"></i></span><div><div class="fw-bold fs-4">{{ $baik }}</div><small class="text-secondary">Kondisi Baik</small></div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card stat-card"><div class="card-body d-flex align-items-center gap-3"><span class="fs-3 text-warning"><i class="bi bi-tools"></i></span><div><div class="fw-bold fs-4">{{ $ringan }}</div><small class="text-secondary">Rusak Ringan</small></div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card stat-card"><div class="card-body d-flex align-items-center gap-3"><span class="fs-3 text-danger"><i class="bi bi-exclamation-circle"></i></span><div><div class="fw-bold fs-4">{{ $berat }}</div><small class="text-secondary">Rusak Berat</small></div></div></div></div>
    </div>
</section>
<section class="container py-5" id="daftar-sarana">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
        <div><span class="text-primary fw-semibold">Data Terbaru</span><h2 class="h3 fw-bold mb-0 mt-1">Daftar Sarana</h2></div>
        <input type="search" id="searchSarana" class="form-control" style="max-width:260px" placeholder="Cari nama atau lokasi...">
    </div>
    <div class="row g-4">
        @forelse($data as $item)
            @php
                $imageName = $item->gambar ? basename(str_replace('\\', '/', $item->gambar)) : 'placeholder.svg';
                $imageUrl = file_exists(public_path('images/sarana/'.$imageName))
                    ? asset('images/sarana/'.$imageName)
                    : asset('images/sarana/placeholder.svg');
            @endphp
            <div class="col-md-6 col-lg-4 sarana-item">
                <div class="card asset-card h-100">
                    <img src="{{ $imageUrl }}" class="card-img-top img-fluid" style="height:220px;object-fit:cover" alt="{{ $item->nama_sarana }}" loading="lazy">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <span class="badge rounded-pill text-bg-light border">{{ $item->id_sarana }}</span>
                            @php $badge = match($item->kondisi) { 'Baik' => 'success', 'Rusak Ringan' => 'warning', default => 'danger' }; @endphp
                            <span class="badge text-bg-{{ $badge }}">{{ $item->kondisi }}</span>
                        </div>
                        <h5 class="card-title mt-3 fw-bold">{{ $item->nama_sarana }}</h5>
                        <p class="card-text mb-2 text-secondary"><i class="bi bi-tag me-2 text-primary"></i>{{ $item->jenis }}</p>
                        <p class="card-text mb-0 text-secondary"><i class="bi bi-geo-alt me-2 text-primary"></i>{{ $item->lokasi }}</p>
                        <a href="{{ route('public.show', $item) }}" class="text-decoration-none text-primary fw-semibold d-inline-block mt-3">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-info">Belum ada data sarana prasarana.</div></div>
        @endforelse
    </div>
</section>
@endsection
@section('scripts')
<script>
document.getElementById('searchSarana')?.addEventListener('input', function () {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('.sarana-item').forEach(function (item) {
        item.style.display = item.textContent.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>
@endsection
