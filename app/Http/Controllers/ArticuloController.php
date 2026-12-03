<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticuloRequest;
use App\Models\Articulo;
use App\Models\Proveedor;
use App\Models\TipoArticulo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArticuloController extends Controller
{
    public function index(Request $request)
    {
        $articulos = Articulo::with(['tipoArticulo', 'proveedor'])
            ->buscar($request->query('q'))
            ->when($request->query('tipo'), fn ($q, $tipo) => $q->where('cod_tipo_articulo', $tipo))
            ->when($request->boolean('bajo'), fn ($q) => $q->bajoStock(10))
            ->orderBy('descripcion')
            ->paginate(10)
            ->withQueryString();

        $tipos = TipoArticulo::orderBy('descripcion_articulo')->get();

        return view('articulos.index', compact('articulos', 'tipos'));
    }

    public function create()
    {
        return view('articulos.create', $this->datosFormulario(new Articulo()));
    }

    public function store(ArticuloRequest $request)
    {
        Articulo::create($request->validated());

        return redirect()->route('articulos.index')
            ->with('ok', 'Artículo registrado correctamente.');
    }

    public function edit(Articulo $articulo)
    {
        return view('articulos.edit', $this->datosFormulario($articulo));
    }

    public function update(ArticuloRequest $request, Articulo $articulo)
    {
        $articulo->update($request->validated());

        return redirect()->route('articulos.index')
            ->with('ok', 'Artículo actualizado correctamente.');
    }

    public function destroy(Articulo $articulo)
    {
        // Integridad referencial: no se elimina un artículo que ya fue vendido.
        if ($articulo->detalles()->exists()) {
            return redirect()->route('articulos.index')
                ->with('error', 'No se puede eliminar: el artículo figura en facturas.');
        }

        $articulo->delete();

        return redirect()->route('articulos.index')
            ->with('ok', 'Artículo eliminado correctamente.');
    }

    /** Pantalla para actualizar existencias. */
    public function stockForm(Articulo $articulo)
    {
        return view('articulos.stock', compact('articulo'));
    }

    /**
     * Actualiza el stock dentro de una transacción con bloqueo de fila,
     * para que dos usuarios no pisen el mismo valor al mismo tiempo.
     *   - ingreso: suma la cantidad recibida y actualiza la fecha de ingreso.
     *   - ajuste:  fija el stock al conteo físico indicado.
     */
    public function stockActualizar(Request $request, Articulo $articulo)
    {
        $datos = $request->validate([
            'movimiento' => ['required', 'in:ingreso,ajuste'],
            'cantidad'   => [
                'required', 'integer',
                $request->input('movimiento') === 'ingreso' ? 'min:1' : 'min:0',
                'max:1000000',
            ],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'integer'  => 'La cantidad debe ser un número entero.',
            'min'      => 'La cantidad indicada no es válida.',
            'in'       => 'El tipo de movimiento no es válido.',
        ], [
            'movimiento' => 'tipo de movimiento',
            'cantidad'   => 'cantidad',
        ]);

        $nuevoStock = DB::transaction(function () use ($articulo, $datos) {
            $fila = Articulo::whereKey($articulo->getKey())->lockForUpdate()->firstOrFail();

            if ($datos['movimiento'] === 'ingreso') {
                $fila->stock += (int) $datos['cantidad'];
                $fila->fecha_ingreso = now()->format('Y-m-d');
            } else {
                $fila->stock = (int) $datos['cantidad'];
            }

            $fila->save();

            return $fila->stock;
        });

        return redirect()->route('articulos.index')
            ->with('ok', "Stock de «{$articulo->descripcion}» actualizado: {$nuevoStock} unidades.");
    }

    private function datosFormulario(Articulo $articulo): array
    {
        return [
            'articulo'    => $articulo,
            'tipos'       => TipoArticulo::orderBy('descripcion_articulo')->get(),
            'proveedores' => Proveedor::orderBy('Nombre_comercial')->get(),
        ];
    }
}
