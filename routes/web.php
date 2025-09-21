<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/redis/{tarek}', function ($tarek) {
    Cache::put('name', $tarek, 600);
    return Cache::get('name');
});
