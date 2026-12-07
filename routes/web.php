<?php
require __DIR__ . '/auth.php';

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/home', fn() => view('home'))->name('home');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
// Route::get('/projects/{project}', [PortfolioController::class, 'show'])->name('projects.show');
Route::get('/projects/{project:slug}', [PortfolioController::class, 'show'])
    ->name('projects.show');

Route::get('/education', fn() => view('education'))->name('education');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::prefix('post')->name('post.')->middleware('auth')->group(function () {
    Route::resource('dashboard', DashboardController::class);
    Route::resource('projects', ProjectController::class);
});
Route::get('/contact', [ContactController::class, 'create'])->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

Route::prefix('post')->name('post.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('dashboard', DashboardController::class);
    Route::resource('projects', ProjectController::class);
});
