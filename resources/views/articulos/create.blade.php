@extends('layouts.botica')

@section('titulo', 'Nuevo artículo')

@section('contenido')
    <h1 class="h3 mb-3">Registrar artículo</h1>
    <div class="card shadow-sm"><div class="card-body">
        @include('articulos._form')
    </div></div>
@endsection
