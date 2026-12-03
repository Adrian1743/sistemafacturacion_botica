<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoDocumento extends Model
{
    protected $table = 'tipo_de_documento';
    protected $primaryKey = 'id_tipo_documento';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = ['Descripcion'];

    public function clientes(): HasMany
    {
        return $this->hasMany(Cliente::class, 'cod_tipo_documento', 'id_tipo_documento');
    }

    public function proveedores(): HasMany
    {
        return $this->hasMany(Proveedor::class, 'cod_tipo_documento', 'id_tipo_documento');
    }
}
