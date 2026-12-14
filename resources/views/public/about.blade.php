@extends('layouts.app')
@section('title', 'Tentang')
@section('content')
<section class="hero py-5">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-12">
                <div class="eyebrow mb-2">Tentang Sistem</div>
                <h1 class="display-title display-5 fw-bold mt-2">Informasi aset gedung yang terintegrasi</h1>
                <p class="hero-lead lead">Sistem ini membantu pengelolaan dan publikasi data sarana dan prasarana secara terstruktur, mudah dipantau, dan dapat dilaporkan.</p>
            </div>
        </div>
    </div>
</section>
<section class="container py-5">
    <div class="row g-4">
        <div class="col-md-4"><div class="card stat-card h-100"><div class="card-body p-4"><i class="bi bi-database fs-2 text-primary"></i><h2 class="h5 fw-bold mt-3">Data Terpusat</h2><p class="text-secondary mb-0">Seluruh aset dikelola melalui satu basis data.</p></div></div></div>
        <div class="col-md-4"><div class="card stat-card h-100"><div class="card-body p-4"><i class="bi bi-shield-check fs-2 text-primary"></i><h2 class="h5 fw-bold mt-3">Pengelolaan Aman</h2><p class="text-secondary mb-0">Halaman entri dilindungi autentikasi login.</p></div></div></div>
        <div class="col-md-4"><div class="card stat-card h-100"><div class="card-body p-4"><i class="bi bi-file-earmark-pdf fs-2 text-primary"></i><h2 class="h5 fw-bold mt-3">Laporan Cepat</h2><p class="text-secondary mb-0">Data dapat diekspor menjadi laporan PDF.</p></div></div></div>
    </div>
</section>
@endsection
