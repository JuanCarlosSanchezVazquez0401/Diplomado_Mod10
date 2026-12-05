<?php

session_start();

$errores = $_SESSION['errores'] ?? [];
$previo = $_SESSION['previo'] ?? [
    "correo" => "",
    "clave" => "",
];

unset($_SESSION['errores'], $_SESSION['previo']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
</head>
<body>
    <h1>Formulario</h1>

    <?php if (!empty($errores)): ?>
        <ul>
            <?php foreach ($errores as $mensaje): ?>
                <li><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="procesar.php" method="post">
        <div>
            <label for="correo">Correo electrónico</label><br>
            <input
                type="text"
                id="correo"
                name="correo"
                value="<?php echo htmlspecialchars($previo['correo'], ENT_QUOTES, 'UTF-8'); ?>"
            >
        </div>

        <div>
            <label for="clave">Clave numérica</label><br>
            <input
                type="text"
                id="clave"
                name="clave"
                value="<?php echo htmlspecialchars($previo['clave'], ENT_QUOTES, 'UTF-8'); ?>"
            >
        </div>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>