@extends('layouts.botica')

@section('titulo', 'Editar artículo')

@section('contenido')
    <h1 class="h3 mb-3">Editar artículo</h1>
    <div class="card shadow-sm"><div class="card-body">
        @include('articulos._form')
    </div></div>
@endsection
