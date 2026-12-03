<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticuloRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reglas = [
            'descripcion'       => ['required', 'string', 'max:30'],
            'precio_costo'      => ['required', 'integer', 'min:0', 'max:99999999'],
            'precio_venta'      => ['required', 'integer', 'min:0', 'max:99999999'],
            'cod_tipo_articulo' => ['required', 'integer', 'exists:tipo_articulo,id_tipoarticulo'],
            'cod_proveedor'     => ['required', 'string', 'exists:proveedor,No_documento'],
            'fecha_ingreso'     => ['required', 'date_format:Y-m-d'],
        ];

        // El stock inicial solo se define al registrar; después se cambia desde "Actualizar stock".
        if ($this->isMethod('post')) {
            $reglas['stock'] = ['required', 'integer', 'min:0', 'max:1000000'];
        }

        return $reglas;
    }

    public function messages(): array
    {
        return [
            'required'    => 'El campo :attribute es obligatorio.',
            'max.string'  => 'El campo :attribute no puede superar los :max caracteres.',
            'exists'      => 'El valor seleccionado en :attribute no es válido.',
            'integer'     => 'El campo :attribute debe ser un número entero.',
            'min'         => 'El campo :attribute no puede ser negativo.',
            'date_format' => 'El campo :attribute no tiene un formato de fecha válido.',
        ];
    }

    public function attributes(): array
    {
        return [
            'descripcion'       => 'descripción',
            'precio_costo'      => 'precio de costo',
            'precio_venta'      => 'precio de venta',
            'stock'             => 'stock',
            'cod_tipo_articulo' => 'tipo de artículo',
            'cod_proveedor'     => 'proveedor',
            'fecha_ingreso'     => 'fecha de ingreso',
        ];
    }
}
