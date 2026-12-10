<?php

use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProveedorController;
use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Proveedor;
use Illuminate\Support\Facades\Route;

// ---------- Página pública ----------
Route::view('acerca', 'acerca')->name('acerca');

// ---------- Solo usuarios autenticados ----------
Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return view('inicio', [
            'totalClientes'    => Cliente::count(),
            'totalArticulos'   => Articulo::count(),
            'totalProveedores' => Proveedor::count(),
            'totalFacturas'    => Factura::count(),
            'bajoStock'        => Articulo::bajoStock(10)->orderBy('stock')->get(),
        ]);
    })->name('inicio');

    // Laravel Breeze redirige a "dashboard" tras iniciar sesión: lo enviamos al inicio del sistema.
    Route::get('dashboard', fn () => redirect()->route('inicio'))->name('dashboard');

    // Perfil del usuario (Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('clientes/lista-rapida', function () {
        return Cliente::orderBy('Apellidos')
            ->orderBy('Nombres')
            ->get()
            ->map(fn ($c) => [
                'documento' => $c->Documento,
                'texto'     => "{$c->Documento} · {$c->nombre_completo}",
            ]);
    })->name('clientes.lista_rapida');
    
    Route::resource('clientes', ClienteController::class)
        ->except('show')
        ->parameters(['clientes' => 'cliente']);

    Route::resource('proveedores', ProveedorController::class)
        ->except('show')
        ->parameters(['proveedores' => 'proveedor']);

    // Actualización de stock (inventario)
    Route::get('articulos/{articulo}/stock', [ArticuloController::class, 'stockForm'])->name('articulos.stock');
    Route::put('articulos/{articulo}/stock', [ArticuloController::class, 'stockActualizar'])->name('articulos.stock.actualizar');

    Route::resource('articulos', ArticuloController::class)->except('show');

    // Facturación
    Route::resource('facturas', FacturaController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->parameters(['facturas' => 'factura']);

    // Devoluciones
    Route::get('devoluciones', [DevolucionController::class, 'index'])->name('devoluciones.index');
    Route::get('facturas/{factura}/devolver/{articulo}', [DevolucionController::class, 'create'])->name('devoluciones.create');
    Route::post('facturas/{factura}/devolver/{articulo}', [DevolucionController::class, 'store'])->name('devoluciones.store');

    // Consultas y reportes
    Route::get('consultas', [ConsultaController::class, 'index'])->name('consultas.index');
});

// Rutas de autenticación de Laravel Breeze: login, register, logout, recuperar contraseña...
require __DIR__.'/auth.php';
