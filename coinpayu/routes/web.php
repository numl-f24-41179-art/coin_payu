<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/how-it-works', [HomeController::class, 'howItWorks'])->name('about');

Route::get('/plans', [HomeController::class, 'plans'])->name('plans');

Route::get('/faq', [HomeController::class, 'faq'])->name('faq');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
