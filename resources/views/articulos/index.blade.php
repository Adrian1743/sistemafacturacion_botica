@extends('layouts.botica')

@section('titulo', 'Artículos')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Artículos e inventario</h1>
        <a href="{{ route('articulos.create') }}" class="btn btn-success">+ Nuevo artículo</a>
    </div>

    <form method="GET" action="{{ route('articulos.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="Buscar por descripción">
        </div>
        <div class="col-md-3">
            <select name="tipo" class="form-select">
                <option value="">Todos los tipos</option>
                @foreach ($tipos as $tipo)
                    <option value="{{ $tipo->id_tipoarticulo }}" @selected(request('tipo') == $tipo->id_tipoarticulo)>
                        {{ $tipo->descripcion_articulo }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="bajo" value="1" id="bajo" @checked(request()->boolean('bajo'))>
                <label class="form-check-label" for="bajo">Solo stock bajo (10 o menos)</label>
            </div>
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-success">Filtrar</button>
            @if (request()->hasAny(['q', 'tipo', 'bajo']))
                <a href="{{ route('articulos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            @endif
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Cód.</th>
                    <th>Descripción</th>
                    <th>Tipo</th>
                    <th>Proveedor</th>
                    <th class="text-end">P. costo</th>
                    <th class="text-end">P. venta</th>
                    <th class="text-end">Stock</th>
                    <th>Ingreso</th>
                    <th class="text-end">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($articulos as $articulo)
                    <tr>
                        <td>{{ $articulo->id_articulo }}</td>
                        <td>{{ $articulo->descripcion }}</td>
                        <td>{{ $articulo->tipoArticulo->descripcion_articulo ?? '—' }}</td>
                        <td>{{ $articulo->proveedor->Nombre_comercial ?? '—' }}</td>
                        <td class="text-end">S/ {{ number_format($articulo->precio_costo) }}</td>
                        <td class="text-end">S/ {{ number_format($articulo->precio_venta) }}</td>
                        <td class="text-end">
                            @if ($articulo->stock <= 10)
                                <span class="badge text-bg-danger">{{ $articulo->stock }}</span>
                            @else
                                <span class="badge text-bg-success">{{ $articulo->stock }}</span>
                            @endif
                        </td>
                        <td>{{ $articulo->fecha_ingreso }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('articulos.stock', $articulo) }}" class="btn btn-sm btn-outline-success">Stock</a>
                            <a href="{{ route('articulos.edit', $articulo) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form action="{{ route('articulos.destroy', $articulo) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este artículo?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No se encontraron artículos.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $articulos->links() }}</div>
@endsection
