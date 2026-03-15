<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\SurveyController;

Route::get('/', [AppController::class, 'homepage'])->name('homepage');
Route::get('/about', [AppController::class, 'about']);
Route::get('/women', [ProductController::class, 'women'])->name('catalog.women');
Route::get('/men', [ProductController::class, 'men'])->name('catalog.men');
Route::get('/kids', [ProductController::class, 'kids'])->name('catalog.kids');
Route::get('/uni', [ProductController::class, 'uni'])->name('catalog.uni');
Route::get('/contact', [ContactController::class, 'contact']);
//Для надсилання даних з форми у базу
Route::post('/contact', [ContactController::class, 'sendContactForm']);

Route::get('/catalog', [AppController::class, 'catalog'])->name('catalog');
//Для сторінок товарів
Route::get('/catalog/{id}', [ProductController::class,'show'])->name('show');

Route::post('/select-category', [ProductController::class, 'selectCategory'])->name('selectCategory');

Route::post('/reviews', [ReviewController::class, 'store']);
//Для надсилання відгуків
Route::get('/reviews', [ReviewController::class, 'index']);

Route::get('/survey', [SurveyController::class, 'index'])->name('survey.index');
Route::post('/survey/results', [SurveyController::class, 'results'])->name('survey.results');

Auth::routes();
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('user.profile');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/messages', [AdminController::class, 'showMessages'])->name('admin.messages');
    Route::resource('admin/tags', TagController::class)->middleware('auth');
    Route::resource('admin/products', ProductsController::class)->middleware('auth');
});

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('admin/reviews', [ReviewController::class, 'adminReviews'])->name('admin.reviews.index');
    Route::post('reviews', [ReviewController::class, 'store']); // Додавання відгуку
    Route::delete('reviews/{id}', [ReviewController::class, 'destroy'])->name('admin.reviews.destroy'); // Видалення відгуку
});

Route::middleware(['auth'])->group(function () {
    Route::post('/favorite/{id}', [FavoriteController::class, 'toggleFavorite'])->name('favorite.toggle');
    Route::get('/profile', [FavoriteController::class, 'profile'])->name('profile');
});


