<?php

use App\Http\Controllers\BannedController;
use App\Http\Controllers\InfoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::controller(BannedController::class)
    ->middleware('secret.key')
    ->prefix('banned')
    ->group(function () {
    Route::get('/', 'showBannedPokemons');
    Route::post('/', 'addBannedPokemon');
    Route::delete('/{pokemon_id}', 'removeBannedPokemon');
});

Route::controller(InfoController::class)
    ->prefix('info')
    ->group(function () {
        Route::get('/', 'pokemonInfo');
    });
