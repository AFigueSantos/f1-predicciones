<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label for="nombre" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $carrera->nombre) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-900 dark:border-gray-600 dark:text-gray-300">
        @error('nombre')
            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="circuito" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Circuito</label>
        <input type="text" name="circuito" id="circuito" value="{{ old('circuito', $carrera->circuito) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-900 dark:border-gray-600 dark:text-gray-300">
        @error('circuito')
            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="fecha" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Fecha</label>
        <input type="datetime-local" name="fecha" id="fecha" value="{{ old('fecha', $carrera->fecha ? $carrera->fecha->format('Y-m-d\TH:i') : '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-900 dark:border-gray-600 dark:text-gray-300">
        @error('fecha')
            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
        @enderror
    </div>
    <div class="flex items-center">
        <input type="checkbox" name="is_sprint" id="is_sprint" value="1" @checked(old('is_sprint', $carrera->is_sprint)) class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-900 dark:border-gray-600">
        <label for="is_sprint" class="ml-2 block font-medium text-sm text-gray-700 dark:text-gray-300">Es Sprint?</label>
    </div>
</div>

<div class="flex justify-end mt-6">
    <a href="{{ route('carreras.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2">
        Cancelar
    </a>
    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        Guardar
    </button>
</div>
