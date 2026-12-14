@csrf
@if ($errors->any())
    <div class="errors"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<div class="grid">
    <label>Kode Aset<input name="id_sarana" value="{{ old('id_sarana', $sarana->id_sarana ?? '') }}" maxlength="50"></label>
    <label>Nama Aset<input name="nama" value="{{ old('nama', $sarana->nama ?? '') }}" required></label>
    <label>Kategori
        <select name="kategori" required>
            @foreach(['Gedung','Ruang','Laboratorium','Peralatan','Kendaraan','Lapangan'] as $kategori)
                <option value="{{ $kategori }}" @selected(old('kategori', $sarana->kategori ?? '') === $kategori)>{{ $kategori }}</option>
            @endforeach
        </select>
    </label>
    <label>Lokasi<input name="lokasi" value="{{ old('lokasi', $sarana->lokasi ?? '') }}" required></label>
    <label>Jumlah<input type="number" min="0" name="jumlah" value="{{ old('jumlah', $sarana->jumlah ?? 1) }}" required></label>
    <label>Kondisi
        <select name="kondisi" required>
            @foreach(['Baik','Rusak Ringan','Rusak Berat'] as $kondisi)
                <option value="{{ $kondisi }}" @selected(old('kondisi', $sarana->kondisi ?? '') === $kondisi)>{{ $kondisi }}</option>
            @endforeach
        </select>
    </label>
    <label>Keterangan<textarea name="keterangan" rows="4">{{ old('keterangan', $sarana->keterangan ?? '') }}</textarea></label>
</div>
<div class="form-actions">
    <a class="btn btn-secondary" href="{{ route('saranas.index') }}">Batal</a>
    <button class="btn btn-primary" type="submit">Simpan</button>
</div>
