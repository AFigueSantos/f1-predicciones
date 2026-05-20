<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Crear Nueva Carrera') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                <form action="{{ route('carreras.store') }}" method="POST">
                    @csrf
                    @include('carreras._form', ['carrera' => new App\Models\Carrera()])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
