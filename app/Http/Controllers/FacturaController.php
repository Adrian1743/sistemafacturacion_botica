<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\DetalleFactura;
use App\Models\Devolucion;
use App\Models\Factura;
use App\Models\FormaPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FacturaController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $facturas = Factura::with(['cliente', 'formaPago'])
            ->when($q, function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('Nnm_factura', 'like', "%{$q}%")
                      ->orWhere('cod_cliente', 'like', "%{$q}%")
                      ->orWhereHas('cliente', function ($c) use ($q) {
                          $c->where('Nombres', 'like', "%{$q}%")
                            ->orWhere('Apellidos', 'like', "%{$q}%");
                      });
                });
            })
            ->when($request->query('desde'), fn ($query, $d) => $query->where('Fecha_facturacion', '>=', $d))
            ->when($request->query('hasta'), fn ($query, $h) => $query->where('Fecha_facturacion', '<=', $h))
            ->orderByDesc('Fecha_facturacion')
            ->orderByDesc('Nnm_factura')
            ->paginate(10)
            ->withQueryString();

        return view('facturas.index', compact('facturas'));
    }

    public function create()
    {
        return view('facturas.create', [
            'clientes'   => Cliente::orderBy('Apellidos')->orderBy('Nombres')->get(),
            'formasPago' => FormaPago::orderBy('id_formapago')->get(),
            'articulos'  => Articulo::where('stock', '>', 0)
                ->orderBy('descripcion')
                ->get(['id_articulo', 'descripcion', 'precio_venta', 'stock']),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'cod_cliente'         => ['required', 'string', 'exists:cliente,Documento'],
            'cod_formapago'       => ['required', 'integer', 'exists:forma_de_pago,id_formapago'],
            'Nombre_empleado'     => ['required', 'string', 'max:30'],
            'Fecha_facturacion'   => ['required', 'date_format:Y-m-d'],
            'items'               => ['required', 'array', 'min:1'],
            'items.*.id_articulo' => ['required', 'integer', 'exists:articulo,id_articulo'],
            'items.*.cantidad'    => ['required', 'integer', 'min:1', 'max:100000'],
        ], [
            'required'       => 'El campo :attribute es obligatorio.',
            'items.required' => 'Agregue al menos un artículo a la factura.',
            'items.min'      => 'Agregue al menos un artículo a la factura.',
            'exists'         => 'El valor seleccionado en :attribute no es válido.',
            'integer'        => 'El campo :attribute debe ser un número entero.',
            'min'            => 'El campo :attribute no es válido.',
            'max'            => 'El campo :attribute supera el máximo permitido.',
            'date_format'    => 'El campo :attribute no tiene un formato de fecha válido.',
        ], [
            'cod_cliente'       => 'cliente',
            'cod_formapago'     => 'forma de pago',
            'Nombre_empleado'   => 'empleado',
            'Fecha_facturacion' => 'fecha',
            'items.*.cantidad'  => 'cantidad',
        ]);

        // Si un artículo viene repetido se suman sus cantidades
        // (la PK compuesta de detalle_factura no admite duplicados).
        $lineas = [];
        foreach ($datos['items'] as $item) {
            $id = (int) $item['id_articulo'];
            $lineas[$id] = ($lineas[$id] ?? 0) + (int) $item['cantidad'];
        }
        ksort($lineas); // orden fijo de bloqueo: evita interbloqueos entre ventas simultáneas

        $numero = DB::transaction(function () use ($datos, $lineas) {
            // 1. Bloquear las filas de los artículos y leer su stock real.
            $articulos = Articulo::whereIn('id_articulo', array_keys($lineas))
                ->orderBy('id_articulo')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_articulo');

            // 2. Validar stock disponible antes de vender.
            $errores = [];
            foreach ($lineas as $id => $cantidad) {
                $articulo = $articulos->get($id);

                if (! $articulo) {
                    $errores[] = "El artículo {$id} no existe.";
                } elseif ($cantidad > $articulo->stock) {
                    $errores[] = "Stock insuficiente de «{$articulo->descripcion}»: solicitó {$cantidad} y hay {$articulo->stock}.";
                }
            }

            if ($errores) {
                throw ValidationException::withMessages(['items' => $errores]); // revierte la transacción
            }

            // 3. Calcular importes con los precios de la base de datos.
            $numero   = $this->siguienteNumero();
            $subtotal = 0;
            $detalles = [];

            foreach ($lineas as $id => $cantidad) {
                $importe   = $articulos[$id]->precio_venta * $cantidad;
                $subtotal += $importe;

                $detalles[] = [
                    'cod_factura'  => $numero,
                    'cod_articulo' => $id,
                    'cantidad'     => $cantidad,
                    'total'        => $importe,
                ];
            }

            $iva = (int) round($subtotal * config('farmacia.iva'));

            // 4. Guardar factura, detalle y descontar stock.
            Factura::create([
                'Nnm_factura'       => $numero,
                'cod_cliente'       => $datos['cod_cliente'],
                'Nombre_empleado'   => $datos['Nombre_empleado'],
                'Fecha_facturacion' => $datos['Fecha_facturacion'],
                'cod_formapago'     => $datos['cod_formapago'],
                'total_factura'     => $subtotal + $iva,
                'IVA'               => $iva,
            ]);

            foreach ($detalles as $detalle) {
                DetalleFactura::create($detalle);

                // Descuento condicionado: solo si aún hay stock suficiente.
                $filas = Articulo::where('id_articulo', $detalle['cod_articulo'])
                    ->where('stock', '>=', $detalle['cantidad'])
                    ->decrement('stock', $detalle['cantidad']);

                if ($filas !== 1) {
                    throw ValidationException::withMessages([
                        'items' => ['No se pudo descontar el stock de un artículo. Intente nuevamente.'],
                    ]);
                }
            }

            return $numero;
        });

        return redirect()->route('facturas.show', $numero)
            ->with('ok', "Factura {$numero} registrada correctamente.");
    }

    public function show(Factura $factura)
    {
        $factura->load(['cliente.tipoDocumento', 'formaPago', 'detalles.articulo']);

        // Devoluciones de esta factura, indexadas por artículo (clave compuesta resuelta aquí).
        $devoluciones = Devolucion::where('cod_detallefactura', $factura->Nnm_factura)
            ->get()
            ->keyBy('cod_detallearticulo');

        return view('facturas.show', compact('factura', 'devoluciones'));
    }

    /** Siguiente correlativo de la serie. Se ejecuta dentro de la transacción de venta. */
    private function siguienteNumero(): string
    {
        $serie = config('farmacia.serie');

        $ultimo = Factura::where('Nnm_factura', 'like', $serie . '-%')
            ->orderByDesc('Nnm_factura')
            ->lockForUpdate()
            ->value('Nnm_factura');

        $correlativo = $ultimo ? ((int) substr($ultimo, strlen($serie) + 1)) + 1 : 1;

        return sprintf('%s-%06d', $serie, $correlativo);
    }
}
