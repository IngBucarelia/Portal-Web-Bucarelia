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

Route::get('/', function () {
    return view('welcome');
});



Route::controller(InicioController::class)->group(function () {
    Route::get('bucarelia/inicio', [InicioController::class, 'inicio'])->name('ini');
    Route::get('bucarelia/nosotros', [InicioController::class, 'nosotros'])->name('nostros');
    Route::get('bucarelia/historia', [InicioController::class, 'historia'])->name('his');
    Route::get('bucarelia/estructuraorganizacional', [InicioController::class, 'estructuraorganizacional'])->name('org');
    Route::get('bucarelia/contactanos', [InicioController::class, 'contactanos']);
    // Agrega más rutas aquí si es necesario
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
