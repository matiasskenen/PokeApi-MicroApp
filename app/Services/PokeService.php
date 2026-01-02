<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PokeService
{
    public function getPokemon(string $name)
    {
        $response = Http::get("https://pokeapi.co/api/v2/pokemon/{$name}");

        if($response->successful())
        {
            return $response->json();
        }
        
        return null;
    }
}