<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\ShowController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\TipsController;
use App\Http\Controllers\GovernorateController;

Route::get('/', [SiteController::class, 'home'])->name('home');

Route::get('/sites', [IndexController::class, 'index'])->name('sites.index');
Route::get('/sites/create', [SiteController::class, 'create'])->name('sites.create');
Route::get('/sites/{id}', [ShowController::class, 'show'])->name('sites.show');

Route::get('/tips', [TipsController::class, 'tips'])->name('sites.tips');

Route::get('/governorates', [GovernorateController::class, 'index'])->name('governorates.index');

Route::get('/sites/create', [SiteController::class, 'create'])->name('sites.create');

Route::post('/sites', [SiteController::class, 'store'])->name('sites.store');

