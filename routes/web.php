<?php



use App\Http\Controllers\CategoriaController;

use Illuminate\Support\Facades\Route;

use Inertia\Inertia;

use Laravel\Fortify\Features;



Route::get('/', function () {

  return Inertia::render('Welcome', [

    'canRegister' => Features::enabled(Features::registration()),

  ]);

})->name('home');



Route::get('dashboard', function () {

  return Inertia::render('HolaMundo');

})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('contador', function () {

  return Inertia::render('Contador');

})->middleware(['auth', 'verified'])->name('contador');



//inertiajs

Route::get('categoria', function () {

  return Inertia::render('Categoria');

})->middleware(['auth', 'verified'])->name('categoria');





Route::get('categorias-data',[CategoriaController::class, 'listarCategoria']);









require __DIR__.'/settings.php';

