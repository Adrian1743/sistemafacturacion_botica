@extends('layouts.botica')

@section('titulo', 'Consultas')

@section('contenido')
    <h1 class="h3 mb-3">Consultas y reportes</h1>

    @php
        $tabs = [
            'ventas'     => 'Ventas del periodo',
            'clientes'   => 'Compras por cliente',
            'articulos'  => 'Ventas por artículo',
            'inventario' => 'Inventario',
        ];
    @endphp

    <ul class="nav nav-tabs mb-3">
        @foreach ($tabs as $clave => $nombre)
            <li class="nav-item">
                <a class="nav-link {{ $tab === $clave ? 'active' : '' }}"
                   href="{{ route('consultas.index', ['tab' => $clave] + request()->only(['desde', 'hasta'])) }}">{{ $nombre }}</a>
            </li>
        @endforeach
    </ul>

    @if ($errors->any())
        <div class="alert alert-danger">Revise los filtros: alguna fecha o valor no es válido.</div>
    @endif

    {{-- Filtros --}}
    <form method="GET" action="{{ route('consultas.index') }}" class="row g-2 align-items-end mb-4">
        <input type="hidden" name="tab" value="{{ $tab }}">

        @if ($tab === 'inventario')
            <div class="col-md-3">
                <label class="form-label small mb-0">Alertar con stock igual o menor a</label>
                <input type="number" name="umbral" min="0" step="1" value="{{ $umbral }}" class="form-control">
            </div>
        @else
            <div class="col-md-3">
                <label class="form-label small mb-0">Desde</label>
                <input type="date" name="desde" value="{{ request('desde') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-0">Hasta</label>
                <input type="date" name="hasta" value="{{ request('hasta') }}" class="form-control">
            </div>
        @endif

        <div class="col-auto">
            <button class="btn btn-success">Consultar</button>
            <a href="{{ route('consultas.index', ['tab' => $tab]) }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

    {{-- ===================== VENTAS ===================== --}}
    @if ($tab === 'ventas')
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card text-center shadow-sm"><div class="card-body">
                    <div class="h3 mb-0">{{ $resumen->n }}</div>
                    <div class="text-muted">Facturas emitidas</div>
                </div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card text-center shadow-sm"><div class="card-body">
                    <div class="h3 mb-0">S/ {{ number_format((float) $resumen->total - (float) $resumen->iva) }}</div>
                    <div class="text-muted">Subtotal</div>
                </div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card text-center shadow-sm"><div class="card-body">
                    <div class="h3 mb-0">S/ {{ number_format((float) $resumen->iva) }}</div>
                    <div class="text-muted">IVA</div>
                </div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card text-center shadow-sm border-success"><div class="card-body">
                    <div class="h3 mb-0 text-success">S/ {{ number_format((float) $resumen->total) }}</div>
                    <div class="text-muted">Total vendido</div>
                </div></div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header fw-semibold">Por forma de pago</div>
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Forma de pago</th><th class="text-end">Facturas</th><th class="text-end">Total</th></tr></thead>
                        <tbody>
                        @forelse ($porPago as $fila)
                            <tr>
                                <td>{{ $fila->forma }}</td>
                                <td class="text-end">{{ $fila->n }}</td>
                                <td class="text-end">S/ {{ number_format((float) $fila->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Sin ventas en el periodo.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header fw-semibold">Por día (últimos 31 con ventas)</div>
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Fecha</th><th class="text-end">Facturas</th><th class="text-end">Total</th></tr></thead>
                        <tbody>
                        @forelse ($porDia as $fila)
                            <tr>
                                <td>{{ $fila->dia }}</td>
                                <td class="text-end">{{ $fila->n }}</td>
                                <td class="text-end">S/ {{ number_format((float) $fila->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Sin ventas en el periodo.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    {{-- ===================== CLIENTES ===================== --}}
    @if ($tab === 'clientes')
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Documento</th>
                        <th>Cliente</th>
                        <th class="text-end">Facturas</th>
                        <th class="text-end">Total comprado</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($ranking as $i => $fila)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $fila->Documento }}</td>
                            <td>{{ $fila->Nombres }} {{ $fila->Apellidos }}</td>
                            <td class="text-end">{{ $fila->n }}</td>
                            <td class="text-end fw-semibold">S/ {{ number_format((float) $fila->total) }}</td>
                            <td class="text-end">
                                <a href="{{ route('facturas.index', ['q' => $fila->Documento]) }}" class="btn btn-sm btn-outline-primary">Ver facturas</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Sin compras en el periodo.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- ===================== ARTÍCULOS ===================== --}}
    @if ($tab === 'articulos')
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Cód.</th>
                        <th>Artículo</th>
                        <th class="text-end">Vendidas</th>
                        <th class="text-end">Devueltas</th>
                        <th class="text-end">Importe vendido</th>
                        <th class="text-end">Utilidad bruta aprox.</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($ranking as $fila)
                        <tr>
                            <td>{{ $fila->id_articulo }}</td>
                            <td>{{ $fila->descripcion }}</td>
                            <td class="text-end">{{ $fila->vendidas }}</td>
                            <td class="text-end">
                                @if ($fila->devueltas > 0)
                                    <span class="badge text-bg-warning">{{ $fila->devueltas }}</span>
                                @else
                                    0
                                @endif
                            </td>
                            <td class="text-end">S/ {{ number_format((float) $fila->importe) }}</td>
                            <td class="text-end">S/ {{ number_format((float) $fila->utilidad) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Sin ventas en el periodo.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <p class="small text-muted mt-2">
            Importes sin IVA. La utilidad se calcula con el precio de costo actual de cada artículo.
        </p>
    @endif

    {{-- ===================== INVENTARIO ===================== --}}
    @if ($tab === 'inventario')
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card text-center shadow-sm"><div class="card-body">
                    <div class="h3 mb-0">{{ number_format((float) $resumen->unidades) }}</div>
                    <div class="text-muted">Unidades en stock ({{ $resumen->n }} artículos)</div>
                </div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card text-center shadow-sm"><div class="card-body">
                    <div class="h3 mb-0">S/ {{ number_format((float) $resumen->costo) }}</div>
                    <div class="text-muted">Valor a precio de costo</div>
                </div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card text-center shadow-sm"><div class="card-body">
                    <div class="h3 mb-0">S/ {{ number_format((float) $resumen->venta) }}</div>
                    <div class="text-muted">Valor a precio de venta</div>
                </div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card text-center shadow-sm border-success"><div class="card-body">
                    <div class="h3 mb-0 text-success">S/ {{ number_format((float) $resumen->venta - (float) $resumen->costo) }}</div>
                    <div class="text-muted">Utilidad potencial</div>
                </div></div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header fw-semibold">Por tipo de artículo</div>
                    <table class="table table-sm mb-0">
                        <thead>
                        <tr>
                            <th>Tipo</th>
                            <th class="text-end">Artículos</th>
                            <th class="text-end">Unidades</th>
                            <th class="text-end">Valor costo</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($porTipo as $fila)
                            <tr>
                                <td>{{ $fila->tipo }}</td>
                                <td class="text-end">{{ $fila->n }}</td>
                                <td class="text-end">{{ number_format((float) $fila->unidades) }}</td>
                                <td class="text-end">S/ {{ number_format((float) $fila->costo) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header fw-semibold bg-warning-subtle">Reposición: stock de {{ $umbral }} o menos</div>
                    <table class="table table-sm mb-0">
                        <thead>
                        <tr><th>Artículo</th><th>Proveedor</th><th class="text-end">Stock</th><th></th></tr>
                        </thead>
                        <tbody>
                        @forelse ($bajoStock as $articulo)
                            <tr>
                                <td>{{ $articulo->descripcion }}</td>
                                <td>{{ $articulo->proveedor->Nombre_comercial ?? '—' }}</td>
                                <td class="text-end"><span class="badge text-bg-danger">{{ $articulo->stock }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('articulos.stock', $articulo) }}" class="btn btn-sm btn-outline-success">Reponer</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No hay artículos por reponer.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection
