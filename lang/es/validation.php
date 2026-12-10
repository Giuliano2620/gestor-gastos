<?php

return [
    'required'  => 'El campo :attribute es obligatorio.',
    'string'    => 'El campo :attribute debe ser un texto.',
    'numeric'   => 'El campo :attribute debe ser un número.',
    'date'      => 'El campo :attribute no es una fecha válida.',
    'email'     => 'El campo :attribute debe ser un correo válido.',
    'exists'    => 'El valor seleccionado en :attribute no es válido.',
    'in'        => 'El valor seleccionado en :attribute no es válido.',
    'unique'    => 'Ese :attribute ya está registrado.',
    'confirmed' => 'La confirmación de :attribute no coincide.',

    'max' => [
        'string'  => 'El campo :attribute no puede tener más de :max caracteres.',
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
    ],

    'min' => [
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
    ],

    'gt' => [
        'numeric' => 'El campo :attribute debe ser mayor que :value.',
    ],

    'attributes' => [
        'category_id' => 'categoría',
        'description' => 'descripción',
        'amount'      => 'monto',
        'type'        => 'tipo',
        'date'        => 'fecha',
        'name'        => 'nombre',
        'email'       => 'correo electrónico',
        'password'    => 'contraseña',
    ],
];