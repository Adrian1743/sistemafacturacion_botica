<?php

namespace App\Models;

use App\Models\Concerns\TieneClaveCompuesta;
use Illuminate\Database\Eloquent\Model;

/**
 * PK compuesta: (cod_detallefactura, cod_detallearticulo), que a la vez es
 * FK compuesta hacia detalle_factura (cod_factura, cod_articulo).
 *
 * Búsqueda explícita:
 *     Devolucion::porClave($numFactura, $idArticulo)->first();
 */
class Devolucion extends Model
{
    use TieneClaveCompuesta;

    protected $table = 'devolucion';
    protected $primaryKey = 'cod_detallefactura';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected array $clavesCompuestas = ['cod_detallefactura', 'cod_detallearticulo'];

    protected $fillable = [
        'cod_detallefactura', 'cod_detallearticulo', 'Motivo',
        'Fecha_devolucion', 'cantidad',
    ];

    protected $casts = ['cantidad' => 'integer'];

    public function detalle(): ?DetalleFactura
    {
        return DetalleFactura::porClave($this->cod_detallefactura, $this->cod_detallearticulo)->first();
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class, 'cod_detallearticulo', 'id_articulo');
    }

    public function factura()
    {
        return $this->belongsTo(Factura::class, 'cod_detallefactura', 'Nnm_factura');
    }
}
