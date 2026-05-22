<?php

namespace App\Http\Controllers;

use App\Http\Requests\InfoRequest;
use App\Models\Banned;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class InfoController extends Controller
{
    public function pokemonInfo(InfoRequest $request)
    {
        if ($request['pokemon_names']) {
            $requestedPokemon = collect($request['pokemon_names'])->map(fn ($pokemon) => strtolower($pokemon));

            $bannedPokemons = Banned::pluck('name')->map(fn ($pokemon) => strtolower($pokemon));


        } elseif ($request['pokemon_ids']) {
            $requestedPokemon = collect($request['pokemon_ids'])->map(fn ($pokemon) => strtolower($pokemon));

            $bannedPokemons = Banned::pluck('pokeapi_id');

        }else {
            return response('Invalid request',400 );
        }

        $allowedPokemons = $requestedPokemon->reject(fn ($pokemon) => $bannedPokemons->contains($pokemon));

        $res = [];
        foreach ($allowedPokemons as $pokemon) {
            $response = Http::get("https://pokeapi.co/api/v2/pokemon/{$pokemon}");
            if ($response->ok()) {
                $res[] = $response->json();
            }
        }

        return response()->json($res);

    }

}
