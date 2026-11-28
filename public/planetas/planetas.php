<?php
$planetas = [
    [
        'nombre' => 'Mercurio',
        'descripcion' => 'El planeta más cercano al Sol y el más pequeño del Sistema Solar.'
    ],
    [
        'nombre' => 'Venus',
        'descripcion' => 'Similar a la Tierra en tamaño, pero con una atmósfera densa y muy calurosa.'
    ],
    [
        'nombre' => 'Tierra',
        'descripcion' => 'Nuestro planeta, el único conocido hasta ahora que alberga vida y agua líquida.'
    ],
    [
        'nombre' => 'Marte',
        'descripcion' => 'Conocido como el planeta rojo debido al óxido de hierro en su superficie.'
    ],
    [
        'nombre' => 'Júpiter',
        'descripcion' => 'El planeta más grande del Sistema Solar, un gigante gaseoso con una gran mancha roja.'
    ],
    [
        'nombre' => 'Saturno',
        'descripcion' => 'Destaca por su extenso sistema de anillos compuestos de hielo y partículas rocosas.'
    ],
    [
        'nombre' => 'Urano',
        'descripcion' => 'Un gigante de hielo con un color azul verdoso y una inclinación axial muy pronunciada.'
    ],
    [
        'nombre' => 'Neptuno',
        'descripcion' => 'El planeta más alejado del Sol, caracterizado por sus intensos vientos y tono azul profundo.'
    ]
];

$planetaElegido = $_GET['planeta'] ?? null;
$nombre = null;
$descripcion = null;

if (!is_null($planetaElegido) && array_key_exists($planetaElegido, $planetas)) {
    // array_key_exists = [buscaindice, arrelgo donde busca]
    $nombre = $planetas[$planetaElegido]['nombre'];
    $descripcion = $planetas[$planetaElegido]['descripcion'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Planetas</title>
</head>
<body>
    <h1>Planetas</h1>

    <?php if (!is_null($planetaElegido) && array_key_exists($planetaElegido, $planetas)): ?>
        <h2><?php echo $nombre; ?></h2>
        <p><?php echo $descripcion; ?></p>
    <?php else: ?>
        <p>Indique un número válido de planeta (0 al 7) para conocer su descripción.</p>
    <?php endif; ?>
</body>
</html>