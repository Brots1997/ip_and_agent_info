<?php

use Illuminate\Support\Facades\Route;

Route::get('/public-home', [\App\Http\Controllers\PublicViewController::class, 'index'])->name('public.home')->middleware('ip.info');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/vendors/{vendor}', [\App\Http\Controllers\VendorController::class, 'show'])
    ->name('vendors.show')
    ->middleware('ip.info');

Route::patch('/visits/tab', [\App\Http\Controllers\VisitController::class, 'updateTab'])
    ->name('visits.tab');
