<?php

return [
    "min_length" => 8,
    "max_length" => 24,
    // cada regla tiene su propio patron y el mensaje exacto si no se cumple
    "checks" => [
        "minuscula" => [
        "pattern" => "/[a-z]/",
        "mensaje" => "falta al menos una letra minuscula (a-z)",
        ],
        "mayuscula" => [
        "pattern" => "/[A-Z]/",
        "mensaje" => "falta al menos una letra mayuscula (A-Z)",
        ],
        "numero" => [
        "pattern" => "/\d/",
        "mensaje" => "falta al menos numero (0-9)",
        ],
        'especial' => [
            'pattern' => '/[^A-Za-z0-9\s]/',
            'mensaje' => 'Falta al menos un carácter especial (ej. @, #, $, %, !).',
        ],
        'sin_espacios' => [
            'pattern' => '/^\S+$/',
            'mensaje' => 'No debe contener espacios en blanco ni saltos de línea.',
        ],
    ]
];