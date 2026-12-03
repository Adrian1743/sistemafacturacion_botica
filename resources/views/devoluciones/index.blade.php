@extends('layouts.botica')

@section('titulo', 'Devoluciones')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Devoluciones</h1>
        <a href="{{ route('facturas.index') }}" class="btn btn-outline-success">Buscar factura para devolver</a>
    </div>

    <form method="GET" action="{{ route('devoluciones.index') }}" class="row g-2 align-items-end mb-3">
        <div class="col-md-4">
            <label class="form-label small mb-0">Factura, artículo o cliente</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="N.º de factura, artículo, documento o nombre">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-0">Desde</label>
            <input type="date" name="desde" value="{{ request('desde') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-0">Hasta</label>
            <input type="date" name="hasta" value="{{ request('hasta') }}" class="form-control">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-success">Filtrar</button>
            @if (request()->hasAny(['q', 'desde', 'hasta']))
                <a href="{{ route('devoluciones.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            @endif
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Factura</th>
                    <th>Cliente</th>
                    <th>Artículo</th>
                    <th class="text-end">Cantidad</th>
                    <th>Motivo</th>
                    <th class="text-end">Importe devuelto</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($devoluciones as $d)
                    <tr>
                        <td>{{ $d->Fecha_devolucion }}</td>
                        <td><a href="{{ route('facturas.show', $d->cod_detallefactura) }}">{{ $d->cod_detallefactura }}</a></td>
                        <td>{{ $d->Nombres }} {{ $d->Apellidos }}</td>
                        <td>{{ $d->descripcion }}</td>
                        <td class="text-end">{{ $d->cantidad }}</td>
                        <td>{{ $d->Motivo }}</td>
                        <td class="text-end">S/ {{ number_format((float) $d->importe) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron devoluciones.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $devoluciones->links() }}</div>
    <p class="small text-muted mt-2">El importe devuelto se calcula sin IVA, con el precio unitario de la factura original.</p>
@endsection
