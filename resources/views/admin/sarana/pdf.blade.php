<!doctype html>
<html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:10px} h1{text-align:center;font-size:18px}
table{width:100%;border-collapse:collapse} th,td{border:1px solid #333;padding:6px;text-align:left}
th{background:#dbeafe} .footer{text-align:right;margin-top:12px}
</style></head><body>
<h1>Laporan Data Sarana dan Prasarana</h1>
<table>
<thead><tr><th>ID Sarana</th><th>Nama Sarana</th><th>Jenis</th><th>Kondisi</th><th>Lokasi</th></tr></thead>
<tbody>
@foreach($data as $item)
<tr><td>{{ $item->id_sarana }}</td><td>{{ $item->nama_sarana }}</td><td>{{ $item->jenis }}</td><td>{{ $item->kondisi }}</td><td>{{ $item->lokasi }}</td></tr>
@endforeach
</tbody>
</table>
<p class="footer">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
</body></html>
