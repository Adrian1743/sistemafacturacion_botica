<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Factura extends Model
{
    protected $table = 'factura';
    protected $primaryKey = 'Nnm_factura';
    public $incrementing = false;   // PK = número de factura (texto)
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Nnm_factura', 'cod_cliente', 'Nombre_empleado', 'Fecha_facturacion',
        'cod_formapago', 'total_factura', 'IVA',
    ];

    protected $casts = [
        'total_factura' => 'decimal:0',
        'IVA'           => 'decimal:0',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cod_cliente', 'Documento');
    }

    public function formaPago(): BelongsTo
    {
        return $this->belongsTo(FormaPago::class, 'cod_formapago', 'id_formapago');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleFactura::class, 'cod_factura', 'Nnm_factura');
    }
}
