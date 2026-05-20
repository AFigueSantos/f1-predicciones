<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking de Jugadores - F1 Predictions</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; margin: 2rem; background-color: #f4f4f4; color: #333; }
        .container { max-width: 800px; margin: auto; background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #1a202c; }
        table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
        th, td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #e2e8f0; }
        tbody tr:nth-child(odd) { background-color: #f7fafc; }
        tbody tr:hover { background-color: #edf2f7; }
        .pagination { margin-top: 1.5rem; display: flex; justify-content: center; }
        .back-link { display: inline-block; margin-top: 1.5rem; color: #007bff; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Ranking de Jugadores</h1>

        <table>
            <thead>
                <tr>
                    <th>Posición</th>
                    <th>Nombre</th>
                    <th>Puntos</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($participantes as $participante)
                    <tr>
                        <td>{{ $loop->iteration + ($participantes->currentPage() - 1) * $participantes->perPage() }}</td>
                        <td>{{ $participante->participante }}</td>
                        <td>{{ $participante->predicciones_sum_puntos_obtenidos ?? 0 }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center;">Aún no hay jugadores en el ranking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $participantes->links() }}
        </div>

        <a href="{{ route('welcome') }}" class="back-link">&larr; Volver al Inicio</a>
    </div>
</body>
</html>
