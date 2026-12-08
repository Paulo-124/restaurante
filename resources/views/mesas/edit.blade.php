@extends('layouts.app')

@section('titulo', 'Editar mesa')

@section('contenido')
<div class="container">

    <h1>Editar mesa {{ $mesa->codigo }}</h1>

    <p>Modifica el código o la capacidad de la mesa.</p>

    <form action="{{ route('mesas.update', $mesa) }}" method="POST">
        @csrf
        @method('PUT')

        @include('mesas._form', [
            'mesa' => $mesa,
            'textoBoton' => 'Guardar cambios'
        ])
    </form>

</div>
@endsection
