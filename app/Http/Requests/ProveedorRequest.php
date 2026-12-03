<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProveedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reglas = [
            'cod_tipo_documento' => ['required', 'integer', 'exists:tipo_de_documento,id_tipo_documento'],
            'Nombre'             => ['required', 'string', 'max:20'],
            'Apellido'           => ['required', 'string', 'max:20'],
            'Nombre_comercial'   => ['required', 'string', 'max:20'],
            'direccion'          => ['nullable', 'string', 'max:20'],
            'cod_ciudad'         => ['required', 'integer', 'exists:ciudad,Codigo_ciudad'],
            'Telefono'           => ['nullable', 'string', 'max:15'],
        ];

        // El documento (RUC) es la clave primaria: solo se define al registrar.
        if ($this->isMethod('post')) {
            $reglas['No_documento'] = ['required', 'alpha_num', 'max:20', 'unique:proveedor,No_documento'];
        }

        return $reglas;
    }

    public function messages(): array
    {
        return [
            'required'   => 'El campo :attribute es obligatorio.',
            'max.string' => 'El campo :attribute no puede superar los :max caracteres.',
            'unique'     => 'Ya existe un proveedor con ese :attribute.',
            'exists'     => 'El valor seleccionado en :attribute no es válido.',
            'alpha_num'  => 'El campo :attribute solo admite letras y números.',
            'integer'    => 'El campo :attribute no es válido.',
        ];
    }

    public function attributes(): array
    {
        return [
            'No_documento'       => 'documento',
            'cod_tipo_documento' => 'tipo de documento',
            'Nombre'             => 'nombre',
            'Apellido'           => 'apellido',
            'Nombre_comercial'   => 'nombre comercial',
            'direccion'          => 'dirección',
            'cod_ciudad'         => 'ciudad',
            'Telefono'           => 'teléfono',
        ];
    }
}
