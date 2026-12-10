<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'string'   => 'El campo :attribute debe ser un texto.',
    'numeric'  => 'El campo :attribute debe ser un número.',
    'date'     => 'El campo :attribute no es una fecha válida.',
    'exists'   => 'El valor seleccionado en :attribute no es válido.',
    'in'       => 'El valor seleccionado en :attribute no es válido.',

    'max' => [
        'string'  => 'El campo :attribute no puede tener más de :max caracteres.',
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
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
    ],
];