<?php

namespace App\Models;

use App\Models\Concerns\TieneClaveCompuesta;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * PK compuesta: (cod_factura, cod_articulo).
 *
 * El trait TieneClaveCompuesta hace que save()/update()/delete() usen
 * AMBAS columnas en el WHERE. Para buscar, use siempre:
 *     DetalleFactura::porClave($numFactura, $idArticulo)->first();
 * Evite find()/findOrFail()/fresh()/refresh() sobre este modelo.
 */
class DetalleFactura extends Model
{
    use TieneClaveCompuesta;

    protected $table = 'detalle_factura';
    protected $primaryKey = 'cod_factura';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected array $clavesCompuestas = ['cod_factura', 'cod_articulo'];

    protected $fillable = ['cod_factura', 'cod_articulo', 'cantidad', 'total'];

    protected $casts = [
        'cantidad' => 'integer',
        'total'    => 'decimal:0',
    ];

    public function factura(): BelongsTo
    {
        return $this->belongsTo(Factura::class, 'cod_factura', 'Nnm_factura');
    }

    public function articulo(): BelongsTo
    {
        return $this->belongsTo(Articulo::class, 'cod_articulo', 'id_articulo');
    }

    /** Devolución asociada a esta línea (relación compuesta resuelta de forma explícita). */
    public function devolucion(): ?Devolucion
    {
        return Devolucion::porClave($this->cod_factura, $this->cod_articulo)->first();
    }
}
