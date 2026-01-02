<?php

namespace App\Http\Controllers;
use App\Services\PokeService;

use Illuminate\Http\Request;

class PokeController extends Controller
{
    //
    protected $pokeService;
    public function __construct(PokeService $pokeService)
    {
        $this->pokeService = $pokeService;
    }

    public function show($name)
    {
        $pokemon = $this->pokeService->getPokemon($name);

        if(!$pokemon)
        {
            return abort(404, 'Pokemon no encontrado en la api externa');
        }

        return view('pokemon', compact('pokemon'));
    }
}
