@extends('layouts.app')

@section('title', 'Reportes')

@section('content')
<div class="card no-print">
    <h1>Reportes y exportación</h1>

    <form method="GET" action="{{ route('reportes.index') }}" class="filtros">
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
        <div class="acciones">
            <button type="submit" class="btn">Generar</button>
            <a class="btn secondary" href="{{ route('reportes.index') }}">Limpiar</a>
        </div>
    </form>

    <p>
        <a class="btn" href="{{ route('reportes.exportar', $filtros) }}">Exportar CSV</a>
        <a class="btn secondary" href="{{ route('reportes.imprimir', $filtros) }}" target="_blank">Imprimir reporte</a>
    </p>
</div>

<div class="card">
    <h1>Resultados del reporte</h1>
    <p>Total de registros: <strong>{{ $registros->count() }}</strong></p>

    <div class="stats">
        @foreach ($porTipo as $tipo => $total)
            <div class="stat"><div class="num">{{ $total }}</div><div class="lbl">{{ $tipos[$tipo] ?? $tipo }}</div></div>
        @endforeach
        @foreach ($porEstado as $estado => $total)
            <div class="stat"><div class="num">{{ $total }}</div><div class="lbl">{{ $estados[$estado] ?? $estado }}</div></div>
        @endforeach
    </div>

    <table>
        <thead><tr><th>Fecha</th><th>Equipo</th><th>Título</th><th>Tipo</th><th>Estado</th><th>Usuario</th></tr></thead>
        <tbody>
        @forelse ($registros as $b)
            <tr>
                <td>{{ $b->fecha->format('Y-m-d') }}</td>
                <td>{{ $b->equipo?->nombre }}</td>
                <td>{{ $b->titulo }}</td>
                <td>{{ $tipos[$b->tipo] ?? $b->tipo }}</td>
                <td>{{ $estados[$b->estado] ?? $b->estado }}</td>
                <td>{{ $b->user?->name }}</td>
            </tr>
        @empty
            <tr><td colspan="6">No hay datos para los filtros seleccionados.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
