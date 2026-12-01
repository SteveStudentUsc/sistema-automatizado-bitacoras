@extends('layouts.app')

@section('title', 'Equipos')

@section('content')
<div class="card">
    <h1>Equipos</h1>
    <p><a class="btn" href="{{ route('equipos.create') }}">Nuevo equipo</a></p>

    <table>
        <thead><tr><th>Código</th><th>Nombre</th><th>Área</th><th>Estado</th><th>Bitácoras</th><th></th></tr></thead>
        <tbody>
        @forelse ($equipos as $equipo)
            <tr>
                <td>{{ $equipo->codigo }}</td>
                <td>{{ $equipo->nombre }}</td>
                <td>{{ $equipo->area }}</td>
                <td>{{ $equipo->activo ? 'Activo' : 'Inactivo' }}</td>
                <td>{{ $equipo->bitacoras_count }}</td>
                <td>
                    <a class="btn small secondary" href="{{ route('equipos.edit', $equipo) }}">Editar</a>
                    <form method="POST" action="{{ route('equipos.destroy', $equipo) }}" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn small danger" onclick="return confirm('¿Eliminar el equipo?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">No hay equipos registrados.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="paginacion">{{ $equipos->links() }}</div>
</div>
@endsection
