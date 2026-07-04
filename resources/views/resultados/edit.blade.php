<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Resultado: ') }} {{ $resultado->carrera->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('resultados.update', $resultado) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Carrera</label>
                        <p class="mt-1 text-gray-900 font-semibold">{{ $resultado->carrera->nombre }}</p>
                    </div>

                    <div class="mb-4">
                        <label for="p1_piloto_id" class="block text-sm font-medium text-gray-700">Puesto 1</label>
                        <select name="p1_piloto_id" id="p1_piloto_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            @foreach ($pilotos as $piloto)
                                <option value="{{ $piloto->id }}" @selected(old('p1_piloto_id', $resultado->p1_piloto_id) == $piloto->id)>
                                    {{ $piloto->nombre_piloto }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="p2_piloto_id" class="block text-sm font-medium text-gray-700">Puesto 2</label>
                        <select name="p2_piloto_id" id="p2_piloto_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            @foreach ($pilotos as $piloto)
                                <option value="{{ $piloto->id }}" @selected(old('p2_piloto_id', $resultado->p2_piloto_id) == $piloto->id)>
                                    {{ $piloto->nombre_piloto }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="p3_piloto_id" class="block text-sm font-medium text-gray-700">Puesto 3</label>
                        <select name="p3_piloto_id" id="p3_piloto_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            @foreach ($pilotos as $piloto)
                                <option value="{{ $piloto->id }}" @selected(old('p3_piloto_id', $resultado->p3_piloto_id) == $piloto->id)>
                                    {{ $piloto->nombre_piloto }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="abandono_piloto_id" class="block text-sm font-medium text-gray-700">Piloto que abandonó (opcional)</label>
                        <select name="abandono_piloto_id" id="abandono_piloto_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Ninguno --</option>
                            @foreach ($pilotos as $piloto)
                                <option value="{{ $piloto->id }}" @selected(old('abandono_piloto_id', $resultado->abandono_piloto_id) == $piloto->id)>
                                    {{ $piloto->nombre_piloto }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6 flex items-center">
                        <input type="checkbox" name="safety_car" id="safety_car" value="1"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                            @checked(old('safety_car', $resultado->safety_car))>
                        <label for="safety_car" class="ml-2 text-sm font-medium text-gray-700">¿Hubo Safety Car?</label>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('resultados.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Cancelar
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Actualizar y Recalcular Puntos
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>