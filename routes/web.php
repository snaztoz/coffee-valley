<?php

use App\Http\Controllers\BeanController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UploadController;
use App\Models\Bean;
use Illuminate\Support\Facades\Route;

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('authenticate');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout']);

    Route::get('/', function () {
        $bean = Bean::where('price', '>', 0)->first();

        return view('home', compact('bean'));
    });

    Route::get('/catalogue', [BeanController::class, 'index']);

    Route::resource('distributors', DistributorController::class)->except(['show', 'destroy']);

    Route::resource('uploads', UploadController::class)->only(['create', 'store']);
});
