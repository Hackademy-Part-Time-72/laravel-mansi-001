<?php

use Illuminate\Support\Facades\Route;

// $url = 'http://127.0.0.1:8000/ciccio';

// $dominio = 'http://127.0.0.1:8000';
// $uri = '/ciccio';

Route::get('/', function () {
    return view('welcome');
});


Route::get('ciccio', function () {
    return view('ciccio');
});
