@extends('layouts.app')

@section('titulo', 'Acceso denegado')

@section('contenido')

    <h1>403 - Acceso denegado</h1>

    <p>
        No tienes permisos suficientes para acceder a esta sección.
    </p>

    <a href="{{ route('inicio') }}" role="button">
        Volver al inicio
    </a>

@endsection
