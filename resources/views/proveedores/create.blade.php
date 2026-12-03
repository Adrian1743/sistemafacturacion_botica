@extends('layouts.botica')

@section('titulo', 'Nuevo proveedor')

@section('contenido')
    <h1 class="h3 mb-3">Registrar proveedor</h1>
    <div class="card shadow-sm"><div class="card-body">
        @include('proveedores._form')
    </div></div>
@endsection
