@extends('layouts.app')

@section('titulo', 'Editar categoría')

@section('contenido')

    <h2>Editar categoría</h2>

    <p>Modifica los datos de la categoría seleccionada.</p>

    <form action="{{ route('categorias.update', $categoria) }}" method="POST">
        @csrf
        @method('PUT')

        @include('categorias._form', [
            'boton' => 'Actualizar categoría'
        ])
    </form>

@endsection
