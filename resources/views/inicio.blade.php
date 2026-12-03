@extends('layouts.botica')

@section('titulo', 'Inicio')

@section('contenido')
    <h1 class="h3 mb-4">Panel de control</h1>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body">
                <div class="display-6">{{ $totalClientes }}</div>
                <div class="text-muted">Clientes</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body">
                <div class="display-6">{{ $totalArticulos }}</div>
                <div class="text-muted">Artículos</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body">
                <div class="display-6">{{ $totalProveedores }}</div>
                <div class="text-muted">Proveedores</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body">
                <div class="display-6">{{ $totalFacturas }}</div>
                <div class="text-muted">Facturas</div>
            </div></div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-warning-subtle fw-semibold">Alerta de reposición (stock de 10 o menos)</div>
        <div class="card-body p-0">
            @if ($bajoStock->isEmpty())
                <p class="p-3 mb-0 text-muted">No hay artículos con stock bajo.</p>
            @else
                <table class="table table-sm mb-0">
                    <thead><tr><th>Artículo</th><th class="text-end">Stock</th></tr></thead>
                    <tbody>
                    @foreach ($bajoStock as $articulo)
                        <tr>
                            <td>{{ $articulo->descripcion }}</td>
                            <td class="text-end"><span class="badge text-bg-danger">{{ $articulo->stock }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection
