<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ContactFormController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SongController;
use Illuminate\Support\Facades\Route;

// Página inicial -> Catálogo de Álbuns (público)
Route::get('/', [AlbumController::class, 'index'])->name('albums.index');

// Formulário de Contacto (público)
Route::get('/contact', [ContactFormController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactFormController::class, 'store'])->name('contact.store');

// Rotas exclusivas para Administradores (colocadas antes de /albums/{album} para não haver conflito)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/albums/create', [AlbumController::class, 'create'])->name('albums.create');
    Route::post('/albums', [AlbumController::class, 'store'])->name('albums.store');
    Route::get('/albums/{album}/edit', [AlbumController::class, 'edit'])->name('albums.edit');
    Route::put('/albums/{album}', [AlbumController::class, 'update'])->name('albums.update');
    Route::delete('/albums/{album}', [AlbumController::class, 'destroy'])->name('albums.destroy');

    Route::post('/albums/{album}/songs', [SongController::class, 'store'])->name('songs.store');
    Route::get('/songs/{song}/edit', [SongController::class, 'edit'])->name('songs.edit');
    Route::put('/songs/{song}', [SongController::class, 'update'])->name('songs.update');
    Route::delete('/songs/{song}', [SongController::class, 'destroy'])->name('songs.destroy');
});

// Detalhe de um álbum e faixas (público)
Route::get('/albums/{album}', [AlbumController::class, 'show'])->name('albums.show');

// Rotas para Utilizadores Autenticados (Playlist e Perfil)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('albums.index');
    })->name('dashboard');

    Route::get('/playlist', [PlaylistController::class, 'index'])->name('playlist.index');
    Route::post('/playlist/{song}', [PlaylistController::class, 'store'])->name('playlist.store');
    Route::delete('/playlist/{song}', [PlaylistController::class, 'destroy'])->name('playlist.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
