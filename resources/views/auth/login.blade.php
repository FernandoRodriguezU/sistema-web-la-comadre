{{-- T-03 (HU-01): vista de inicio de sesion --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar · La Comadre</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="fondo-login">
<main class="tarjeta-login">
    <span class="logo">LC</span>
    <h1>La Comadre</h1>
    <p class="sub">Sistema de pedidos y ventas</p>

    @if (session('ok'))
        <div class="alerta ok">{{ session('ok') }}</div>
    @endif
    @if ($errors->any())
        <div class="alerta error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.ingresar') }}">
        @csrf
        <label for="usuario">Usuario</label>
        <input id="usuario" name="usuario" value="{{ old('usuario') }}" autocomplete="username" required autofocus>

        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>

        <button type="submit" class="boton primario ancho">Ingresar</button>
    </form>
</main>
</body>
</html>
