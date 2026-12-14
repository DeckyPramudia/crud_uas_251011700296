<?php

use App\Http\Controllers\DataSaranaPrasaranaController;
use App\Models\DataSaranaPrasarana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $data = DataSaranaPrasarana::latest()->get();

    return view('public.home', compact('data'));
})->name('home');

Route::get('/data-sarana', function () {
    $query = DataSaranaPrasarana::query();

    if (request()->filled('q')) {
        $search = request()->string('q');
        $query->where(function ($builder) use ($search) {
            $builder->where('nama_sarana', 'like', '%'.$search.'%')
                ->orWhere('lokasi', 'like', '%'.$search.'%')
                ->orWhere('id_sarana', 'like', '%'.$search.'%');
        });
    }

    if (request()->filled('kondisi')) {
        $query->where('kondisi', request()->string('kondisi'));
    }

    $data = $query->orderBy('nama_sarana')->get();

    return view('public.data', compact('data'));
})->name('public.data');

Route::get('/data-sarana/{sarana}', function (DataSaranaPrasarana $sarana) {
    return view('public.show', compact('sarana'));
})->name('public.show');

Route::view('/tentang', 'public.about')->name('public.about');
Route::view('/kontak', 'public.contact')->name('public.contact');

Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest')->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'username' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        return redirect()->intended(route('admin.sarana.index'));
    }

    return back()->withErrors(['username' => 'Username atau password salah.'])->onlyInput('username');
})->middleware('guest');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('sarana', DataSaranaPrasaranaController::class)
        ->parameters(['sarana' => 'sarana']);
    Route::get('laporan/pdf', [DataSaranaPrasaranaController::class, 'exportPdf'])
        ->name('sarana.export-pdf');
});
