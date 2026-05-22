<?php

use App\Http\Controllers\BannedController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::controller(BannedController::class)->prefix('banned')->group(function () {
    Route::get('/', 'showBannedPokemons');
    Route::post('/', 'addBannedPokemon');
    Route::delete('/{pokemon_id}', 'removeBannedPokemon');
});
