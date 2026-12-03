@extends('layouts.botica')

@section('titulo', 'Clientes')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Clientes</h1>
        <a href="{{ route('clientes.create') }}" class="btn btn-success">+ Nuevo cliente</a>
    </div>

    <form method="GET" action="{{ route('clientes.index') }}" class="row g-2 mb-3">
        <div class="col-sm-8 col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="Buscar por documento, nombres o apellidos">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-success">Buscar</button>
            @if (request('q'))
                <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            @endif
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Documento</th>
                    <th>Tipo</th>
                    <th>Cliente</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Teléfono</th>
                    <th class="text-end">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente->Documento }}</td>
                        <td>{{ $cliente->tipoDocumento->Descripcion ?? '—' }}</td>
                        <td>{{ $cliente->nombre_completo }}</td>
                        <td>{{ $cliente->Direccion ?? '—' }}</td>
                        <td>{{ $cliente->ciudad->Nombre_ciudad ?? '—' }}</td>
                        <td>{{ $cliente->Telefono ?? '—' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este cliente?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron clientes.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $clientes->links() }}</div>
@endsection
