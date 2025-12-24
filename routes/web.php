<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Products\ProductIndex;
use App\Livewire\Categories\CategoryIndex;
use App\Livewire\Transactions\TransactionIndex;
use App\Livewire\Pos\PosIndex;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', Login::class)->name('login');
});

// Auth routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/products', ProductIndex::class)->name('products.index');
    Route::get('/categories', CategoryIndex::class)->name('categories.index');
    Route::get('/transactions', TransactionIndex::class)->name('transactions.index');
    Route::get('/pos', PosIndex::class)->name('pos.index');
    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});