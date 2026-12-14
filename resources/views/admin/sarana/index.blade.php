@extends('layouts.app')
@section('title', 'Kelola Sarana')
@section('content')
<div class="admin-shell d-flex">
    <aside class="admin-sidebar col-lg-2 d-none d-lg-block p-4">
        <div class="text-white fw-bold mb-4 d-flex align-items-center gap-2">
            <span class="brand-mark"><i class="bi bi-shield-check"></i></span>
            <span>Admin Panel</span>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link active" href="{{ route('admin.sarana.index') }}"><i class="bi bi-grid me-2"></i>Dashboard</a>
            <a class="nav-link" href="{{ route('admin.sarana.create') }}"><i class="bi bi-plus-circle me-2"></i>Tambah Data</a>
            <a class="nav-link" href="{{ route('admin.sarana.export-pdf') }}"><i class="bi bi-file-earmark-pdf me-2"></i>Laporan PDF</a>
            <a class="nav-link" href="{{ route('home') }}"><i class="bi bi-globe me-2"></i>Lihat Website</a>
        </nav>
    </aside>
    <div class="flex-grow-1 p-4 p-lg-5">
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <div class="eyebrow mb-1">Pusat Pengelolaan</div>
            <h1 class="h3 fw-bold mb-0 page-section-title">Kelola Data Sarana Prasarana</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.sarana.export-pdf') }}" class="btn btn-danger">Export PDF</a>
            <a href="{{ route('admin.sarana.create') }}" class="btn btn-primary">Tambah Data</a>
        </div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><div class="card stat-card"><div class="card-body d-flex align-items-center gap-3"><span class="fs-3 text-primary"><i class="bi bi-box-seam"></i></span><div><div class="fw-bold fs-4">{{ $stats['total'] }}</div><small class="text-secondary">Total Aset</small></div></div></div></div>
        <div class="col-6 col-xl-3"><div class="card stat-card"><div class="card-body d-flex align-items-center gap-3"><span class="fs-3 text-success"><i class="bi bi-check-circle"></i></span><div><div class="fw-bold fs-4">{{ $stats['baik'] }}</div><small class="text-secondary">Baik</small></div></div></div></div>
        <div class="col-6 col-xl-3"><div class="card stat-card"><div class="card-body d-flex align-items-center gap-3"><span class="fs-3 text-warning"><i class="bi bi-tools"></i></span><div><div class="fw-bold fs-4">{{ $stats['ringan'] }}</div><small class="text-secondary">Rusak Ringan</small></div></div></div></div>
        <div class="col-6 col-xl-3"><div class="card stat-card"><div class="card-body d-flex align-items-center gap-3"><span class="fs-3 text-danger"><i class="bi bi-exclamation-circle"></i></span><div><div class="fw-bold fs-4">{{ $stats['berat'] }}</div><small class="text-secondary">Rusak Berat</small></div></div></div></div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card table-card h-100"><div class="card-body">
                <h2 class="h6 fw-bold mb-3">Grafik Kondisi Sarana</h2>
                <div style="height:220px;max-width:360px;margin:0 auto">
                    <canvas id="kondisiChart"></canvas>
                </div>
            </div></div>
        </div>
        <div class="col-lg-4">
            <div class="card table-card h-100"><div class="card-body">
                <h2 class="h6 fw-bold mb-3">Aktivitas Terakhir</h2>
                @forelse($activities as $activity)
                    <div class="d-flex gap-2 border-bottom py-2">
                        <span class="text-primary"><i class="bi bi-clock-history"></i></span>
                        <div class="small"><strong>{{ $activity->nama_sarana }}</strong><br>{{ $activity->description }}<br><span class="text-secondary">{{ $activity->created_at->diffForHumans() }}</span></div>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">Belum ada aktivitas.</p>
                @endforelse
            </div></div>
        </div>
    </div>
    <form method="GET" class="card table-card p-3 mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-4"><label class="form-label small fw-bold">Pencarian</label><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama, ID, atau lokasi"></div>
            <div class="col-md-3"><label class="form-label small fw-bold">Kondisi</label><select name="kondisi" class="form-select"><option value="">Semua</option>@foreach(['Baik','Rusak Ringan','Rusak Berat'] as $kondisi)<option value="{{ $kondisi }}" @selected(request('kondisi') === $kondisi)>{{ $kondisi }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label small fw-bold">Jenis</label><select name="jenis" class="form-select"><option value="">Semua</option>@foreach($jenisOptions as $jenis)<option value="{{ $jenis }}" @selected(request('jenis') === $jenis)>{{ $jenis }}</option>@endforeach</select></div>
            <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-grow-1" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button><a href="{{ route('admin.sarana.index') }}" class="btn btn-light border" title="Reset"><i class="bi bi-arrow-clockwise"></i></a></div>
        </div>
    </form>
    <div class="card table-card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="tabelSarana" class="table table-striped align-middle">
                    <thead><tr><th>ID Sarana</th><th>Gambar</th><th>Nama</th><th>Jenis</th><th>Kondisi</th><th>Lokasi</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach($data as $item)
                        @php
                            $imageName = $item->gambar ? basename(str_replace('\\', '/', $item->gambar)) : 'placeholder.svg';
                            $imageUrl = file_exists(public_path('images/sarana/'.$imageName))
                                ? asset('images/sarana/'.$imageName)
                                : asset('images/sarana/placeholder.svg');
                        @endphp
                        <tr>
                            <td>{{ $item->id_sarana }}</td>
                            <td><img src="{{ $imageUrl }}" alt="{{ $item->nama_sarana }}" width="70" height="55" class="img-fluid rounded object-fit-cover" loading="lazy"></td>
                            <td>{{ $item->nama_sarana }}</td>
                            <td>{{ $item->jenis }}</td>
                            <td>{{ $item->kondisi }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>
                                <a href="{{ route('admin.sarana.show', $item) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                <a href="{{ route('admin.sarana.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.sarana.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
</div>
@endsection
@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>new DataTable('#tabelSarana', {language:{url:'https://cdn.datatables.net/plug-ins/2.1.8/i18n/id.json'}});</script>
<script>
new Chart(document.getElementById('kondisiChart'), {
    type: 'doughnut',
    data: {
        labels: ['Baik', 'Rusak Ringan', 'Rusak Berat'],
        datasets: [{
            data: [{{ $stats['baik'] }}, {{ $stats['ringan'] }}, {{ $stats['berat'] }}],
            backgroundColor: ['#22c55e', '#f59e0b', '#ef4444'],
            borderWidth: 0,
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
@endsection
