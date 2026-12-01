@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<div class="card">
    <h1>Panel de control</h1>
    <p>Resumen del estado de los registros operativos.</p>

    <div class="stats">
        <div class="stat"><div class="num">{{ $stats['bitacoras'] }}</div><div class="lbl">Bitácoras registradas</div></div>
        <div class="stat"><div class="num">{{ $stats['abiertas'] }}</div><div class="lbl">Abiertas</div></div>
        <div class="stat"><div class="num">{{ $stats['en_proceso'] }}</div><div class="lbl">En proceso</div></div>
        <div class="stat"><div class="num">{{ $stats['cerradas'] }}</div><div class="lbl">Cerradas</div></div>
        <div class="stat"><div class="num">{{ $stats['equipos'] }}</div><div class="lbl">Equipos activos</div></div>
        <div class="stat"><div class="num">{{ $stats['usuarios'] }}</div><div class="lbl">Usuarios activos</div></div>
    </div>
</div>

<div class="card">
    <h2>Últimos registros</h2>
    <table>
        <thead><tr><th>Fecha</th><th>Equipo</th><th>Título</th><th>Tipo</th><th>Estado</th></tr></thead>
        <tbody>
        @forelse ($recientes as $b)
            <tr>
                <td>{{ $b->fecha->format('Y-m-d') }}</td>
                <td>{{ $b->equipo?->nombre }}</td>
                <td><a href="{{ route('bitacoras.show', $b) }}">{{ $b->titulo }}</a></td>
                <td>{{ \App\Models\Bitacora::TIPOS[$b->tipo] ?? $b->tipo }}</td>
                <td><span class="badge {{ $b->estado }}">{{ \App\Models\Bitacora::ESTADOS[$b->estado] ?? $b->estado }}</span></td>
            </tr>
        @empty
            <tr><td colspan="5">Aún no hay bitácoras registradas.</td></tr>
        @endforelse
        </tbody>
    </table>
    <p><a class="btn" href="{{ route('bitacoras.create') }}">Nueva bitácora</a></p>
</div>

<div class="card">
    <h2>Distribución por tipo</h2>
    <table>
        <thead><tr><th>Tipo</th><th>Cantidad</th></tr></thead>
        <tbody>
        @foreach ($porTipo as $tipo => $total)
            <tr><td>{{ \App\Models\Bitacora::TIPOS[$tipo] ?? $tipo }}</td><td>{{ $total }}</td></tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
