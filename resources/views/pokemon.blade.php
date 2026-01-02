<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($pokemon['name']) }} | Pokebusca</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body {font-family: 'Plus Jakarta Sans', sans-serif;}</style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">

        <div class="bg-red-600 p-8 flex justify-center">
            <img src="{{ $pokemon['sprites']['other']['official-artwork']['front_default'] }}" 
                 alt="{{ $pokemon['name'] }}" 
                 class="w-48 h-48 drop-shadow-2xl">
        </div>

        <div class="p-8 text-center">
            <span class="text-sm font-bold text-red-500 uppercase tracking-widest">N° {{ $pokemon['id'] }}</span>
            <h1 class="text-4xl font-extrabold text-gray-900 mt-2">{{ ucfirst($pokemon['name']) }}</h1>

            <div class="flex justify-center gap-2 mt-4">
                @foreach($pokemon['types'] as $type)
                <span class="px-4 py-1 rounded-full bg-gray-100 text-gray-600 text-sm font-semibold border border-gray-200">
                    {{ ucfirst($type['type']['name']) }}
                </span>            
                @endforeach
            </div>

            <div class="grid grid-cols-2 gap-4 mt-8 border-t border-gray-100 pt-6">
                <div>
                    <p class="text-xs text-gray-400 uppercase font-bold">Peso</p>
                    <p class="text-lg font-bold text-gray-700">{{ $pokemon['weight'] / 10 }} kg</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase font-bold">Altura</p>
                    <p class="text-lg font-bold text-gray-700">{{ $pokemon['height'] / 10 }} m</p>
                </div>
            </div>

            <a href="/" class="mt-8 inline-block w-full py-4 bg-gray-900 text-white font-bold rounded-2xl hover:bg-gray-800 transition-all text-center">
                Realizar otra búsqueda
            </a>
        </div>
    </div>
</body>
</html>