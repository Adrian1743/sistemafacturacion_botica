<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProveedorRequest;
use App\Models\Ciudad;
use App\Models\Proveedor;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $proveedores = Proveedor::with(['tipoDocumento', 'ciudad'])
            ->when($q, function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('No_documento', 'like', "%{$q}%")
                      ->orWhere('Nombre', 'like', "%{$q}%")
                      ->orWhere('Apellido', 'like', "%{$q}%")
                      ->orWhere('Nombre_comercial', 'like', "%{$q}%");
                });
            })
            ->orderBy('Nombre_comercial')
            ->paginate(10)
            ->withQueryString();

        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.create', $this->datosFormulario(new Proveedor()));
    }

    public function store(ProveedorRequest $request)
    {
        Proveedor::create($request->validated());

        return redirect()->route('proveedores.index')
            ->with('ok', 'Proveedor registrado correctamente.');
    }

    public function edit(Proveedor $proveedor)
    {
        return view('proveedores.edit', $this->datosFormulario($proveedor));
    }

    public function update(ProveedorRequest $request, Proveedor $proveedor)
    {
        $proveedor->update($request->validated());

        return redirect()->route('proveedores.index')
            ->with('ok', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor)
    {
        // Integridad referencial: no se elimina un proveedor con artículos asociados.
        if ($proveedor->articulos()->exists()) {
            return redirect()->route('proveedores.index')
                ->with('error', 'No se puede eliminar: el proveedor tiene artículos registrados.');
        }

        $proveedor->delete();

        return redirect()->route('proveedores.index')
            ->with('ok', 'Proveedor eliminado correctamente.');
    }

    private function datosFormulario(Proveedor $proveedor): array
    {
        return [
            'proveedor' => $proveedor,
            'tipos'     => TipoDocumento::orderBy('Descripcion')->get(),
            'ciudades'  => Ciudad::orderBy('Nombre_ciudad')->get(),
        ];
    }
}
