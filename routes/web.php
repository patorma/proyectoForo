<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ThreadController;
use App\Livewire\ShowThread;
use App\Livewire\ShowThreads;
use Illuminate\Support\Facades\Route;



Route::get('/', ShowThreads::class)
    ->middleware('auth')
    ->name('dashboard');
//{thread}' para que se haga una búsqueda en la bd
Route::get('/thread/{thread}', ShowThread::class)
    ->middleware('auth')
    ->name('thread');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //se quiere trabajar con todas las rutas respecto al crud exepto
    Route::resource('threads',ThreadController::class)->except([
        'show', 'index','destroy'
    ]);
});

require __DIR__.'/auth.php';
