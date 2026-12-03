@extends('layouts.botica')

@section('titulo', 'Proveedores')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Proveedores y distribuidoras</h1>
        <a href="{{ route('proveedores.create') }}" class="btn btn-success">+ Nuevo proveedor</a>
    </div>

    <form method="GET" action="{{ route('proveedores.index') }}" class="row g-2 mb-3">
        <div class="col-sm-8 col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="Buscar por documento, contacto o nombre comercial">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-success">Buscar</button>
            @if (request('q'))
                <a href="{{ route('proveedores.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            @endif
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Documento</th>
                    <th>Nombre comercial</th>
                    <th>Contacto</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Teléfono</th>
                    <th class="text-end">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($proveedores as $proveedor)
                    <tr>
                        <td>
                            {{ $proveedor->No_documento }}
                            <div class="small text-muted">{{ $proveedor->tipoDocumento->Descripcion ?? '' }}</div>
                        </td>
                        <td>{{ $proveedor->Nombre_comercial }}</td>
                        <td>{{ $proveedor->Nombre }} {{ $proveedor->Apellido }}</td>
                        <td>{{ $proveedor->direccion ?? '—' }}</td>
                        <td>{{ $proveedor->ciudad->Nombre_ciudad ?? '—' }}</td>
                        <td>{{ $proveedor->Telefono ?? '—' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form action="{{ route('proveedores.destroy', $proveedor) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este proveedor?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron proveedores.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $proveedores->links() }}</div>
@endsection
