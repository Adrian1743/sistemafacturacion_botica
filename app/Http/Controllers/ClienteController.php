<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Models\Ciudad;
use App\Models\Cliente;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $clientes = Cliente::with(['tipoDocumento', 'ciudad'])
            ->buscar($request->query('q'))
            ->orderBy('Apellidos')
            ->orderBy('Nombres')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes'));
    }

    public function create(Request $request)
    {
        return view('clientes.create', array_merge(
            $this->datosFormulario(new Cliente()),
            ['desdeVenta' => $request->boolean('desde_venta')]
        ));
    }

    public function store(ClienteRequest $request)
    {
        $datos = $request->validated();

        if ($errorTel = $this->validarTelefonoDuplicado($request, $datos, null)) {
            return back()->withInput()->withErrors($errorTel);
        }

        Cliente::create($datos);

        if ($request->boolean('desde_venta')) {
            return redirect()->route('facturas.create')
                ->with('ok', 'Cliente registrado correctamente. Ya puedes buscarlo en la lista.');
        }

        return redirect()->route('clientes.index')
            ->with('ok', 'Cliente registrado correctamente.');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', $this->datosFormulario($cliente));
    }

    public function update(ClienteRequest $request, Cliente $cliente)
    {
        $datos = $request->validated();

        if ($errorTel = $this->validarTelefonoDuplicado($request, $datos, $cliente)) {
            return back()->withInput()->withErrors($errorTel);
        }

        $cliente->update($datos);

        return redirect()->route('clientes.index')
            ->with('ok', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        // Integridad referencial: no se elimina un cliente con facturas.
        if ($cliente->facturas()->exists()) {
            return redirect()->route('clientes.index')
                ->with('error', 'No se puede eliminar: el cliente tiene facturas registradas.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('ok', 'Cliente eliminado correctamente.');
    }

    private function validarTelefonoDuplicado(Request $request, array $datos, ?Cliente $clienteActual): ?array
    {
        $candidatosInput = ['Telefono', 'Telefono_cliente', 'telefono', 'celular'];
        $campoInput = 'Telefono';
        $telefono = null;

        foreach ($candidatosInput as $campo) {
            if (array_key_exists($campo, $datos) && trim((string) $datos[$campo]) !== '') {
                $campoInput = $campo;
                $telefono = trim((string) $datos[$campo]);
                break;
            }
            if ($request->filled($campo)) {
                $campoInput = $campo;
                $telefono = trim((string) $request->input($campo));
                break;
            }
        }

        if ($telefono === null) {
            return null;
        }

        $modeloTmp = new Cliente();
        $columnasPosibles = ['Telefono', 'Telefono_cliente', 'telefono', 'celular'];
        $columnaBD = null;

        foreach ($columnasPosibles as $col) {
            if (in_array($col, $modeloTmp->getFillable(), true) || array_key_exists($col, $modeloTmp->getAttributes())) {
                $columnaBD = $col;
                break;
            }
        }
        $columnaBD ??= $campoInput;

        $query = Cliente::where($columnaBD, $telefono);

        if ($clienteActual) {
            $pk = $clienteActual->getKeyName();
            $query->where($pk, '!=', $clienteActual->getKey());
        }

        if ($query->exists()) {
            return [$campoInput => 'Ya existe un cliente registrado con ese número de teléfono.'];
        }

        return null;
    }

    private function datosFormulario(Cliente $cliente): array
    {
        return [
            'cliente'   => $cliente,
            'tipos'     => TipoDocumento::orderBy('Descripcion')->get(),
            'ciudades'  => Ciudad::orderBy('Nombre_ciudad')->get(),
        ];
    }
}