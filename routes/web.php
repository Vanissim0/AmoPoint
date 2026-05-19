<?php

use App\Http\Controllers\ApiRecordController;
use App\Http\Controllers\StatsAuthController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/jokes', [ApiRecordController::class, 'index'])->name('api.jokes.index');

Route::options('/api/visits', [VisitController::class, 'options']);
Route::post('/api/visits', [VisitController::class, 'store'])->name('api.visits.store');

Route::get('/stats/login', [StatsAuthController::class, 'showLogin'])->name('stats.login');
Route::post('/stats/login', [StatsAuthController::class, 'login'])->name('stats.login.submit');
Route::post('/stats/logout', [StatsAuthController::class, 'logout'])->name('stats.logout');

Route::get('/stats', [StatsController::class, 'index'])
    ->middleware('stats.auth')
    ->name('stats.index');
