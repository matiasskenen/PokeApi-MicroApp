<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PokeController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pokemon/{name}', [PokeController::class, 'show']);

Route::get('/buscar', function (Request $request) {
    $nombre = strtolower($request->query('nombre'));
    return redirect("/pokemon/{$nombre}");
    });


