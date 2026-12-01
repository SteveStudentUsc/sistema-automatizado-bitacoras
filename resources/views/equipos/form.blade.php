@extends('layouts.app')

@section('title', $equipo->exists ? 'Editar equipo' : 'Nuevo equipo')

@section('content')
<div class="card">
    <h1>{{ $equipo->exists ? 'Editar equipo' : 'Nuevo equipo' }}</h1>

    <form method="POST" action="{{ $equipo->exists ? route('equipos.update', $equipo) : route('equipos.store') }}">
        @csrf
        @if ($equipo->exists)
            @method('PUT')
        @endif

        <label for="codigo">Código *</label>
        <input type="text" id="codigo" name="codigo" maxlength="30" value="{{ old('codigo', $equipo->codigo) }}" required>

        <label for="nombre">Nombre *</label>
        <input type="text" id="nombre" name="nombre" maxlength="120" value="{{ old('nombre', $equipo->nombre) }}" required>

        <label for="area">Área</label>
        <input type="text" id="area" name="area" maxlength="80" value="{{ old('area', $equipo->area) }}">

        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" maxlength="500">{{ old('descripcion', $equipo->descripcion) }}</textarea>

        <label class="checkbox">
            <input type="checkbox" name="activo" value="1" @checked(old('activo', $equipo->activo))> Activo
        </label>

        <p>
            <button type="submit" class="btn">Guardar</button>
            <a class="btn secondary" href="{{ route('equipos.index') }}">Cancelar</a>
        </p>
    </form>
</div>
@endsection
