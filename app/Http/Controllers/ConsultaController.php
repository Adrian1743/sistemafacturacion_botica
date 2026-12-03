<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tab'    => ['nullable', 'in:ventas,clientes,articulos,inventario'],
            'desde'  => ['nullable', 'date_format:Y-m-d'],
            'hasta'  => ['nullable', 'date_format:Y-m-d'],
            'umbral' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);

        $tab = $request->query('tab', 'ventas');

        $datos = match ($tab) {
            'clientes'   => $this->clientes($request),
            'articulos'  => $this->articulos($request),
            'inventario' => $this->inventario($request),
            default      => $this->ventas($request),
        };

        return view('consultas.index', array_merge(['tab' => $tab], $datos));
    }

    /** Resumen de ventas del periodo: total, por forma de pago y por día. */
    private function ventas(Request $request): array
    {
        $resumen = $this->filtrarFechas(DB::table('factura'), $request, 'factura.Fecha_facturacion')
            ->selectRaw('COUNT(*) as n, COALESCE(SUM(total_factura), 0) as total, COALESCE(SUM(IVA), 0) as iva')
            ->first();

        $porPago = $this->filtrarFechas(
            DB::table('factura')->join('forma_de_pago', 'forma_de_pago.id_formapago', '=', 'factura.cod_formapago'),
            $request,
            'factura.Fecha_facturacion'
        )
            ->selectRaw('forma_de_pago.Descripcion_formapago as forma, COUNT(*) as n, SUM(factura.total_factura) as total')
            ->groupBy('forma_de_pago.id_formapago', 'forma_de_pago.Descripcion_formapago')
            ->orderByDesc('total')
            ->get();

        $porDia = $this->filtrarFechas(DB::table('factura'), $request, 'factura.Fecha_facturacion')
            ->selectRaw('factura.Fecha_facturacion as dia, COUNT(*) as n, SUM(factura.total_factura) as total')
            ->groupBy('factura.Fecha_facturacion')
            ->orderByDesc('dia')
            ->limit(31)
            ->get();

        return compact('resumen', 'porPago', 'porDia');
    }

    /** Ranking de clientes por monto comprado en el periodo. */
    private function clientes(Request $request): array
    {
        $ranking = $this->filtrarFechas(
            DB::table('factura')->join('cliente', 'cliente.Documento', '=', 'factura.cod_cliente'),
            $request,
            'factura.Fecha_facturacion'
        )
            ->selectRaw('cliente.Documento, cliente.Nombres, cliente.Apellidos, COUNT(*) as n, SUM(factura.total_factura) as total')
            ->groupBy('cliente.Documento', 'cliente.Nombres', 'cliente.Apellidos')
            ->orderByDesc('total')
            ->limit(100)
            ->get();

        return compact('ranking');
    }

    /** Unidades vendidas, devueltas e importes por artículo en el periodo. */
    private function articulos(Request $request): array
    {
        $ranking = $this->filtrarFechas(
            DB::table('detalle_factura as d')
                ->join('factura as f', 'f.Nnm_factura', '=', 'd.cod_factura')
                ->join('articulo as a', 'a.id_articulo', '=', 'd.cod_articulo')
                ->leftJoin('devolucion as dv', function ($join) {
                    $join->on('dv.cod_detallefactura', '=', 'd.cod_factura')
                         ->on('dv.cod_detallearticulo', '=', 'd.cod_articulo');
                }),
            $request,
            'f.Fecha_facturacion'
        )
            ->selectRaw('a.id_articulo, a.descripcion,
                         SUM(d.cantidad) as vendidas,
                         COALESCE(SUM(dv.cantidad), 0) as devueltas,
                         SUM(d.total) as importe,
                         SUM(d.total - d.cantidad * a.precio_costo) as utilidad')
            ->groupBy('a.id_articulo', 'a.descripcion')
            ->orderByDesc('vendidas')
            ->limit(100)
            ->get();

        return compact('ranking');
    }

    /** Estado del inventario: valorización, resumen por tipo y alertas de stock. */
    private function inventario(Request $request): array
    {
        $umbral = (int) $request->query('umbral', 10);

        $resumen = Articulo::query()
            ->selectRaw('COUNT(*) as n,
                         COALESCE(SUM(stock), 0) as unidades,
                         COALESCE(SUM(stock * precio_costo), 0) as costo,
                         COALESCE(SUM(stock * precio_venta), 0) as venta')
            ->first();

        $porTipo = DB::table('articulo as a')
            ->join('tipo_articulo as t', 't.id_tipoarticulo', '=', 'a.cod_tipo_articulo')
            ->selectRaw('t.descripcion_articulo as tipo, COUNT(*) as n, SUM(a.stock) as unidades,
                         SUM(a.stock * a.precio_costo) as costo, SUM(a.stock * a.precio_venta) as venta')
            ->groupBy('t.id_tipoarticulo', 't.descripcion_articulo')
            ->orderBy('t.descripcion_articulo')
            ->get();

        $bajoStock = Articulo::with('proveedor')
            ->bajoStock($umbral)
            ->orderBy('stock')
            ->orderBy('descripcion')
            ->get();

        return compact('resumen', 'porTipo', 'bajoStock', 'umbral');
    }

    /** Aplica el rango de fechas (columnas de texto Y-m-d) a una consulta. */
    private function filtrarFechas($query, Request $request, string $columna)
    {
        return $query
            ->when($request->query('desde'), fn ($q, $d) => $q->where($columna, '>=', $d))
            ->when($request->query('hasta'), fn ($q, $h) => $q->where($columna, '<=', $h));
    }
}
