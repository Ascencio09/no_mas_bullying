<?php
// Variables esperadas: $titulo (string) y $activa (string)
$enlaces = [
    'inicio'    => ['index.php',     'Inicio'],
    'biografia' => ['biografia.php', 'Biografía'],
    'contacto'  => ['contacto.php',  'Contacto'],
    'correo'    => ['correo.php',    'Correo'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Campaña educativa para prevenir el acoso escolar: información, apoyo y un canal para pedir ayuda.">
    <title><?= e($titulo) ?> | No Más Bullying</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<a class="saltar" href="#contenido">Saltar al contenido</a>
<header class="cabecera">
    <div class="contenedor barra">
        <a class="marca" href="index.php">
            <img src="img/logo.png" width="40" height="40" alt="">
            <span>No Más Bullying</span>
        </a>
        <nav aria-label="Principal">
            <ul class="menu">
                <?php foreach ($enlaces as $clave => [$url, $texto]): ?>
                    <li><a href="<?= e($url) ?>"<?= $clave === $activa ? ' aria-current="page"' : '' ?>><?= e($texto) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <a class="boton boton-amarillo" href="contacto.php">Pedir ayuda</a>
    </div>
</header>
<main id="contenido">
