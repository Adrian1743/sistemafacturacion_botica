@extends('layouts.botica')

@section('titulo', 'Registrar devolución')

@section('contenido')
    <h1 class="h3 mb-3">Registrar devolución</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <dl class="row mb-4">
                <dt class="col-sm-3">Factura</dt>
                <dd class="col-sm-9">{{ $factura->Nnm_factura }} · {{ $factura->Fecha_facturacion }}</dd>

                <dt class="col-sm-3">Artículo</dt>
                <dd class="col-sm-9">{{ $articulo->descripcion }}</dd>

                <dt class="col-sm-3">Cantidad vendida</dt>
                <dd class="col-sm-9">{{ $detalle->cantidad }} unidades</dd>

                <dt class="col-sm-3">Precio unitario</dt>
                <dd class="col-sm-9">S/ {{ number_format($precioUnitario) }}</dd>
            </dl>

            <form method="POST" action="{{ route('devoluciones.store', [$factura, $articulo]) }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Cantidad a devolver</label>
                        <input type="number" name="cantidad" id="cantidad" min="1" max="{{ $detalle->cantidad }}" step="1"
                               value="{{ old('cantidad', 1) }}"
                               class="form-control @error('cantidad') is-invalid @enderror" autofocus>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Motivo</label>
                        <select name="Motivo" class="form-select @error('Motivo') is-invalid @enderror">
                            <option value="">Seleccione...</option>
                            @foreach ($motivos as $motivo)
                                <option value="{{ $motivo }}" @selected(old('Motivo') === $motivo)>{{ $motivo }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="alert alert-info mt-3 mb-3">
                    Importe a devolver: <strong id="importe">S/ 0</strong><br>
                    <span class="small">Las unidades devueltas se reintegran al stock del artículo.</span>
                </div>

                <button class="btn btn-warning">Registrar devolución</button>
                <a href="{{ route('facturas.show', $factura) }}" class="btn btn-outline-secondary">Cancelar</a>
            </form>
        </div>
    </div>

    <script>
        const PRECIO = @json($precioUnitario);
        const inputCantidad = document.getElementById('cantidad');
        const importe = document.getElementById('importe');

        function actualizar() {
            const c = parseInt(inputCantidad.value) || 0;
            importe.textContent = 'S/ ' + Math.round(PRECIO * c).toLocaleString('es-PE');
        }

        inputCantidad.addEventListener('input', actualizar);
        actualizar();
    </script>
@endsection
