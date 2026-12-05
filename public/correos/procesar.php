<? 
session_start();

if($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form.php");
    exit;
}

//recibe
$correo_crudo = trim((string)filter_input(INPUT_POST, "correo"));
$clave_cruda = trim((string)filter_input(INPUT_POST, "clave"));

//valida

//validacion correo 

$errores = [];

if($correo_crudo === ""){
    $errores[] = "El correo es obligatorio.";
} elseif (filter_input(INPUT_POST, "correo", FILTER_VALIDATE_EMAIL) === false) {
    $errores[] = "El correo no es válido.";
}

//validacion clave

if ($clave_cruda === '') {
    $errores[] = 'La clave numérica es obligatoria.';
} elseif (filter_var($clave_cruda, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
    $errores[] = 'La clave numérica debe ser un entero positivo.';
}

if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    $_SESSION['previo'] = [
        'correo' => $correo_crudo,
        'clave'  => $clave_cruda,
    ];
    header('Location: form.php');
    exit;
}

$_SESSION['resultado'] = [
    'correo' => $correo_crudo,
    'clave'  => (string) $clave_cruda,
];

header('Location: resultado.php');
exit;