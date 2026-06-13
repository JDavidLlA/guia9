<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Crear Nota</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('notas.store') }}" method="POST">
            @csrf

            <label>Título</label><br>
            <input type="text" name="titulo"><br><br>

            <label>Contenido</label><br>
            <textarea name="contenido"></textarea><br><br>

            <button type="submit">Guardar</button>
        </form>
    </div>
</x-app-layout>