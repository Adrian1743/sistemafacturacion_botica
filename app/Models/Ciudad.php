<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ciudad extends Model
{
    protected $table = 'ciudad';
    protected $primaryKey = 'Codigo_ciudad';
    public $incrementing = false;   // PK asignada manualmente
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = ['Codigo_ciudad', 'Nombre_ciudad'];

    public function clientes(): HasMany
    {
        return $this->hasMany(Cliente::class, 'cod_ciudad', 'Codigo_ciudad');
    }

    public function proveedores(): HasMany
    {
        return $this->hasMany(Proveedor::class, 'cod_ciudad', 'Codigo_ciudad');
    }
}
