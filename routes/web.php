<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\GoogleController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/index.php', [HomeController::class, 'index']);
Route::get('/aboutpage.php', [HomeController::class, 'about'])->name('about');
Route::get('/contactpage.php', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact-submit', [HomeController::class, 'submitContact'])->name('contact.submit');
Route::get('/servicepage.php', [HomeController::class, 'service'])->name('service');
Route::get('/teampage.php', [HomeController::class, 'team'])->name('team');
Route::get('/projectpage.php', [HomeController::class, 'project'])->name('project');
Route::get('/projectDetail.php/{id}', [HomeController::class, 'projectDetail'])->name('projectDetail');

// Google login
Route::get('/google_login.php', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');
Route::get('/logout.php', [GoogleController::class, 'logout'])->name('logout');

// Admin panel routes
