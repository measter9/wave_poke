<?php

use App\Http\Controllers\BannedController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
