<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Cargar Resultado de Carrera') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    @if(session('success'))
                        <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 border border-green-400 rounded-md p-3">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4">
                            <div class="font-medium text-red-600">{{ __('¡Ups! Algo salió mal.') }}</div>

                            <ul class="mt-3 list-disc list-inside text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($carrerasSinResultado->isEmpty())
                        <div class="text-center py-8">
                            <p class="text-lg text-gray-500">¡Felicidades! Todas las carreras ya tienen un resultado cargado.</p>
                        </div>
                    @else
                        <form method="POST" action="{{ route('resultados.store') }}">
                            @csrf

                            <!-- Selector de Carrera -->
                            <div class="mb-4">
                                <label for="carrera_id" class="block font-medium text-sm text-gray-700">Carrera</label>
                                <select id="carrera_id" name="carrera_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    @foreach ($carrerasSinResultado as $carrera)
                                        <option value="{{ $carrera->id }}">{{ $carrera->nombre }} ({{ $carrera->fecha->format('d/m/Y') }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Podio -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <div>
                                    <label for="p1_piloto_id" class="block font-medium text-sm text-gray-700">1er Puesto (P1)</label>
                                    <select id="p1_piloto_id" name="p1_piloto_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                                        @foreach ($pilotos as $piloto)
                                            <option value="{{ $piloto->id }}">{{ $piloto->nombre_piloto }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="p2_piloto_id" class="block font-medium text-sm text-gray-700">2do Puesto (P2)</label>
                                    <select id="p2_piloto_id" name="p2_piloto_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                                        @foreach ($pilotos as $piloto)
                                            <option value="{{ $piloto->id }}">{{ $piloto->nombre_piloto }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="p3_piloto_id" class="block font-medium text-sm text-gray-700">3er Puesto (P3)</label>
                                    <select id="p3_piloto_id" name="p3_piloto_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                                        @foreach ($pilotos as $piloto)
                                            <option value="{{ $piloto->id }}">{{ $piloto->nombre_piloto }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Otros -->
                            <div class="mb-4">
                                <label for="abandono_piloto_id" class="block font-medium text-sm text-gray-700">Piloto que abandona (Opcional)</label>
                                <select id="abandono_piloto_id" name="abandono_piloto_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                                    <option value="">Ninguno</option>
                                    @foreach ($pilotos as $piloto)
                                        <option value="{{ $piloto->id }}">{{ $piloto->nombre_piloto }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Safety Car -->
                            <div class="block mt-4">
                                <label for="safety_car" class="inline-flex items-center">
                                    <input id="safety_car" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="safety_car" value="1">
                                    <span class="ml-2 text-sm text-gray-600">{{ __('¿Hubo Safety Car?') }}</span>
                                </label>
                            </div>


                            <div class="flex items-center justify-end mt-4">
                                <button type="submit" class="ml-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    Guardar Resultado y Calcular Puntos
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
