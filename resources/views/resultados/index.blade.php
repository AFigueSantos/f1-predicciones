<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Resultados de Carreras') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex justify-end mb-4">
                        <a href="{{ route('resultados.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Añadir Nuevo Resultado
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Carrera</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">P1</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">P2</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">P3</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Safety Car</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Abandono</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($resultados as $resultado)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $resultado->carrera->nombre }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $resultado->pilotoP1->nombre_piloto }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $resultado->pilotoP2->nombre_piloto }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $resultado->pilotoP3->nombre_piloto }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $resultado->safety_car ? 'Sí' : 'No' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $resultado->pilotoAbandono->nombre_piloto ?? 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                            No hay resultados registrados todavía.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $resultados->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
