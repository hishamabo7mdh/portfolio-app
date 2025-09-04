<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('setting');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

Route::get('/home', function () {
    return view('pages.home');
})->name('home');

Route::get('/welcome', function () {
    return view('pages.welcome');
})->name('welcome');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
