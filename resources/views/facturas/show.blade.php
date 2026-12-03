@extends('layouts.botica')

@section('titulo', 'Factura ' . $factura->Nnm_factura)

@section('contenido')
    <style>
        @media print {
            .navbar, footer, .d-print-none { display: none !important; }
            body { background: #fff !important; }
            .card { box-shadow: none !important; border: 0 !important; }
        }
    </style>

    @php
        $subtotal = (float) $factura->total_factura - (float) $factura->IVA;
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
        <h1 class="h3 mb-0">Factura {{ $factura->Nnm_factura }}</h1>
        <div>
            <button onclick="window.print()" class="btn btn-outline-secondary">Imprimir</button>
            <a href="{{ route('facturas.index') }}" class="btn btn-outline-success">Volver al listado</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h2 class="h4 text-success mb-0">{{ config('farmacia.nombre_negocio') }}</h2>
                    <div class="text-muted">Factura de venta</div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="h5 mb-0">N.º {{ $factura->Nnm_factura }}</div>
                    <div>Fecha: {{ $factura->Fecha_facturacion }}</div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="fw-semibold">Cliente</div>
                    <div>{{ $factura->cliente->nombre_completo ?? $factura->cod_cliente }}</div>
                    <div class="text-muted">
                        {{ $factura->cliente->tipoDocumento->Descripcion ?? 'Doc.' }}: {{ $factura->cod_cliente }}
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div><span class="fw-semibold">Forma de pago:</span> {{ $factura->formaPago->Descripcion_formapago ?? '—' }}</div>
                    <div><span class="fw-semibold">Atendió:</span> {{ $factura->Nombre_empleado }}</div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                    <tr>
                        <th>Cód.</th>
                        <th>Artículo</th>
                        <th class="text-end">Cantidad</th>
                        <th class="text-end">P. unitario</th>
                        <th class="text-end">Importe</th>
                        <th class="text-end">Devuelto</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($factura->detalles as $detalle)
                        @php $devolucion = $devoluciones->get($detalle->cod_articulo); @endphp
                        <tr>
                            <td>{{ $detalle->cod_articulo }}</td>
                            <td>{{ $detalle->articulo->descripcion ?? '—' }}</td>
                            <td class="text-end">{{ $detalle->cantidad }}</td>
                            <td class="text-end">S/ {{ number_format((float) $detalle->total / max($detalle->cantidad, 1)) }}</td>
                            <td class="text-end">S/ {{ number_format((float) $detalle->total) }}</td>
                            <td class="text-end">
                                @if ($devolucion)
                                    <span class="badge text-bg-warning">{{ $devolucion->cantidad }}</span>
                                    <span class="small text-muted">{{ $devolucion->Motivo }}</span>
                                @else
                                    <a href="{{ route('devoluciones.create', [$factura, $detalle->cod_articulo]) }}"
                                       class="btn btn-sm btn-outline-warning d-print-none">Devolver</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-5 col-lg-4">
                    <div class="d-flex justify-content-between"><span>Subtotal</span><span>S/ {{ number_format($subtotal) }}</span></div>
                    <div class="d-flex justify-content-between"><span>IVA</span><span>S/ {{ number_format((float) $factura->IVA) }}</span></div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span><span>S/ {{ number_format((float) $factura->total_factura) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
