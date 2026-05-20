<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $database = config('storage');
    ['products' => $products] = $database;
 return view('pages.server-side', compact('products'));
});


Route::get('/client-side', function () {
    return view('pages.client-side');
});
