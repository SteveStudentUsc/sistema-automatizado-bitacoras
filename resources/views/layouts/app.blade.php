<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Bitácoras')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @auth
    <div class="topbar">
        <span class="brand">Sistema de Bitácoras Industriales</span>
        <nav class="nav">
            <a href="{{ route('dashboard') }}">Inicio</a>
            <a href="{{ route('bitacoras.index') }}">Bitácoras</a>
            <a href="{{ route('reportes.index') }}">Reportes</a>
            @if (auth()->user()->tieneRol(\App\Models\Role::ADMINISTRADOR))
                <a href="{{ route('equipos.index') }}">Equipos</a>
                <a href="{{ route('usuarios.index') }}">Usuarios</a>
            @endif
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role?->nombre }})</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn small secondary">Salir</button>
            </form>
        </nav>
    </div>
    @endauth

    <main class="container">
        @if (session('success'))
            <div class="alerta">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alerta error">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alerta error">
                <strong>Revisa los campos:</strong>
                <ul class="errores">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
