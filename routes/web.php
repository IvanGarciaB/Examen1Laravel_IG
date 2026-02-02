<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductIGController;

Route::get('/', function () {
    return redirect()->route('products_ig.index');
});

Route::resource('productos-ig', ProductIGController::class)
    ->names('products_ig');
