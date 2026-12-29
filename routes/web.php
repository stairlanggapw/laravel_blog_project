<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index', ['title' => 'Cerita Rakyat']);
});

Route::get('/services', function (){
    return view('services', ['title' => 'Cerita Rakyat']);
});

Route::get('/review', function (){
    return view('review', ['title' => 'Cerita Rakyat']);
});

Route::get('/contact', function (){
    return view('contact', ['title' => 'Cerita Rakyat']);
});

require __DIR__.'/settings.php';