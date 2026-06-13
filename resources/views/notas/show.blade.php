<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Ver Nota</h2>
    </x-slot>

    <div class="p-6">
        <h3>{{ $nota->titulo }}</h3>
        <p>{{ $nota->contenido }}</p>

        <a href="{{ route('notas.index') }}">Volver</a>
    </div>
</x-app-layout>