@extends('layouts.app')

@section('titulo', 'Registrar mesa')

@section('contenido')
<div class="container">

    <h1>Registrar nueva mesa</h1>

    <p>Completa los datos para registrar una nueva mesa en el restaurante.</p>

    <form action="{{ route('mesas.store') }}" method="POST">

        @csrf

        @include('mesas._form', [
            'textoBoton' => 'Registrar mesa'
        ])

    </form>

</div>
@endsection
