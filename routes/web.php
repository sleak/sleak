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

if (! function_exists('wp_get_environment_type') || wp_get_environment_type() !== 'production') {
    Route::view('styleguide', 'styleguide')->name('styleguide');
}
