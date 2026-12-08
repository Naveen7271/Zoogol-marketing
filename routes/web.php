<?php

use App\Http\Controllers\PageController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/why-zoogol', [PageController::class, 'whyZoogol'])->name('why-zoogol');
Route::get('/how-to-start', [PageController::class, 'howToStart'])->name('how-to-start');
Route::get('/how-zoogol-works', [PageController::class, 'howZoogolWorks'])->name('how-zoogol-works');
Route::get('/refer-and-earn', [PageController::class, 'referAndEarn'])->name('refer-and-earn');
Route::get('/about-us', [PageController::class, 'aboutUs'])->name('about-us');
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');

Route::get('/login', function (): RedirectResponse {
    return redirect()->away(config('services.zoogol.login_url'));
})->name('login');

Route::get('/register', function (): RedirectResponse {
    return redirect()->away(config('services.zoogol.register_url'));
})->name('register');
