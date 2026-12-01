@extends('layouts.app')

@section('title', 'Bitácoras')

@section('content')
<div class="card">
    <h1>Bitácoras</h1>

    <form method="GET" action="{{ route('bitacoras.index') }}" class="filtros">
        <div class="campo">
            <label for="fecha_desde">Desde</label>
            <input type="date" id="fecha_desde" name="fecha_desde" value="{{ $filtros['fecha_desde'] ?? '' }}">
        </div>
        <div class="campo">
            <label for="fecha_hasta">Hasta</label>
            <input type="date" id="fecha_hasta" name="fecha_hasta" value="{{ $filtros['fecha_hasta'] ?? '' }}">
        </div>
        <div class="campo">
            <label for="equipo_id">Equipo</label>
            <select id="equipo_id" name="equipo_id">
                <option value="">Todos</option>
                @foreach ($equipos as $equipo)
                    <option value="{{ $equipo->id }}" @selected(($filtros['equipo_id'] ?? '') == $equipo->id)>{{ $equipo->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="campo">
            <label for="tipo">Tipo</label>
            <select id="tipo" name="tipo">
                <option value="">Todos</option>
                @foreach ($tipos as $clave => $etiqueta)
                    <option value="{{ $clave }}" @selected(($filtros['tipo'] ?? '') === $clave)>{{ $etiqueta }}</option>
                @endforeach
            </select>
        </div>
        <div class="campo">
            <label for="estado">Estado</label>
            <select id="estado" name="estado">
                <option value="">Todos</option>
                @foreach ($estados as $clave => $etiqueta)
                    <option value="{{ $clave }}" @selected(($filtros['estado'] ?? '') === $clave)>{{ $etiqueta }}</option>
                @endforeach
            </select>
        </div>
        <div class="campo">
            <label for="busqueda">Buscar</label>
            <input type="text" id="busqueda" name="busqueda" placeholder="Título o descripción" value="{{ $filtros['busqueda'] ?? '' }}">
        </div>
        <div class="acciones">
            <button type="submit" class="btn">Filtrar</button>
            <a class="btn secondary" href="{{ route('bitacoras.index') }}">Limpiar</a>
        </div>
    </form>

    <p><a class="btn" href="{{ route('bitacoras.create') }}">Nueva bitácora</a></p>

    <table>
        <thead>
            <tr><th>Fecha</th><th>Equipo</th><th>Título</th><th>Tipo</th><th>Estado</th><th>Registrado por</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($bitacoras as $b)
            <tr>
                <td>{{ $b->fecha->format('Y-m-d') }}</td>
                <td>{{ $b->equipo?->nombre }}</td>
                <td><a href="{{ route('bitacoras.show', $b) }}">{{ $b->titulo }}</a></td>
                <td>{{ $tipos[$b->tipo] ?? $b->tipo }}</td>
                <td><span class="badge {{ $b->estado }}">{{ $estados[$b->estado] ?? $b->estado }}</span></td>
                <td>{{ $b->user?->name }}</td>
                <td><a class="btn small secondary" href="{{ route('bitacoras.edit', $b) }}">Editar</a></td>
            </tr>
        @empty
            <tr><td colspan="7">No hay registros para los filtros seleccionados.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="paginacion">{{ $bitacoras->links() }}</div>
</div>
@endsection
