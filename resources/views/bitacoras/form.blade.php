@extends('layouts.app')

@section('title', $bitacora->exists ? 'Editar bitácora' : 'Nueva bitácora')

@section('content')
<div class="card">
    <h1>{{ $bitacora->exists ? 'Editar bitácora' : 'Registrar bitácora' }}</h1>

    <form method="POST" action="{{ $bitacora->exists ? route('bitacoras.update', $bitacora) : route('bitacoras.store') }}">
        @csrf
        @if ($bitacora->exists)
            @method('PUT')
        @endif

        <label for="equipo_id">Equipo *</label>
        <select id="equipo_id" name="equipo_id" required>
            <option value="">Seleccione un equipo</option>
            @foreach ($equipos as $equipo)
                <option value="{{ $equipo->id }}" @selected(old('equipo_id', $bitacora->equipo_id) == $equipo->id)>{{ $equipo->codigo }} — {{ $equipo->nombre }}</option>
            @endforeach
        </select>

        <label for="fecha">Fecha *</label>
        <input type="date" id="fecha" name="fecha" value="{{ old('fecha', $bitacora->fecha?->format('Y-m-d')) }}" required>

        <label for="turno">Turno *</label>
        <select id="turno" name="turno" required>
            @foreach ($turnos as $clave => $etiqueta)
                <option value="{{ $clave }}" @selected(old('turno', $bitacora->turno) === $clave)>{{ $etiqueta }}</option>
            @endforeach
        </select>

        <label for="tipo">Tipo de registro *</label>
        <select id="tipo" name="tipo" required>
            @foreach ($tipos as $clave => $etiqueta)
                <option value="{{ $clave }}" @selected(old('tipo', $bitacora->tipo) === $clave)>{{ $etiqueta }}</option>
            @endforeach
        </select>

        <label for="titulo">Título *</label>
        <input type="text" id="titulo" name="titulo" maxlength="120" value="{{ old('titulo', $bitacora->titulo) }}" required>

        <label for="descripcion">Descripción *</label>
        <textarea id="descripcion" name="descripcion" maxlength="1000" required>{{ old('descripcion', $bitacora->descripcion) }}</textarea>

        <label for="estado">Estado *</label>
        <select id="estado" name="estado" required>
            @foreach ($estados as $clave => $etiqueta)
                <option value="{{ $clave }}" @selected(old('estado', $bitacora->estado) === $clave)>{{ $etiqueta }}</option>
            @endforeach
        </select>

        <p>
            <button type="submit" class="btn">Guardar</button>
            <a class="btn secondary" href="{{ route('bitacoras.index') }}">Cancelar</a>
        </p>
    </form>
</div>
@endsection
