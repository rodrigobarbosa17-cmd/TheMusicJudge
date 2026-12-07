<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\ListeningStatusController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

// Páginas públicas
Route::get('/', HomeController::class)->name('home');
Route::get('/buscar', [SearchController::class, 'index'])->name('search');
Route::get('/albuns/deezer/{deezerId}', [AlbumController::class, 'import'])
    ->whereNumber('deezerId')->name('albums.import');
Route::get('/albuns/{album}', [AlbumController::class, 'show'])
    ->whereNumber('album')->name('albums.show');
Route::get('/usuarios/{user}', [ProfileController::class, 'show'])
    ->whereNumber('user')->name('profile.show');

// Só para quem NÃO está logado
Route::middleware('guest')->group(function () {
    Route::get('/entrar', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/entrar', [AuthController::class, 'login']);
    Route::get('/cadastro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/cadastro', [AuthController::class, 'register']);
});

// Só para quem está logado
Route::middleware('auth')->group(function () {
    Route::post('/sair', [AuthController::class, 'logout'])->name('logout');

    Route::post('/avaliacoes', [RatingController::class, 'store'])->name('ratings.store');
    Route::delete('/avaliacoes/{rating}', [RatingController::class, 'destroy'])->name('ratings.destroy');

    Route::post('/progresso', [ListeningStatusController::class, 'store'])->name('status.store');
    Route::delete('/progresso/{status}', [ListeningStatusController::class, 'destroy'])->name('status.destroy');

    Route::get('/biblioteca', [LibraryController::class, 'index'])->name('library');

    Route::get('/recomendacoes', [RecommendationController::class, 'index'])->name('recommendations.index');
    Route::post('/recomendacoes', [RecommendationController::class, 'store'])->name('recommendations.store');
});
