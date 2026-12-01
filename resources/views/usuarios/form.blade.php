@extends('layouts.app')

@section('title', $usuario->exists ? 'Editar usuario' : 'Nuevo usuario')

@section('content')
<div class="card">
    <h1>{{ $usuario->exists ? 'Editar usuario' : 'Nuevo usuario' }}</h1>

    <form method="POST" action="{{ $usuario->exists ? route('usuarios.update', $usuario) : route('usuarios.store') }}">
        @csrf
        @if ($usuario->exists)
            @method('PUT')
        @endif

        <label for="name">Nombre *</label>
        <input type="text" id="name" name="name" maxlength="120" value="{{ old('name', $usuario->name) }}" required>

        <label for="email">Correo electrónico *</label>
        <input type="email" id="email" name="email" value="{{ old('email', $usuario->email) }}" required>

        <label for="role_id">Rol *</label>
        <select id="role_id" name="role_id" required>
            @foreach ($roles as $rol)
                <option value="{{ $rol->id }}" @selected(old('role_id', $usuario->role_id) == $rol->id)>{{ $rol->nombre }}</option>
            @endforeach
        </select>

        <label for="password">Contraseña {{ $usuario->exists ? '(dejar vacío para no cambiarla)' : '*' }}</label>
        <input type="password" id="password" name="password" @if (!$usuario->exists) required @endif minlength="8">

        <label class="checkbox">
            <input type="checkbox" name="activo" value="1" @checked(old('activo', $usuario->activo))> Activo
        </label>

        <p>
            <button type="submit" class="btn">Guardar</button>
            <a class="btn secondary" href="{{ route('usuarios.index') }}">Cancelar</a>
        </p>
    </form>
</div>
@endsection
