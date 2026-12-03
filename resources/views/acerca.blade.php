@extends('layouts.botica')

@section('titulo', 'Acerca de')

@section('contenido')
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <h1 class="h3 text-success mb-1">{{ config('farmacia.nombre_negocio') }}</h1>
            <p class="lead mb-3">{{ config('farmacia.nombre_sistema') }}</p>

            <p>
                Aplicación web para la gestión de una botica o farmacia: registro de clientes, proveedores y
                artículos, control de stock, facturación con cálculo automático de IVA, devoluciones y consultas
                de ventas e inventario.
            </p>

            <dl class="row mb-0">
                <dt class="col-sm-3">Institución</dt>
                <dd class="col-sm-9">{{ config('farmacia.institucion') }}</dd>

                <dt class="col-sm-3">Carrera</dt>
                <dd class="col-sm-9">{{ config('farmacia.carrera') }}</dd>

                <dt class="col-sm-3">Módulo</dt>
                <dd class="col-sm-9">{{ config('farmacia.modulo') }}</dd>

                <dt class="col-sm-3">Unidad didáctica</dt>
                <dd class="col-sm-9">{{ config('farmacia.unidad') }}</dd>

                <dt class="col-sm-3">Tecnologías</dt>
                <dd class="col-sm-9">
                    Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }} · MySQL · Bootstrap 5
                </dd>
            </dl>
        </div>
    </div>

    <h2 class="h4 mb-3">Autores</h2>
    <div class="row g-3 mb-4">
        @foreach (config('farmacia.autores') as $autor)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3"
                             style="width: 64px; height: 64px; font-size: 1.6rem;">
                            {{ mb_strtoupper(mb_substr($autor['nombre'], 0, 1)) }}
                        </div>
                        <h3 class="h6 mb-1">{{ $autor['nombre'] }}</h3>
                        <div class="text-success fw-semibold small mb-2">{{ $autor['cargo'] }}</div>
                        <p class="small text-muted mb-0">{{ $autor['funciones'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card shadow-sm">
        <div class="card-body text-center small text-muted">
            © {{ date('Y') }} {{ collect(config('farmacia.autores'))->pluck('nombre')->join(', ', ' y ') }}.<br>
            Todos los derechos reservados. Proyecto académico desarrollado en {{ config('farmacia.institucion') }}.
        </div>
    </div>
@endsection
