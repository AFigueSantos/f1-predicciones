<div class="mb-6 p-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
    <h2 class="text-xl font-bold text-gray-700 dark:text-gray-200">
        @if($proximaCarrera->is_sprint)
            Próxima Carrera Sprint: {{ $proximaCarrera->nombre }}
        @else
            Próxima Carrera: {{ $proximaCarrera->nombre }}
        @endif
    </h2>
    <p class="text-gray-600 dark:text-gray-400">Circuito: {{ $proximaCarrera->circuito }}</p>
    <p class="text-gray-600 dark:text-gray-400">Fecha: {{ $proximaCarrera->fecha->format('d/m/Y') }}</p>
</div>

<form action="{{ route('predicciones.store') }}" method="POST" class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
    @csrf {{-- Token de seguridad de Laravel --}}
    <input type="hidden" name="carrera_id" value="{{ $proximaCarrera->id }}">
    <input type="hidden" name="is_sprint" value="{{ $proximaCarrera->is_sprint ? 1 : 0 }}">

    {{-- Selección de Participante --}}
    <div class="mb-4">
        <label for="participante_id" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Participante:</label>
        <select name="participante_id" id="participante_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
            <option value="">-- Selecciona un participante --</option>
            @foreach ($participantes as $participante)
                <option value="{{ $participante->id }}">{{ $participante->participante }}</option>
            @endforeach
        </select>
    </div>

    {{-- Selección para P1 --}}
    <div class="mb-4">
        <label for="p1_piloto_id" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Primer Lugar (P1):</label>
        <select name="p1_piloto_id" id="p1_piloto_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
            <option value="">-- Selecciona un piloto --</option>
            @foreach ($pilotos as $piloto)
                <option value="{{ $piloto->id }}">{{ $piloto->nombre_piloto }}</option>
            @endforeach
        </select>
    </div>

    {{-- Selección para P2 --}}
    <div class="mb-4">
        <label for="p2_piloto_id" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Segundo Lugar (P2):</label>
        <select name="p2_piloto_id" id="p2_piloto_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
            <option value="">-- Selecciona un piloto --</option>
            @foreach ($pilotos as $piloto)
                <option value="{{ $piloto->id }}">{{ $piloto->nombre_piloto }}</option>
            @endforeach
        </select>
    </div>

    {{-- Selección para P3 --}}
    <div class="mb-6">
        <label for="p3_piloto_id" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Tercer Lugar (P3):</label>
        <select name="p3_piloto_id" id="p3_piloto_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
            <option value="">-- Selecciona un piloto --</option>
            @foreach ($pilotos as $piloto)
                <option value="{{ $piloto->id }}">{{ $piloto->nombre_piloto }}</option>
            @endforeach
        </select>
    </div>

    {{-- Checkbox para Safety Car --}}
    <div class="mb-4">
        <label for="safety_car" class="flex items-center text-gray-700 dark:text-gray-300 font-bold">
            <input type="checkbox" name="safety_car" id="safety_car" value="1" class="mr-2 leading-tight">
            <span class="text-sm">¿Habrá Safety Car?</span>
        </label>
    </div>

    {{-- Selección para Piloto que provoca Safety Car --}}
    <div class="mb-4">
        <label for="safety_car_piloto_id" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Piloto que provoca Safety Car (Opcional):</label>
        <select name="safety_car_piloto_id" id="safety_car_piloto_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600">
            <option value="">-- Selecciona un piloto --</option>
            @foreach ($pilotos as $piloto)
                <option value="{{ $piloto->id }}">{{ $piloto->nombre_piloto }}</option>
            @endforeach
        </select>
    </div>

    {{-- Selección para Piloto que Abandona --}}
    <div class="mb-6">
        <label for="abandono_piloto_id" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Piloto que Abandona (Opcional):</label>
        <select name="abandono_piloto_id" id="abandono_piloto_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600">
            <option value="">-- Selecciona un piloto --</option>
            @foreach ($pilotos as $piloto)
                <option value="{{ $piloto->id }}">{{ $piloto->nombre_piloto }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex items-center justify-between">
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
            Guardar Predicción
        </button>
        <button type="button" id="show-predictions-btn" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
            Mis Predicciones
        </button>
    </div>
</form>
