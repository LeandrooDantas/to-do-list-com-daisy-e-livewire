<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Todolist;

Route::prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {
        require __DIR__ . '/dashboard/products.php';
    });

Route::get('', Todolist::class)->name('todolist');
