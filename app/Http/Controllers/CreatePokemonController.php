<?php

namespace App\Http\Controllers;

use App\Http\Requests\createPokemonRequest;
use App\Models\CustomPokemon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CreatePokemonController extends Controller
{
    public function create(createPokemonRequest $request){
        $pokeapiResponse = Http::get("https://pokeapi.co/api/v2/pokemon/{$request['name']}/");
        $alredyexists = CustomPokemon::where('name', $request['name'])->exists();
        if($pokeapiResponse->ok() || $alredyexists){
            return response("pokemon already exists", 400);
        }
        return CustomPokemon::create([
            'name' => $request['name'],
            'type' => $request['type'],
        ]);

    }
    public function delete($pokemon_id)
    {
        return CustomPokemon::destroy($pokemon_id);
    }

    public function update(createPokemonRequest $request, $id){
        return CustomPokemon::update($id, $request);
    }

    public function read($pokemon_id){
        return CustomPokemon::find($pokemon_id);
    }

    public function readAll(){
        return CustomPokemon::all();
    }
}
