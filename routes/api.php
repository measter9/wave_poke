<?php

use App\Http\Controllers\BannedController;
use App\Http\Controllers\CreatePokemonController;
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
        Route::post('/', 'pokemonInfo');
    });


Route::controller(CreatePokemonController::class)
    ->middleware('secret.key')
    ->prefix('custom')
    ->group(function () {
        Route::get('/','readAll');
        Route::get('/{pokemon_id}', 'read');
        Route::post('/', 'create');
        Route::delete('/{pokemon_id}', 'delete');
    });
