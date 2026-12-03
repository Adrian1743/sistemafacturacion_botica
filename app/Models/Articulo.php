<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Articulo extends Model
{
    protected $table = 'articulo';
    protected $primaryKey = 'id_articulo';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'descripcion', 'precio_venta', 'precio_costo', 'stock',
        'cod_tipo_articulo', 'cod_proveedor', 'fecha_ingreso',
    ];

    protected $casts = [
        'precio_venta' => 'integer',
        'precio_costo' => 'integer',
        'stock'        => 'integer',
    ];

    public function tipoArticulo(): BelongsTo
    {
        return $this->belongsTo(TipoArticulo::class, 'cod_tipo_articulo', 'id_tipoarticulo');
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'cod_proveedor', 'No_documento');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleFactura::class, 'cod_articulo', 'id_articulo');
    }

    /** Artículos con stock igual o menor al umbral (alerta de reposición). */
    public function scopeBajoStock(Builder $query, int $umbral = 10): Builder
    {
        return $query->where('stock', '<=', $umbral);
    }

    public function scopeBuscar(Builder $query, ?string $termino): Builder
    {
        return blank($termino) ? $query : $query->where('descripcion', 'like', "%{$termino}%");
    }
}
