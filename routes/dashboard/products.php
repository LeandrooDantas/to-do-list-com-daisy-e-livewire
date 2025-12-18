<?php

use App\Livewire\Dashboard\Products\Create as ProductCreate;
use App\Livewire\Dashboard\Products\Index as ProductIndex;
use App\Livewire\Dashboard\Products\Update as ProductUpdate;

Route::prefix('products')
    ->name('products.')
    ->group(static function () {
        Route::get('', ProductIndex::class)->name('index');
        Route::get('create', ProductCreate::class)->name('create');
        Route::get('update/{id}', ProductUpdate::class)->name('update');
    });
