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
            $response = Http::get('https://pokeapi.co/api/v2/pokemon/'.$request['name']);
        } else {
            $response = Http::get('https://pokeapi.co/api/v2/pokemon/'.$request['pokemon_id']);
        }

        if ($response->ok()) {
            return Banned::firstOrCreate([
                'name' => $response['name'],
                'pokeapi_id' => $response['order'],
            ]);
        } else {
            return response('pokemon not found', 404);
        }
    }

    public function removeBannedPokemon($pokemon_id){
//        if ($request['name']) {
//            return Banned::where('name', $request['name'])->delete();
//        }else{
//            return Banned::where('pokeapi_id', $request['pokemon_id'])->delete();
//        }
        return Banned::where('pokeapi_id', $pokemon_id)->delete();

}
}
