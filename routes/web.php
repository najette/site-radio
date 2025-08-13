<?php

use App\Models\Article;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;

// Pages publiques
Route::get('/', function () {
    // On récupère les 3 ou 4 derniers articles
    $articles = Article::latest()->take(4)->get();
    return view('home', compact('articles'));
})->name('home');

Route::get('/articles', function () {
    $articles = Article::orderBy('created_at', 'desc')->get();
    return view('articles', compact('articles'));
})->name('articles');


Route::get('/sports', function () {
    return view('sports', [
        'newsApiKey' => env('MEDIASTACK_API_KEY'),
    ]);
})->name('sports');
Route::get('/international', function () {
    return view('international', [
        'newsApiKey' => env('MEDIASTACK_API_KEY'),
    ]);
})->name('international');
Route::get('/local', function () {
    return view('local', [
        'newsApiKey' => env('MEDIASTACK_API_KEY'),
    ]);
})->name('local');

Route::get('/economy', function () {
    return view('economy', [
        'newsApiKey' => env('MEDIASTACK_API_KEY'),
    ]);
})->name('economy');

Route::get('/meteo', function () {
    return view('meteo', [
        'apiKey' => env('WEATHER_API_KEY'),
    ]);
})->name('meteo');

Route::view('/directo', 'directo')->name('directo');
Route::view('/contact', 'contact')->name('contact');
Route::post('/contact', [AdminController::class, 'send'])->name('contact.send');
// Dashboard protégé
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes profil protégées
Route::middleware('auth')->group(function () {
    Route::get('/articles/list', [ArticleController::class, 'index'])->name('articles.list');
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::get('/articles/{article}/show', [ArticleController::class, 'show'])->name('articles.show');
    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');

    Route::post('/articles/store', [ArticleController::class, 'store'])->name('articles.store');
    Route::put('/articles/{article}/update', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}/destroy', [ArticleController::class, 'destroy'])->name('articles.destroy');
});


Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

// Routes admin articles
Route::prefix('admin')->group(function () {
    Route::resource('articles', ArticleController::class)->except(['show']);
});


require __DIR__ . '/auth.php';
