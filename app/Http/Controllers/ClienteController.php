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

    public function create()
    {
        return view('clientes.create', $this->datosFormulario(new Cliente()));
    }

    public function store(ClienteRequest $request)
    {
        Cliente::create($request->validated());

        return redirect()->route('clientes.index')
            ->with('ok', 'Cliente registrado correctamente.');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', $this->datosFormulario($cliente));
    }

    public function update(ClienteRequest $request, Cliente $cliente)
    {
        $cliente->update($request->validated());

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

    private function datosFormulario(Cliente $cliente): array
    {
        return [
            'cliente'   => $cliente,
            'tipos'     => TipoDocumento::orderBy('Descripcion')->get(),
            'ciudades'  => Ciudad::orderBy('Nombre_ciudad')->get(),
        ];
    }
}
