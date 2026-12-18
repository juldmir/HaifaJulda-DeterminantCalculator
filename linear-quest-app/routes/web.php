<?php
use App\Http\Controllers\LinearController as C;
use Illuminate\Support\Facades\Route;

Route::get('/', [C::class, 'home'])->name('home');
Route::get('/materi', [C::class, 'materi'])->name('materi');
Route::match(['get', 'post'], '/kalkulator-2x2', [C::class, 'det2'])->name('det2');
Route::match(['get', 'post'], '/kalkulator-3x3', [C::class, 'det3'])->name('det3');
Route::match(['get', 'post'], '/adjoin-invers', [C::class, 'inv'])->name('inv');
