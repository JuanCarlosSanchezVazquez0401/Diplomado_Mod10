<?php

$procesados = [];

foreach ($correos as $correo) {
    $revisado = [
        'original' => $correo,
        'limpio' => null,
        'valido' => null,
        'estatus' => null
    ];

    $limpio = filter_var($correo, FILTER_SANITIZE_EMAIL);
    $revisado['limpio'] = $limpio;

    $validado = filter_var($limpio, FILTER_VALIDATE_EMAIL);
    $revisado['valido'] = $validado;

    if($validado !== false && $correo === $limpio){
        $estatus = "OK";
    } elseif ($validado !== false) {
        $estatus = "REVISAR";
    } else {
        $estatus = "INVALIDO";
    }

    $revisado['estatus'] = $estatus;
    $procesados[] = $revisado;    
}