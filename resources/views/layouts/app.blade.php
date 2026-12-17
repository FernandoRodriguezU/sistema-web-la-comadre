{{-- T-07 (HU-03): plantilla base con menu lateral segun rol --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Inicio') · La Comadre</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="contenedor">
    <aside class="lateral">
        <div class="marca"><span class="logo">LC</span> La Comadre</div>
        <div class="cuenta">
            {{ auth()->user()->nombre }}<br>
            <small>{{ ucfirst(auth()->user()->rol) }}</small>
        </div>

        <nav>
            <a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'activo' : '' }}">Inicio</a>

            @if (auth()->user()->esAdministrador())
                <span class="seccion">Administración</span>
                <a href="{{ route('productos.index') }}" class="{{ request()->routeIs('productos.*') ? 'activo' : '' }}">Menú (productos)</a>
                <span class="pendiente">Reportes · Sprint 3</span>
            @endif

            <span class="seccion">Caja</span>
            <span class="pendiente">Pedidos · Sprint 2</span>
            <span class="pendiente">Ventas · Sprint 2</span>
            <span class="pendiente">Fichas · Sprint 2</span>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="salir">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </aside>

    <main class="principal">
        @if (session('ok'))
            <div class="alerta ok">{{ session('ok') }}</div>
        @endif
        @if (session('error'))
            <div class="alerta error">{{ session('error') }}</div>
        @endif

        @yield('contenido')
    </main>
</div>
</body>
</html>
