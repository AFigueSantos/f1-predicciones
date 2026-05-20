<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>F1 Predictions</title>
    {{-- Aquí podrías enlazar tu CSS, por ejemplo con Vite: @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <style>
        body { font-family: sans-serif; line-height: 1.6; margin: 2rem; }
        .container { max-width: 800px; margin: auto; }
        .links a { display: inline-block; margin: 0.5rem; padding: 0.8rem 1.2rem; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; }
        .links a:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bienvenido a F1 Predictions</h1>

        @auth
            {{-- Contenido para usuarios autenticados --}}
            <p>Hola, <strong>{{ Auth::user()->name }}</strong>. ¿Listo para hacer tus predicciones?</p>
            <div class="links">
                <a href="{{ route('predicciones.create') }}">Hacer una Predicción</a>
                <a href="{{ route('predicciones.index') }}">Mis Predicciones</a>
                <a href="{{ route('ranking.index') }}">Ver Ranking</a>
            </div>
        @else
            {{-- Contenido para invitados --}}
            <p>Por favor, inicia sesión o regístrate para participar.</p>
            <div class="links">
                {{-- Asumiendo que tendrás rutas de login y registro más adelante --}}
                <a href="{{ route('login') }}">Iniciar Sesión</a>
                <a href="{{ route('register') }}">Registrarse</a>
            </div>
        @endauth
    </div>
</body>
</html>
