<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de bitácoras</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Reporte de bitácoras industriales</h1>
        <p>Generado el {{ now()->format('Y-m-d H:i') }} — Total de registros: {{ $registros->count() }}</p>
        @if (!empty(array_filter($filtros)))
            <p>Filtros aplicados: {{ collect($filtros)->filter()->map(fn ($v, $k) => "$k: $v")->implode(' | ') }}</p>
        @endif

        <table>
            <thead><tr><th>Fecha</th><th>Equipo</th><th>Turno</th><th>Tipo</th><th>Título</th><th>Estado</th></tr></thead>
            <tbody>
            @foreach ($registros as $b)
                <tr>
                    <td>{{ $b->fecha->format('Y-m-d') }}</td>
                    <td>{{ $b->equipo?->nombre }}</td>
                    <td>{{ \App\Models\Bitacora::TURNOS[$b->turno] ?? $b->turno }}</td>
                    <td>{{ \App\Models\Bitacora::TIPOS[$b->tipo] ?? $b->tipo }}</td>
                    <td>{{ $b->titulo }}</td>
                    <td>{{ \App\Models\Bitacora::ESTADOS[$b->estado] ?? $b->estado }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
