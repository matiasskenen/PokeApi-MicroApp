<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokebusca | Inicio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <nav class="bg-white border-b border-gray-200 py-4">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center shadow-sm">
                    <div class="w-3 h-3 bg-white rounded-full border border-gray-800"></div>
                </div>
                <span class="text-xl font-extrabold tracking-tight text-gray-900">Poke<span class="text-red-600">Busca</span></span>
            </div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center px-6 py-12">
        <div class="max-w-3xl w-full text-center">
            <div class="mb-10">
                <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 mb-4 tracking-tight">
                    Encuentra a tu <span class="text-red-600">Pokemon</span> favorito.
                </h1>
                <p class="text-lg text-gray-600 max-w-xl mx-auto">
                    Busca información detallada sobre habilidades, tipos y estadísticas en la base de datos oficial.
                </p>
            </div>

            <form action="/buscar" method="GET" class="relative max-w-2xl mx-auto">
                <div class="relative group">
                    <input
                        type="text"
                        name="nombre"
                        required
                        placeholder="Introduce el nombre o ID (EJ: Pikachu o 25)"
                        class="w-full pl-6 pr-32 py-5 bg-white border-2 border-gray-200 rounded-2xl text-gray-900 text-lg shadow-xl focus:outline-none focus:border-red-500 transition-all">

                    <button type="submit" class="absolute right-2 top-2 bottom-2 px-6 bg-red-600 text-white font-bold rounded-xl hover:bg-red-700 transition-all">
                        Buscar
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>