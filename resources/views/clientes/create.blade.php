@extends('layouts.botica')

@section('titulo', 'Nuevo cliente')

@section('contenido')
    <h1 class="h3 mb-3">Registrar cliente</h1>
    <div class="card shadow-sm"><div class="card-body">
        @if (!empty($desdeVenta))
            <input type="hidden" name="desde_venta" value="1">
        @endif
        @include('clientes._form')
    </div></div>
@endsection