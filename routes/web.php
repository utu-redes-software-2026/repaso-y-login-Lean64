<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|---------------------------------------
| Página principal
|---------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|---------------------------------------
| Dashboard (Breeze)
| Solo usuarios logueados
|---------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|---------------------------------------
| RUTA PROTEGIDA (LO QUE TE PIDEN)
| Solo usuarios autenticados pueden entrar
|---------------------------------------
*/
Route::middleware(['auth'])->get('/panel', function () {
    return view('panel');
});

/*
|---------------------------------------
| Rutas de perfil (Breeze)
|---------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';