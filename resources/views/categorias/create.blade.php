@extends('layouts.app')

@section('titulo', 'Nueva categoría')

@section('contenido')

    <h2>Registrar nueva categoría</h2>

    <p>Completa los datos para registrar una categoría.</p>

    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf

        @include('categorias._form', [
            'boton' => 'Registrar categoría'
        ])
    </form>

@endsection
