<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\ShowController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\TipsController;
use App\Http\Controllers\GovernorateController;

Route::get('/', [SiteController::class, 'home'])->name('home');

Route::get('/sites', [IndexController::class, 'index'])->name('sites.index');

Route::get('/sites/{id}', [ShowController::class, 'show'])->name('sites.show');

Route::get('/tips', [TipsController::class, 'tips'])->name('sites.tips');

Route::get('/governorates', [GovernorateController::class, 'index'])->name('governorates.index');

Route::resource('sites', SiteController::class)->only([
    'edit',
    'update',
    'destroy'
]);
