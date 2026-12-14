@extends('layouts.app')

@section('content')
<div class="header">
    <div>
        <p class="eyebrow">Data aset</p>
        <h1>Sarana dan Prasarana</h1>
    </div>
    <a class="btn btn-primary" href="{{ route('saranas.create') }}">+ Tambah Data</a>
</div>

<div class="card table-wrap">
    <table>
        <thead>
            <tr><th>Gambar</th><th>Kode</th><th>Nama</th><th>Kategori</th><th>Lokasi</th><th>Jumlah</th><th>Kondisi</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($saranas as $sarana)
            <tr>
                <td>
                    @if($sarana->gambar)
                        <img src="{{ asset('storage/'.$sarana->gambar) }}" alt="{{ $sarana->nama }}" style="width:64px;height:64px;object-fit:cover;border-radius:8px">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $sarana->id_sarana ?? '-' }}</td>
                <td><strong>{{ $sarana->nama }}</strong></td>
                <td>{{ $sarana->kategori }}</td>
                <td>{{ $sarana->lokasi }}</td>
                <td>{{ $sarana->jumlah }}</td>
                <td><span class="badge">{{ $sarana->kondisi }}</span></td>
                <td class="actions">
                    <a class="btn btn-secondary" href="{{ route('saranas.edit', $sarana) }}">Edit</a>
                    <form method="POST" action="{{ route('saranas.destroy', $sarana) }}" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="empty">Belum ada data sarana.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $saranas->links() }}</div>
@endsection
