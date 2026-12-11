<?php
require __DIR__ . '/includes/init.php';
$titulo = 'Biografía';
$activa = 'biografia';
require __DIR__ . '/includes/header.php';
?>
<section class="seccion">
    <div class="contenedor bio">
        <img src="img/logo.png" width="220" height="220" alt="Logotipo de No Más Bullying">
        <div>
            <h1>Biografía</h1>
            <h2>Sobre el proyecto</h2>
            <p>No Más Bullying nació como proyecto de la materia Implementación de Aplicaciones Web. Su objetivo es ofrecer a estudiantes un canal digital seguro para informarse, pedir ayuda y enviar mensajes sobre situaciones de acoso escolar.</p>
            <h2>Sobre el autor</h2>
            <p>[TU NOMBRE COMPLETO], estudiante de [SEMESTRE Y GRUPO] en [TU ESCUELA]. Desarrollé este sitio con HTML, CSS, JavaScript, PHP y MySQL, y lo publiqué con GitHub, FileZilla e InfinityFree.</p>
            <h2>Qué aprendí</h2>
            <p>A usar Git y GitHub, a publicar un sitio en un servidor real, a guardar datos con consultas preparadas (PDO) y a proteger formularios contra inyección SQL y XSS.</p>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
