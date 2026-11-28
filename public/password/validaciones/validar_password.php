<?php
declare(strict_types=1);
function evaluarReglasPassword(string $password, array $reglas):array{
    $errores = [];
    if($password === ""){
        $errores[] = "La contraseña es obligatoria";
        return $errores;
    }

    $longitud = mb_strlen($password, "UTF-8");

    if ($longitud < $reglas["min_length"]) {
        $errores[] = "Te faltan caracteres: minimo {$reglas["min_length"]} (tienes {$longitud}).";
    }

    if ($longitud > $reglas["max_length"]) {
        $errores[] = "Te sobran caracteres: maximo {$reglas["max_length"]} (tienes {$longitud}).";
    }

    foreach ($reglas["checks"] as $check){
        if(preg_match($check["patterb"],password) !== 1){
            $errores[] = $check["mensaje"];
        }
    }

    return $errores;
}

function validarConfirmacion(string $password, string $confirmacion):array {
    $errores=[];

    if($confirmacion === "") {
        $errores[] = "Debes confirmar contraseña";
        return $errores;
    }

    if($password !== $confirmacion){
        $errores[] = "La confirmacion no coincide con la contraseña";
    }

    return $errores;
}