<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// Style guide route
Route::view('styleguide', 'styleguide')->name('styleguide');

// Search route
Route::get('sok/{query?}', function ($query = null) {
    return view('search', ['query' => $query]);
})
    ->where('query', '[^/]+')
    ->name('search.sv');