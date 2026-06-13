<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Mis Notas</h2>
    </x-slot>

    <div class="p-6">
        @if(session('success'))
            <p>{{ session('success') }}</p>
        @endif

        @can('crear-notas')
            <a href="{{ route('notas.create') }}">Nueva nota</a>
        @endcan

        @foreach($notas as $nota)
            <div style="margin-top: 15px; padding: 10px; border: 1px solid #ccc;">
                <h3>{{ $nota->titulo }}</h3>
                <p>{{ $nota->contenido }}</p>

                <a href="{{ route('notas.show', $nota) }}">Ver</a>

                @can('editar-notas')
                    <a href="{{ route('notas.edit', $nota) }}">Editar</a>
                @endcan

                @can('eliminar-notas')
                    <form action="{{ route('notas.destroy', $nota) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                @endcan
            </div>
        @endforeach
    </div>
</x-app-layout>