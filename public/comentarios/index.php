<?php

$enviado = ($_SERVER["REQUEST_METHOD"] === "POST");
$comentarioCrudo = $_POST["comentario"] ?? "";
$comentarioSeguro = "";
$error = null;
$etiquetasPermitidas = ["b", "i", "p", "br", "ul", "ol", "li"];

if ($enviado) {
    require_once __DIR__ . "/validad.php";

    if ($error === null) {
        $tagsPermitidosStr = "<" . implode("><", $etiquetasPermitidas) . ">";
        $comentarioSeguro = strip_tags($comentarioLimpio, $tagsPermitidosStr);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comentarios</title>
</head>
<body>
    <?php if ($enviado && $error === null): ?>
        <h1>Gracias por tu comentario</h1>

        <div>
            <?php echo $comentarioSeguro; ?>
        </div>

        <p><a href="index.php">Regresar al formulario</a></p>
    <?php else: ?>
        <h1>Comentarios</h1>

        <form method="post" action="index.php">
            <label for="comentario">Ingresa un comentario:</label><br>
            <textarea id="comentario" name="comentario" rows="6" cols="50"><?php echo htmlspecialchars($comentarioCrudo, ENT_QUOTES, "UTF-8"); ?></textarea>

            <?php if ($error !== null): ?>
                <p><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
            <?php endif; ?>

            <p>Se permiten las siguientes etiquetas: <b>&lt;b&gt;&lt;i&gt;&lt;p&gt;&lt;br&gt;&lt;ul&gt;&lt;ol&gt;&lt;li&gt;</b></p>

            <button type="submit">Enviar</button>
        </form>
    <?php endif; ?>
</body>
</html>