@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div class="card">
    <h1>Usuarios y roles</h1>
    <p><a class="btn" href="{{ route('usuarios.create') }}">Nuevo usuario</a></p>

    <table>
        <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        @forelse ($usuarios as $usuario)
            <tr>
                <td>{{ $usuario->name }}</td>
                <td>{{ $usuario->email }}</td>
                <td>{{ $usuario->role?->nombre }}</td>
                <td>{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</td>
                <td>
                    <a class="btn small secondary" href="{{ route('usuarios.edit', $usuario) }}">Editar</a>
                    <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn small danger" onclick="return confirm('¿Eliminar el usuario?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No hay usuarios registrados.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="paginacion">{{ $usuarios->links() }}</div>
</div>
@endsection
