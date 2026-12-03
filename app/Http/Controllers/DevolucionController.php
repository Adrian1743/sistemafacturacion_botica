<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\DetalleFactura;
use App\Models\Devolucion;
use App\Models\Factura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DevolucionController extends Controller
{
    /** Motivos permitidos (la columna Motivo admite 15 caracteres). */
    public const MOTIVOS = ['Empaque dañado', 'Vencido', 'Error de venta', 'Reacc. adversa', 'Otro'];

    public function index(Request $request)
    {
        $q = $request->query('q');

        $devoluciones = DB::table('devolucion as dv')
            ->join('detalle_factura as d', function ($join) {
                $join->on('d.cod_factura', '=', 'dv.cod_detallefactura')
                     ->on('d.cod_articulo', '=', 'dv.cod_detallearticulo');
            })
            ->join('articulo as a', 'a.id_articulo', '=', 'dv.cod_detallearticulo')
            ->join('factura as f', 'f.Nnm_factura', '=', 'dv.cod_detallefactura')
            ->join('cliente as c', 'c.Documento', '=', 'f.cod_cliente')
            ->select(
                'dv.cod_detallefactura', 'dv.cod_detallearticulo', 'dv.Motivo',
                'dv.Fecha_devolucion', 'dv.cantidad',
                'a.descripcion', 'c.Documento', 'c.Nombres', 'c.Apellidos'
            )
            ->selectRaw('ROUND(d.total / d.cantidad * dv.cantidad, 0) as importe')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('dv.cod_detallefactura', 'like', "%{$q}%")
                      ->orWhere('a.descripcion', 'like', "%{$q}%")
                      ->orWhere('c.Documento', 'like', "%{$q}%")
                      ->orWhere('c.Nombres', 'like', "%{$q}%")
                      ->orWhere('c.Apellidos', 'like', "%{$q}%");
                });
            })
            ->when($request->query('desde'), fn ($query, $d) => $query->where('dv.Fecha_devolucion', '>=', $d))
            ->when($request->query('hasta'), fn ($query, $h) => $query->where('dv.Fecha_devolucion', '<=', $h))
            ->orderByDesc('dv.Fecha_devolucion')
            ->orderByDesc('dv.cod_detallefactura')
            ->paginate(10)
            ->withQueryString();

        return view('devoluciones.index', compact('devoluciones'));
    }

    public function create(Factura $factura, Articulo $articulo)
    {
        // Búsqueda explícita por clave compuesta.
        $detalle = DetalleFactura::porClave($factura->Nnm_factura, $articulo->id_articulo)->first();

        abort_if(! $detalle, 404);

        if (Devolucion::porClave($factura->Nnm_factura, $articulo->id_articulo)->exists()) {
            return redirect()->route('facturas.show', $factura)
                ->with('error', 'Esta línea de la factura ya tiene una devolución registrada.');
        }

        return view('devoluciones.create', [
            'factura'        => $factura,
            'articulo'       => $articulo,
            'detalle'        => $detalle,
            'motivos'        => self::MOTIVOS,
            'precioUnitario' => (float) $detalle->total / max($detalle->cantidad, 1),
        ]);
    }

    public function store(Request $request, Factura $factura, Articulo $articulo)
    {
        $datos = $request->validate([
            'cantidad' => ['required', 'integer', 'min:1', 'max:100000'],
            'Motivo'   => ['required', Rule::in(self::MOTIVOS)],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'integer'  => 'La cantidad debe ser un número entero.',
            'min'      => 'La cantidad debe ser al menos 1.',
            'max'      => 'La cantidad supera el máximo permitido.',
            'in'       => 'El motivo seleccionado no es válido.',
        ], [
            'cantidad' => 'cantidad',
            'Motivo'   => 'motivo',
        ]);

        $cantidad = (int) $datos['cantidad'];

        DB::transaction(function () use ($factura, $articulo, $datos, $cantidad) {
            // 1. Bloquear la línea de la factura (PK compuesta).
            $detalle = DetalleFactura::porClave($factura->Nnm_factura, $articulo->id_articulo)
                ->lockForUpdate()
                ->first();

            if (! $detalle) {
                throw ValidationException::withMessages(['cantidad' => 'La línea de la factura no existe.']);
            }

            // 2. Una sola devolución por línea (PK compuesta de la tabla devolucion).
            $yaDevuelta = Devolucion::porClave($factura->Nnm_factura, $articulo->id_articulo)
                ->lockForUpdate()
                ->exists();

            if ($yaDevuelta) {
                throw ValidationException::withMessages([
                    'cantidad' => 'Esta línea de la factura ya tiene una devolución registrada.',
                ]);
            }

            // 3. No se puede devolver más de lo vendido.
            if ($cantidad > $detalle->cantidad) {
                throw ValidationException::withMessages([
                    'cantidad' => "No puede devolver más de lo vendido ({$detalle->cantidad} unidades).",
                ]);
            }

            // 4. Registrar la devolución y reintegrar el stock.
            Devolucion::create([
                'cod_detallefactura'  => $factura->Nnm_factura,
                'cod_detallearticulo' => $articulo->id_articulo,
                'Motivo'              => $datos['Motivo'],
                'Fecha_devolucion'    => now()->format('Y-m-d'),
                'cantidad'            => $cantidad,
            ]);

            Articulo::where('id_articulo', $articulo->id_articulo)->increment('stock', $cantidad);
        });

        return redirect()->route('facturas.show', $factura)
            ->with('ok', "Devolución registrada: {$cantidad} unidad(es) de «{$articulo->descripcion}» reintegradas al stock.");
    }
}
