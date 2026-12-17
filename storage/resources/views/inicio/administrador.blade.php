@extends('layouts.app')
@section('titulo', 'Inicio del Administrador')

@section('contenido')
    <h1>Inicio del Administrador</h1>
    <p>Bienvenido, {{ auth()->user()->nombre }}. Desde el menú lateral puede administrar el catálogo del menú.</p>

    <div class="tarjetas">
        <div class="tarjeta"><span class="numero">{{ $totalProductos }}</span> productos registrados</div>
        <div class="tarjeta"><span class="numero">{{ $productosActivos }}</span> productos activos</div>
    </div>

    <a href="{{ route('productos.index') }}" class="boton primario">Ir al menú</a>
@endsection
