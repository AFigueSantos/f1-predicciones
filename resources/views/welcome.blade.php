<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>F1 Predictions - Tu Pódium Semanal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Scripts y Estilos (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="relative min-h-screen bg-gray-900">
        {{-- Imagen de fondo --}}
        {{-- CAMBIA ESTA URL por una imagen de F1 que te guste. Puedes buscar en unsplash.com o pexels.com --}}
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1721490731152-0502ec72a150?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nzl8fGZvcm11bGElMjAxfGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=500');"></div>
        
        {{-- Capa oscura semitransparente para mejorar la legibilidad del texto --}}
        <div class="absolute inset-0 bg-black opacity-60"></div>

        {{-- Contenido centrado --}}
        <div class="relative min-h-screen flex flex-col items-center justify-center text-center text-white p-6">
            
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-4" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">
                F1 Predictions
            </h1>

            <p class="text-lg md:text-2xl font-light mb-8 max-w-2xl" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">
                Demuestra tu conocimiento de la Fórmula 1. Predice el pódium de cada carrera y compite contra tus amigos.
            </p>

            <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-lg text-lg transition duration-300">Ir al Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="bg-gray-700 hover:bg-gray-600 text-white font-bold py-3 px-8 rounded-lg text-lg transition duration-300">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-lg text-lg transition duration-300">Registrarse</a>
                @endauth
            </div>
        </div>
    </div>
</body>
</html>