<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reglas = [
            'cod_tipo_documento' => ['required', 'integer', 'exists:tipo_de_documento,id_tipo_documento'],
            'Nombres'            => ['required', 'string', 'max:60'],
            'Apellidos'          => ['required', 'string', 'max:60'],
            'Direccion'          => ['nullable', 'string', 'max:255'],
            'cod_ciudad'         => ['required', 'integer', 'exists:ciudad,Codigo_ciudad'],
            'Telefono'           => ['nullable', 'string', 'max:20'],
        ];

        // El documento es la clave primaria: solo se define al registrar, no al editar.
        if ($this->isMethod('post')) {
            $reglas['Documento'] = ['required', 'alpha_num', 'max:15', 'unique:cliente,Documento'];
        }

        return $reglas;
    }

    public function messages(): array
    {
        return [
            'required'         => 'El campo :attribute es obligatorio.',
            'max.string'       => 'El campo :attribute no puede superar los :max caracteres.',
            'unique'           => 'Ya existe un cliente con ese :attribute.',
            'Documento.unique' => 'Este número de documento ya está registrado.',
            'exists'           => 'El valor seleccionado en :attribute no es válido.',
            'alpha_num'        => 'El campo :attribute solo admite letras y números.',
            'integer'          => 'El campo :attribute no es válido.',
        ];
    }

    public function attributes(): array
    {
        return [
            'Documento'          => 'documento',
            'cod_tipo_documento' => 'tipo de documento',
            'Nombres'            => 'nombres',
            'Apellidos'          => 'apellidos',
            'Direccion'          => 'dirección',
            'cod_ciudad'         => 'ciudad',
            'Telefono'           => 'teléfono',
        ];
    }
}