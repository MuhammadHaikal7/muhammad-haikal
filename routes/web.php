<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

// Halaman utama langsung diarahkan ke PortfolioController method index
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio');
