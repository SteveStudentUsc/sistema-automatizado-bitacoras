@extends('layouts.app')

@section('title', 'Detalle de bitácora')

@section('content')
<div class="card">
    <h1>{{ $bitacora->titulo }}</h1>

    <table>
        <tbody>
            <tr><th>Equipo</th><td>{{ $bitacora->equipo?->codigo }} — {{ $bitacora->equipo?->nombre }}</td></tr>
            <tr><th>Fecha</th><td>{{ $bitacora->fecha->format('Y-m-d') }}</td></tr>
            <tr><th>Turno</th><td>{{ \App\Models\Bitacora::TURNOS[$bitacora->turno] ?? $bitacora->turno }}</td></tr>
            <tr><th>Tipo</th><td>{{ \App\Models\Bitacora::TIPOS[$bitacora->tipo] ?? $bitacora->tipo }}</td></tr>
            <tr><th>Estado</th><td><span class="badge {{ $bitacora->estado }}">{{ \App\Models\Bitacora::ESTADOS[$bitacora->estado] ?? $bitacora->estado }}</span></td></tr>
            <tr><th>Registrado por</th><td>{{ $bitacora->user?->name }}</td></tr>
            <tr><th>Descripción</th><td>{{ $bitacora->descripcion }}</td></tr>
        </tbody>
    </table>

    <p>
        <a class="btn" href="{{ route('bitacoras.edit', $bitacora) }}">Editar</a>
        <a class="btn secondary" href="{{ route('bitacoras.index') }}">Volver</a>
        @if (auth()->user()->tieneRol(\App\Models\Role::ADMINISTRADOR))
            <form method="POST" action="{{ route('bitacoras.destroy', $bitacora) }}" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn danger" onclick="return confirm('¿Eliminar esta bitácora?')">Eliminar</button>
            </form>
        @endif
    </p>
</div>

<div class="card">
    <h2>Historial de cambios</h2>
    <table>
        <thead><tr><th>Fecha</th><th>Acción</th><th>Usuario</th><th>Detalles</th></tr></thead>
        <tbody>
        @forelse ($bitacora->auditorias as $aud)
            <tr>
                <td>{{ $aud->created_at->format('Y-m-d H:i') }}</td>
                <td>{{ ucfirst($aud->accion) }}</td>
                <td>{{ $aud->user?->name }}</td>
                <td>{{ $aud->detalles }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Sin movimientos registrados.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
