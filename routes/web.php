<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MusicController;

Route::get('/', function () {
    return redirect('/music');
});

Route::resource('music', MusicController::class);
