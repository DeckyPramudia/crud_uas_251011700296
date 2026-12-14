<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if($method !== 'POST') @method($method) @endif
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">ID Sarana</label>
            <input type="text" name="id_sarana" value="{{ old('id_sarana', $item->id_sarana ?? '') }}" class="form-control @error('id_sarana') is-invalid @enderror" required>
            @error('id_sarana')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-8">
            <label class="form-label">Nama Sarana</label>
            <input type="text" name="nama_sarana" value="{{ old('nama_sarana', $item->nama_sarana ?? '') }}" class="form-control @error('nama_sarana') is-invalid @enderror" required>
            @error('nama_sarana')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Jenis</label>
            <input type="text" name="jenis" value="{{ old('jenis', $item->jenis ?? '') }}" class="form-control @error('jenis') is-invalid @enderror" required>
            @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Kondisi</label>
            <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
                <option value="">-- Pilih Kondisi --</option>
                @foreach(['Baik','Rusak Ringan','Rusak Berat'] as $kondisi)
                    <option value="{{ $kondisi }}" @selected(old('kondisi', $item->kondisi ?? '') === $kondisi)>{{ $kondisi }}</option>
                @endforeach
            </select>
            @error('kondisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi" value="{{ old('lokasi', $item->lokasi ?? '') }}" class="form-control @error('lokasi') is-invalid @enderror" required>
            @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label">Gambar {{ $item ? '(kosongkan jika tidak diganti)' : '' }}</label>
            @if($item)
                @php
                    $imageName = $item->gambar ? basename(str_replace('\\', '/', $item->gambar)) : 'placeholder.svg';
                    $imageUrl = file_exists(public_path('images/sarana/'.$imageName))
                        ? asset('images/sarana/'.$imageName)
                        : asset('images/sarana/placeholder.svg');
                @endphp
                <div class="mb-2">
                    <img src="{{ $imageUrl }}" class="img-fluid rounded border" style="width:220px;height:150px;object-fit:cover" alt="{{ $item->nama_sarana }}" loading="lazy">
                </div>
            @endif
            <input id="gambarInput" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="form-control @error('gambar') is-invalid @enderror" @unless($item) required @endunless>
            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <img id="gambarPreview" class="img-fluid rounded border mt-3 d-none" style="width:220px;height:150px;object-fit:cover" alt="Preview gambar sarana">
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.sarana.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</form>
<script>
document.getElementById('gambarInput')?.addEventListener('change', function (event) {
    const file = event.target.files[0];
    const preview = document.getElementById('gambarPreview');
    if (!file || !preview) return;
    preview.src = URL.createObjectURL(file);
    preview.classList.remove('d-none');
});
</script>
