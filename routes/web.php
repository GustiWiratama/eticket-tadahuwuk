<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/pesan-tiket', function () {
    return view('tiket.index');
})->name('tiket.index'); 