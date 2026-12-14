<?php

namespace App\Http\Controllers;

use App\Models\Sarana;
use Illuminate\Http\Request;

class SaranaController extends Controller
{
    public function index()
    {
        $saranas = Sarana::latest()->paginate(10);
        return view('saranas.index', compact('saranas'));
    }

    public function create()
    {
        return view('saranas.create');
    }

    public function store(Request $request)
    {
        Sarana::create($this->validateData($request));
        return redirect()->route('saranas.index')->with('success', 'Data sarana berhasil ditambahkan.');
    }

    public function edit(Sarana $sarana)
    {
        return view('saranas.edit', compact('sarana'));
    }

    public function update(Request $request, Sarana $sarana)
    {
        $sarana->update($this->validateData($request));
        return redirect()->route('saranas.index')->with('success', 'Data sarana berhasil diperbarui.');
    }

    public function destroy(Sarana $sarana)
    {
        $sarana->delete();
        return redirect()->route('saranas.index')->with('success', 'Data sarana berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'id_sarana' => 'nullable|string|max:50',
            'nama' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'lokasi' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'keterangan' => 'nullable|string|max:500',
        ]);
    }
}
