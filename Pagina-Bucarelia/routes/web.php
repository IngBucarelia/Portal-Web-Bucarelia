<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers;
use App\Http\Controllers\InicioController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/





Route::controller(InicioController::class)->group(function () {
    Route::get('/', [InicioController::class, 'inicio'])->name('ini');
    Route::get('somos', [InicioController::class, 'quienes_somos'])->name('quienes_somos');
    Route::get('historia', [InicioController::class, 'historia'])->name('his');
    Route::get('equipo',[InicioController::class,'equipo'])->name('equipo');
    Route::get('estructuraorganizacional', [InicioController::class, 'estructuraorganizacional'])->name('org');
    Route::get('contactanos', [InicioController::class, 'contactanos']);
    // noticias
    Route::get('noticias', [InicioController::class,'noticias'])->name('noticias');



    
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
