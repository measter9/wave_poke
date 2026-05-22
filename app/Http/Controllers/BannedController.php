<?php

namespace App\Http\Controllers;

use App\Http\Requests\addBannedPokemonRequest;
use App\Models\Banned;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;


class BannedController extends Controller
{
    public function showBannedPokemons()
    {
        return response()->json(Banned::all());
    }

    public function addBannedPokemon(addBannedPokemonRequest $request)
    {
        if ($request['name']) {
            $response = Http::get('https://pokeapi.co/api/v2/pokemon/${name}');
        } else {
            $response = Http::get('https://pokeapi.co/api/v2/pokemon/$pokemon_id');
        }

        if ($response->ok()) {
            Banned::create([
                'name' => $request['body']['name'],
                'pokemon_id' => $response['pokemon']['id'],
            ]);
        } else {
            return response()->isNotFound();
        }
    }

    public function removeBannedPokemon(addBannedPokemonRequest $request){
        if ($request['name']) {
            return Banned::where('name', $request['name'])->delete();
        }else{
            return Banned::where('pokeapi_id', $request['pokemon_id'])->delete();
        }
}
}
