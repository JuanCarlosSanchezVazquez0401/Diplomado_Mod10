<?php

require __DIR__ . '/datos.php';
require __DIR__ . '/procesar.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Limpiar correos</title>
</head>
<body>
    <h1>Limpiar correos</h1>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Original</th>
                <th>Limpio</th>
                <th>Validado</th>
                <th>Estatus</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($procesados as $r): ?>
                <tr>
                    <td><?php echo htmlspecialchars($r['original'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($r['limpio'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo $r['valido'] !== false ? htmlspecialchars($r['valido'], ENT_QUOTES, 'UTF-8') : '&nbsp;'; ?></td>
                    <td><?php echo htmlspecialchars($r['estatus'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>