<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Comparación de Predicciones: ') }} {{ $carrera->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Resultado real de la carrera --}}
            <div class="bg-white shadow-md rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Resultado Real</h3>
                <table class="min-w-full border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">P1</th>
                            <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">P2</th>
                            <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">P3</th>
                            <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Safety Car</th>
                            <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Abandono</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-yellow-50 font-semibold">
                            <td class="border border-gray-300 px-4 py-2">{{ $carrera->resultado->pilotoP1->nombre_piloto }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $carrera->resultado->pilotoP2->nombre_piloto }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $carrera->resultado->pilotoP3->nombre_piloto }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $carrera->resultado->safety_car ? 'Sí' : 'No' }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $carrera->resultado->pilotoAbandono->nombre_piloto ?? 'N/A' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Predicciones de cada participante --}}
            <div class="bg-white shadow-md rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Predicciones de los Participantes</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Participante</th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">P1</th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">P2</th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">P3</th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Safety Car</th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Abandono</th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Puntos</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $resultado = $carrera->resultado; @endphp
                            @forelse ($predicciones as $prediccion)
                                <tr>
                                    <td class="border border-gray-300 px-4 py-2 font-medium">{{ $prediccion->participante->participante }}</td>
                                    <td class="border border-gray-300 px-4 py-2 {{ $prediccion->p1_piloto_id == $resultado->p1_piloto_id ? 'bg-green-100' : '' }}">
                                        {{ $prediccion->pilotoP1->nombre_piloto }}
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 {{ $prediccion->p2_piloto_id == $resultado->p2_piloto_id ? 'bg-green-100' : '' }}">
                                        {{ $prediccion->pilotoP2->nombre_piloto }}
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 {{ $prediccion->p3_piloto_id == $resultado->p3_piloto_id ? 'bg-green-100' : '' }}">
                                        {{ $prediccion->pilotoP3->nombre_piloto }}
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 {{ $prediccion->safety_car == $resultado->safety_car ? 'bg-green-100' : '' }}">
                                        {{ $prediccion->safety_car ? 'Sí' : 'No' }}
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 {{ $prediccion->abandono_piloto_id && $prediccion->abandono_piloto_id == $resultado->abandono_piloto_id ? 'bg-green-100' : '' }}">
                                        {{ $prediccion->pilotoAbandono->nombre_piloto ?? 'N/A' }}
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 font-bold text-center">{{ $prediccion->puntos_obtenidos }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="border border-gray-300 px-4 py-2 text-center text-gray-500">
                                        No hay predicciones registradas para esta carrera.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <p class="text-xs text-gray-500 mt-3">Las celdas resaltadas en verde indican acierto exacto respecto al resultado real.</p>
            </div>

            <div class="mt-4">
                <a href="{{ route('resultados.index') }}" class="text-indigo-600 hover:text-indigo-900">&larr; Volver a Resultados</a>
            </div>

        </div>
    </div>
</x-app-layout>