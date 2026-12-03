<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\MainController::class, "index"])->name("main");

Route::middleware('auth')->prefix("profile")->name("profile.")->group(function(){
    Route::get('/', [App\Http\Controllers\ProfileController::class, "index"])->name("main");
    Route::get('/lots', [App\Http\Controllers\ProfileController::class, "lots"])->name("lots");
    Route::get('/lots/create', [App\Http\Controllers\ProfileController::class, "lots_create"])->name("lots.create");
    Route::post('/lots/store', [App\Http\Controllers\ProfileController::class, "lots_store"])->name("lots.store");

    Route::get('/bids', [App\Http\Controllers\ProfileController::class, "lots"])->name("bids");
    Route::get('/wallet', [App\Http\Controllers\ProfileController::class, "index"])->name("wallet");
    Route::get('/information', [App\Http\Controllers\ProfileController::class, "index"])->name("information");
});

Route::middleware('admin')->prefix("admin")->name("admin.")->group(function(){
    Route::get('/index', [App\Http\Controllers\ProfileController::class, "index"])->name("index");
});