<?php

namespace App\Http\Controllers;

use App\Models\DataSaranaPrasarana;
use App\Models\SaranaActivityLog;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DataSaranaPrasaranaController extends Controller
{
    public function index(Request $request)
    {
        $query = DataSaranaPrasarana::query();

        if ($request->filled('q')) {
            $search = $request->string('q');
            $query->where(function ($builder) use ($search) {
                $builder->where('nama_sarana', 'like', '%'.$search.'%')
                    ->orWhere('id_sarana', 'like', '%'.$search.'%')
                    ->orWhere('lokasi', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->string('kondisi'));
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', 'like', '%'.$request->string('jenis').'%');
        }

        $data = $query->latest()->get();
        $allData = DataSaranaPrasarana::all();
        $stats = [
            'total' => $allData->count(),
            'baik' => $allData->where('kondisi', 'Baik')->count(),
            'ringan' => $allData->where('kondisi', 'Rusak Ringan')->count(),
            'berat' => $allData->where('kondisi', 'Rusak Berat')->count(),
        ];
        $activities = SaranaActivityLog::with('user')->latest()->limit(8)->get();
        $jenisOptions = $allData->pluck('jenis')->filter()->unique()->sort()->values();

        return view('admin.sarana.index', compact('data', 'stats', 'activities', 'jenisOptions'));
    }

    public function create()
    {
        return view('admin.sarana.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_sarana' => ['required', 'string', 'max:50', 'unique:data_sarana_prasaranas,id_sarana'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_sarana' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:100'],
            'kondisi' => ['required', 'in:Baik,Rusak Ringan,Rusak Berat'],
            'lokasi' => ['required', 'string', 'max:255'],
        ], [
            'gambar.image' => 'File gambar tidak valid.',
        ]);

        $validated['gambar'] = $this->storeImage($request->file('gambar'));
        $sarana = DataSaranaPrasarana::create($validated);
        $this->logActivity('tambah', $sarana, 'Menambahkan data sarana');

        return redirect()->route('admin.sarana.index')->with('success', 'Data sarana berhasil ditambahkan.');
    }

    public function show(DataSaranaPrasarana $sarana)
    {
        return view('admin.sarana.show', compact('sarana'));
    }

    public function edit(DataSaranaPrasarana $sarana)
    {
        return view('admin.sarana.edit', compact('sarana'));
    }

    public function update(Request $request, DataSaranaPrasarana $sarana)
    {
        $validated = $request->validate([
            'id_sarana' => ['required', 'string', 'max:50', 'unique:data_sarana_prasaranas,id_sarana,'.$sarana->id],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_sarana' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:100'],
            'kondisi' => ['required', 'in:Baik,Rusak Ringan,Rusak Berat'],
            'lokasi' => ['required', 'string', 'max:255'],
        ]);

        if ($request->hasFile('gambar')) {
            $this->deleteImage($sarana->gambar);
            $validated['gambar'] = $this->storeImage($request->file('gambar'));
        } else {
            unset($validated['gambar']);
        }

        $sarana->update($validated);
        $this->logActivity('ubah', $sarana, 'Memperbarui data sarana');

        return redirect()->route('admin.sarana.index')->with('success', 'Data sarana berhasil diperbarui.');
    }

    public function destroy(DataSaranaPrasarana $sarana)
    {
        $nama = $sarana->nama_sarana;
        $id = $sarana->id;
        $this->deleteImage($sarana->gambar);
        $sarana->delete();
        SaranaActivityLog::create([
            'user_id' => Auth::id(),
            'sarana_id' => $id,
            'action' => 'hapus',
            'nama_sarana' => $nama,
            'description' => 'Menghapus data sarana',
        ]);

        return redirect()->route('admin.sarana.index')->with('success', 'Data sarana berhasil dihapus.');
    }

    private function storeImage(UploadedFile $file): string
    {
        $directory = public_path('images/sarana');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = 'sarana-'.Str::lower(Str::random(16)).'.'.$file->getClientOriginalExtension();
        Storage::disk('public')->putFileAs('sarana', $file, $filename);

        $storedPath = Storage::disk('public')->path('sarana/'.$filename);
        copy($storedPath, $directory.'/'.$filename);

        return 'sarana/'.$filename;
    }

    private function deleteImage(?string $path): void
    {
        if (! $path) {
            return;
        }

        $filename = basename(str_replace('\\', '/', $path));
        $publicImage = public_path('images/sarana/'.$filename);

        if (is_file($publicImage)) {
            unlink($publicImage);
        }

        Storage::disk('public')->delete('sarana/'.$filename);
    }

    public function exportPdf()
    {
        $data = DataSaranaPrasarana::orderBy('id_sarana')->get();
        $html = view('admin.sarana.pdf', compact('data'))->render();

        $options = new Options;
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="laporan-sarana-prasarana.pdf"',
        ]);
    }

    private function logActivity(string $action, DataSaranaPrasarana $sarana, string $description): void
    {
        SaranaActivityLog::create([
            'user_id' => Auth::id(),
            'sarana_id' => $sarana->id,
            'action' => $action,
            'nama_sarana' => $sarana->nama_sarana,
            'description' => $description,
        ]);
    }
}
