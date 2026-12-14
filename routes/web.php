<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaranaController;

Route::get('/', fn () => redirect()->route('saranas.index'));
Route::resource('saranas', SaranaController::class)->except(['show']);
