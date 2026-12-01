@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="login-wrap">
    <div class="card">
        <h1>Iniciar sesión</h1>
        <p>Registro y consulta de bitácoras industriales.</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password" required>

            <label class="checkbox">
                <input type="checkbox" name="remember" value="1"> Recordarme
            </label>

            <p><button type="submit" class="btn">Ingresar</button></p>
        </form>

        <p class="lbl">Usuarios de prueba: admin@bitacoras.test / supervisor@bitacoras.test / operario@bitacoras.test (contraseña: password)</p>
    </div>
</div>
@endsection
