<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de registro</title>
</head>
<body>
    <h1>Formulario de registro </h1>

    <form action="procesamiento.php" method="post" novalidate>
        <div>
            <label for="nombre">Nombre completo:</label><br>
            <input type="text" id="nombre" name="nombre">
        </div>
        <br>
        <div>
            <label for="email">Dirección de correo electrónico</label><br>
            <input type="email" id="email" name="email">
        </div>
        <br>
        <div>
            <label for="edad">Edad:</label><br>
            <input type="text" id="edad" name="edad">
        </div>
        <br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>