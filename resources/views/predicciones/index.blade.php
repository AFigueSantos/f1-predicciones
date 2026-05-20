<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mis Predicciones') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
                <a href="{{ route('predicciones.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    + Nueva Predicción
                </a>
            </div>

            {{-- Mensaje de éxito después de crear --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if ($predicciones->isEmpty())
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6 text-center">
                    <p class="text-gray-600 dark:text-gray-300">Aún no has realizado ninguna predicción.</p>
                    <p class="text-gray-500 dark:text-gray-400 mt-2">¡Haz clic en "Nueva Predicción" para empezar!</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($predicciones as $prediccion)
                        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6 flex flex-col">
                            <div class="flex-grow">
                                <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-2">{{ $prediccion->carrera->nombre }}</h2>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                                    Fecha de la carrera: {{ \Carbon\Carbon::parse($prediccion->carrera->fecha)->format('d/m/Y') }}
                                </p>
                                
                                <ol class="list-decimal list-inside space-y-2">
                                    <li class="text-gray-700 dark:text-gray-200">
                                        <span class="font-semibold">P1:</span> {{ $prediccion->pilotoP1->nombre_piloto }}
                                    </li>
                                    <li class="text-gray-700 dark:text-gray-200">
                                        <span class="font-semibold">P2:</span> {{ $prediccion->pilotoP2->nombre_piloto }}
                                    </li>
                                    <li class="text-gray-700 dark:text-gray-200">
                                        <span class="font-semibold">P3:</span> {{ $prediccion->pilotoP3->nombre_piloto }}
                                    </li>
                                </ol>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>