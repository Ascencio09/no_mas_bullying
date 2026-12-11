<?php
require __DIR__ . '/includes/init.php';

$mensaje = '';
$tipo = '';
$pdo = conectar();

// ----- Encuesta booleana (Sí / No) -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capa 2 de validación: el servidor revisa de nuevo todo
    $respuesta = filter_input(INPUT_POST, 'respuesta', FILTER_VALIDATE_INT);
    if (!csrf_valido()) {
        $mensaje = 'La sesión expiró. Recarga la página e inténtalo de nuevo.';
        $tipo = 'error';
    } elseif ($respuesta !== 0 && $respuesta !== 1) {
        $mensaje = 'Elige una respuesta: Sí o No.';
        $tipo = 'error';
    } elseif ($pdo === null) {
        $mensaje = 'No pudimos guardar tu respuesta. Inténtalo más tarde.';
        $tipo = 'error';
    } else {
        $stmt = $pdo->prepare('INSERT INTO encuestas (respuesta) VALUES (:r)');
        $stmt->execute([':r' => $respuesta]);
        $_SESSION['flash'] = 'Gracias por responder la encuesta.';
        header('Location: index.php#encuesta');
        exit;
    }
}
if (!empty($_SESSION['flash'])) {
    $mensaje = $_SESSION['flash'];
    $tipo = 'ok';
    unset($_SESSION['flash']);
}

// ----- Lectura de resultados desde la BD -----
$si = 0; $no = 0;
if ($pdo !== null) {
    try {
        $filas = $pdo->query('SELECT respuesta, COUNT(*) AS total FROM encuestas GROUP BY respuesta')->fetchAll();
        foreach ($filas as $f) {
            if ((int) $f['respuesta'] === 1) { $si = (int) $f['total']; }
            else { $no = (int) $f['total']; }
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
    }
}
$total = $si + $no;
$pct_si = $total > 0 ? round($si * 100 / $total) : 0;
$pct_no = $total > 0 ? 100 - $pct_si : 0;

$titulo = 'Inicio';
$activa = 'inicio';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="contenedor hero-grid">
        <div>
            <h1>Detener el bullying empieza con todos nosotros</h1>
            <p>Un espacio para estudiantes, familias y docentes. Aquí encuentras información y un canal para pedir ayuda o reportar una situación de acoso escolar o digital.</p>
            <div class="acciones">
                <a class="boton boton-amarillo" href="contacto.php">Pedir ayuda gratis</a>
                <a class="boton boton-borde" href="#pilares">Cómo actuar</a>
            </div>
        </div>
        <img src="img/banner.webp" width="600" height="400" alt="Ilustración morada con un corazón: cuidarnos y respetarnos es tarea de toda la comunidad escolar">
    </div>
</section>

<section class="seccion" id="pilares">
    <div class="contenedor">
        <div class="centro">
            <h2>Tres pasos para marcar la diferencia</h2>
            <p>Acciones simples para frenar el acoso a tiempo.</p>
        </div>
        <div class="rejilla">
            <article class="tarjeta"><h3>1. Identifica</h3><p>Reconoce las señales de alerta físicas, emocionales y digitales del acoso, en la escuela y en redes.</p></article>
            <article class="tarjeta"><h3>2. Actúa</h3><p>Conoce cómo reportar de forma confidencial y detener la violencia sin ponerte en riesgo.</p></article>
            <article class="tarjeta"><h3>3. Apoya</h3><p>Escucha y acompaña a quien lo sufre, y ayúdale a buscar apoyo profesional.</p></article>
        </div>
    </div>
</section>

<section class="banner">
    <div class="contenedor">
        <h2>¿Necesitas hablar con alguien ahora mismo?</h2>
        <p>En México, la Línea de la Vida atiende gratis y de forma confidencial al <strong>800 911 2000</strong>. Si estás en peligro inmediato, llama al <strong>911</strong>.</p>
        <a class="boton boton-amarillo" href="contacto.php">Escribirnos un mensaje</a>
    </div>
</section>

<section class="seccion" id="encuesta">
    <div class="contenedor">
        <div class="caja">
            <h2>Encuesta rápida</h2>
            <?php if ($mensaje !== ''): ?>
                <div class="aviso aviso-<?= e($tipo) ?>" role="status"><?= e($mensaje) ?></div>
            <?php endif; ?>
            <form method="post" action="index.php#encuesta" data-validar-simple>
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <fieldset style="border:0;padding:0;margin:0">
                    <legend>¿Has visto o vivido bullying en tu escuela?</legend>
                    <div class="opciones">
                        <label><input type="radio" name="respuesta" value="1" required> Sí</label>
                        <label><input type="radio" name="respuesta" value="0" required> No</label>
                    </div>
                </fieldset>
                <button class="boton boton-amarillo" type="submit">Enviar respuesta</button>
            </form>
            <h3 style="margin-top:2rem">Resultados (<?= $total ?> respuestas)</h3>
            <p>Sí: <?= $pct_si ?>%</p>
            <div class="barra-res"><span style="width:<?= $pct_si ?>%"></span></div>
            <p>No: <?= $pct_no ?>%</p>
            <div class="barra-res"><span style="width:<?= $pct_no ?>%"></span></div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
