@extends('layouts.botica')

@section('titulo', 'Editar cliente')

@section('contenido')
    <h1 class="h3 mb-3">Editar cliente</h1>
    <div class="card shadow-sm"><div class="card-body">
        @include('clientes._form')
    </div></div>
@endsection
