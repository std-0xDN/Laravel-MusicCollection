<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AlbumController::class, 'index'])->name('home');

Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/albums/create', [AlbumController::class, 'create'])->name('albums.create');
    Route::post('/albums', [AlbumController::class, 'store'])->name('albums.store');
    Route::get('/albums/{album}/edit', [AlbumController::class, 'edit'])->name('albums.edit');
    Route::put('/albums/{album}', [AlbumController::class, 'update'])->name('albums.update');
    Route::delete('/albums/{album}', [AlbumController::class, 'destroy'])->name('albums.destroy');
    Route::post('/albums/{album}/tags', [AlbumController::class, 'addTag'])->name('albums.tags.add');
    Route::delete('/albums/{album}/tags/{tag}', [AlbumController::class, 'removeTag'])->name('albums.tags.remove');

    Route::scopeBindings()->group(function () {
        Route::get('/albums/{album}/songs/create', [SongController::class, 'create'])->name('albums.songs.create');
        Route::post('/albums/{album}/songs', [SongController::class, 'store'])->name('albums.songs.store');
        Route::get('/albums/{album}/songs/{song}/edit', [SongController::class, 'edit'])->name('albums.songs.edit');
        Route::put('/albums/{album}/songs/{song}', [SongController::class, 'update'])->name('albums.songs.update');
        Route::delete('/albums/{album}/songs/{song}', [SongController::class, 'destroy'])->name('albums.songs.destroy');
    });

    Route::get('/tags/create', [TagController::class, 'create'])->name('tags.create');
    Route::post('/tags', [TagController::class, 'store'])->name('tags.store');
    Route::get('/tags/{tag}/edit', [TagController::class, 'edit'])->name('tags.edit');
    Route::put('/tags/{tag}', [TagController::class, 'update'])->name('tags.update');
    Route::delete('/tags/{tag}', [TagController::class, 'destroy'])->name('tags.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/playlists/create', [PlaylistController::class, 'create'])->name('playlists.create');
    Route::post('/playlists', [PlaylistController::class, 'store'])->name('playlists.store');
    Route::get('/playlists/{playlist}/edit', [PlaylistController::class, 'edit'])->name('playlists.edit');
    Route::put('/playlists/{playlist}', [PlaylistController::class, 'update'])->name('playlists.update');
    Route::delete('/playlists/{playlist}', [PlaylistController::class, 'destroy'])->name('playlists.destroy');

    Route::post('/playlists/{playlist}/like', [PlaylistController::class, 'toggleLike'])->name('playlists.like');
    Route::post('/playlists/add-album', [PlaylistController::class, 'addAlbum'])->name('playlists.albums.add');
    Route::delete('/playlists/{playlist}/albums/{album}', [PlaylistController::class, 'removeAlbum'])->name('playlists.albums.remove');
    Route::post('/playlists/add-song', [PlaylistController::class, 'addSong'])->name('playlists.songs.add');
    Route::delete('/playlists/{playlist}/songs/{song}', [PlaylistController::class, 'removeSong'])->name('playlists.songs.remove');
    
    Route::get('/liked', [PlaylistController::class, 'liked'])->name('playlists.liked');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/albums', [AlbumController::class, 'index'])->name('albums.index');
Route::get('/albums/random', [AlbumController::class, 'random'])->name('albums.random');
Route::get('/albums/{album}', [AlbumController::class, 'show'])->name('albums.show');
Route::scopeBindings()->get('/albums/{album}/songs/{song}', [SongController::class, 'show'])->name('albums.songs.show');

Route::get('/tags', [TagController::class, 'index'])->name('tags.index');
Route::get('/tags/{tag}/albums', [TagController::class, 'albums'])->name('tags.albums');

Route::get('/playlists', [PlaylistController::class, 'index'])->name('playlists.index');
Route::get('/playlists/{playlist}', [PlaylistController::class, 'show'])->name('playlists.show');

require __DIR__.'/auth.php';
