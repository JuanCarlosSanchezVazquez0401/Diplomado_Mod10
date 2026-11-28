<?php
// verifica que la pagina se haya abierto enviado datos por post
if ($_SERVER["REQUEST_NETHOD"]!=="POST"){
    header("Location: formulario.php");
    exit;
}

// Valida y limpia cada campo usando filter_input()
$correo = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);

$edad = filter_input(INPUT_POST, "edad", FILTER_VALIDATE_INT, [
    "options" => [
        "min_range" => 18,
        "max_range" => 99
    ]
]);

$nombre = filter_input(INPUT_POST, "nombre", FILTER_SANITIZE_SPECIAL_CHARS);

// Crear un arreglo vacio para ir guardando los mensajes de error

$errores = [];