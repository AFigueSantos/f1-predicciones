<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Crear Predicción') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-4">
                {{-- Botón para cargar la siguiente carrera --}}
                <div class="flex-grow">
                    <button id="load-next-race-btn"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                            @if($proximaCarrera) data-current-race-date="{{ $proximaCarrera->fecha->format('Y-m-d H:i:s') }}" @endif>
                        Cargar Siguiente Carrera
                    </button>
                </div>
                {{-- Enlace a la página de administración para cargar resultados --}}
                <a href="{{ route('resultados.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:border-green-700 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                    Cargar Resultado (Admin)
                </a>
            </div>
            <div class="max-w-3xl mx-auto" id="prediction-form-container">
                {{-- Bloque para mostrar errores de validación --}}
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">¡Ups! Hubo algunos problemas.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($proximaCarrera)
                    @include('predicciones._form', ['proximaCarrera' => $proximaCarrera, 'pilotos' => $pilotos, 'participantes' => $participantes])
                @else
                    @include('predicciones._no_race')
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const loadNextRaceBtn = document.getElementById('load-next-race-btn');
            const predictionFormContainer = document.getElementById('prediction-form-container');

            loadNextRaceBtn.addEventListener('click', function () {
                const button = this;
                const originalText = button.textContent;
                button.textContent = 'Cargando...';
                button.disabled = true;

                // Obtiene la fecha de la carrera actual del atributo data, si existe.
                const currentRaceDate = button.dataset.currentRaceDate;
                let url = new URL("{{ route('predicciones.proximaCarreraAjax') }}");
                if (currentRaceDate) {
                    url.searchParams.append('fecha_actual', currentRaceDate);
                }

                fetch(url)
                    .then(response => {
                        if (response.status === 404 || response.status === 204) {
                            // Si no hay más carreras, mostramos el mensaje de "no hay carreras"
                            return fetch("{{ route('predicciones.noRaceAvailable') }}").then(res => res.text());
                        }
                        if (!response.ok) {
                            throw new Error('La respuesta del servidor no fue exitosa.');
                        }
                        return response.text();
                    })
                    .then(html => {
                        predictionFormContainer.innerHTML = html;
                        // Después de reemplazar el HTML, necesitamos encontrar el nuevo botón y actualizar su data-attribute
                        const newButton = document.getElementById('load-next-race-btn'); // El botón está fuera del container, así que lo reutilizamos
                        const newRaceDateElem = document.querySelector('[data-new-race-date]');
                        if (newRaceDateElem) {
                            button.dataset.currentRaceDate = newRaceDateElem.dataset.newRaceDate;
                        } else {
                            // Si no hay fecha nueva, significa que no hay más carreras.
                            delete button.dataset.currentRaceDate;
                            button.textContent = 'No hay más carreras';
                            button.disabled = true; // Deshabilitamos permanentemente
                        }

                        if (newRaceDateElem) { // Solo re-habilitamos si se cargó una carrera
                            button.textContent = originalText;
                            button.disabled = false;
                        }
                    })
                    .catch(error => {
                        console.error('Error al cargar la siguiente carrera:', error);
                        alert('Ocurrió un error al intentar cargar la siguiente carrera.');
                        button.textContent = originalText;
                        button.disabled = false;
                    });
            });

            // Event delegation for the "Mis Predicciones" button
            document.addEventListener('click', function(event) {
                if (event.target && event.target.id === 'show-predictions-btn') {
                    const button = event.target;
                    button.textContent = 'Predicciones ingresadas';

                    fetch("{{ route('predicciones.all') }}")
                        .then(response => response.text())
                        .then(html => {
                            predictionFormContainer.innerHTML = html;
                        })
                        .catch(error => {
                            console.error('Error al cargar las predicciones:', error);
                            alert('Ocurrió un error al intentar cargar las predicciones.');
                            button.textContent = 'Mis Predicciones';
                        });
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
