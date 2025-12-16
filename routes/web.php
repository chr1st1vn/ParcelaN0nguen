<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PortfolioController;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/portafolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portafolio/{item:slug}', [PortfolioController::class, 'show'])->name('portfolio.show');
