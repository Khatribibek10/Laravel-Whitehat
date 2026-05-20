<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/aboutpage', [HomeController::class, 'about'])->name('about');
Route::get('/contactpage', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact-submit', [HomeController::class, 'submitContact'])->name('contact.submit');
Route::get('/servicepage', [HomeController::class, 'service'])->name('service');
Route::get('/teampage', [HomeController::class, 'team'])->name('team');
Route::get('/projectpage', [HomeController::class, 'project'])->name('project');
Route::get('/project/{portfolio:slug}', [HomeController::class, 'projectDetail'])->name('projectDetail');
Route::get('/project-item/{project:slug}', [HomeController::class, 'singleProject'])->name('singleProject');

// Google login
Route::get('/google_login', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');
Route::get('/logout', [GoogleController::class, 'logout'])->name('logout');
