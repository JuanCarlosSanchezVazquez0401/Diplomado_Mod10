<?php

$error = null;
$comentarioLimpio = trim($comentarioCrudo);

if ($comentarioLimpio === "") {
    $error = "El comentario es obligatorio.";
}

if ($error === null) {
    preg_match_all('/<\/?([a-zA-Z0-9]+)\b[^>]*>/', $comentarioLimpio, $coincidencias);

    foreach ($coincidencias[1] as $etiquetaEncontrada) {
        $nombreTag = strtolower($etiquetaEncontrada);

        if (!in_array($nombreTag, $etiquetasPermitidas, true)) {
            $error = "Solo se permiten las etiquetas enlistadas";
            break;
        }
    }
}