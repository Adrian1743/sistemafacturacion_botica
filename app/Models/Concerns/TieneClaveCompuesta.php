<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Permite que save(), update() y delete() de Eloquent funcionen con
 * claves primarias compuestas. El modelo debe declarar:
 *
 *     protected array $clavesCompuestas = ['col1', 'col2'];
 *
 * Búsqueda explícita:
 *     Modelo::porClave($valor1, $valor2)->first();
 *     Modelo::porClave($valor1, $valor2)->lockForUpdate()->first();
 */
trait TieneClaveCompuesta
{
    protected function setKeysForSaveQuery($query)
    {
        foreach ($this->clavesCompuestas as $columna) {
            $query->where($columna, '=', $this->original[$columna] ?? $this->getAttribute($columna));
        }

        return $query;
    }

    protected function setKeysForSelectQuery($query)
    {
        return $this->setKeysForSaveQuery($query);
    }

    public function scopePorClave(Builder $query, mixed ...$valores): Builder
    {
        foreach ($this->clavesCompuestas as $i => $columna) {
            $query->where($this->getTable() . '.' . $columna, '=', $valores[$i]);
        }

        return $query;
    }

    public function getClaveCompuesta(): array
    {
        return array_map(fn ($c) => $this->getAttribute($c), $this->clavesCompuestas);
    }
}
