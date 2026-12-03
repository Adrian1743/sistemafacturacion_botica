@extends('layouts.botica')

@section('titulo', 'Editar proveedor')

@section('contenido')
    <h1 class="h3 mb-3">Editar proveedor</h1>
    <div class="card shadow-sm"><div class="card-body">
        @include('proveedores._form')
    </div></div>
@endsection
