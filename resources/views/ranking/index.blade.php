<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ranking de Participantes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">
                <table class="min-w-full border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border border-gray-300 px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Posición</th>
                            <th class="border border-gray-300 px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                            <th class="border border-gray-300 px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Puntos</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($participantes as $participante)
                            <tr class="{{ $loop->iteration == 1 ? 'bg-yellow-50 font-semibold' : '' }}">
                                <td class="border border-gray-300 px-6 py-4 whitespace-nowrap">
                                    {{ $loop->iteration + ($participantes->currentPage() - 1) * $participantes->perPage() }}
                                </td>
                                <td class="border border-gray-300 px-6 py-4 whitespace-nowrap">{{ $participante->participante }}</td>
                                <td class="border border-gray-300 px-6 py-4 whitespace-nowrap">{{ $participante->predicciones_sum_puntos_obtenidos ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="border border-gray-300 px-6 py-4 text-center text-gray-500">
                                    Aún no hay jugadores en el ranking.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $participantes->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>