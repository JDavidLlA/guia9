<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Editar Nota</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('notas.update', $nota) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Título</label><br>
            <input type="text" name="titulo" value="{{ $nota->titulo }}"><br><br>

            <label>Contenido</label><br>
            <textarea name="contenido">{{ $nota->contenido }}</textarea><br><br>

            <button type="submit">Actualizar</button>
        </form>
    </div>
</x-app-layout>