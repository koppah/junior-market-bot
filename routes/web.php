<?php

use App\Http\Controllers\AdController;
use App\Http\Controllers\AdminLoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [AdminLoginController::class, 'form'])->name('login');
Route::post('/login', [AdminLoginController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

Route::middleware(function ($request, $next) {
    if (! $request->session()->get('admin_authenticated')) {
        return redirect()->route('login');
    }
    return $next($request);
})->group(function () {
    Route::get('/dashboard', [AdController::class, 'index'])->name('dashboard');
    Route::post('/ads', [AdController::class, 'store'])->name('ads.store');
    Route::patch('/ads/{ad}/status', [AdController::class, 'updateStatus'])->name('ads.status');
    Route::delete('/ads/{ad}', [AdController::class, 'destroy'])->name('ads.destroy');
});
