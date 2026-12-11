<?php
require __DIR__ . '/includes/init.php';

$errores = [];
$nombre = $correo = $texto = '';
$exito = isset($_GET['ok']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Se limpian los datos recibidos
    $nombre = trim((string) filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW));
    $correo = trim((string) filter_input(INPUT_POST, 'correo', FILTER_UNSAFE_RAW));
    $texto  = trim((string) filter_input(INPUT_POST, 'mensaje', FILTER_UNSAFE_RAW));

    // Honeypot: un bot rellena este campo oculto, una persona no
    if (!empty($_POST['sitio_web'])) { exit; }

    // Capa 2 de validación (servidor)
    if (!csrf_valido()) {
        $errores[] = 'La sesión expiró. Recarga la página e inténtalo de nuevo.';
    }
    if ($nombre !== '' && !preg_match('/^[\p{L}\p{M}\s\.\'-]{2,60}$/u', $nombre)) {
        $errores[] = 'El nombre solo puede tener letras y espacios (2 a 60 caracteres).';
    }
    if ($correo !== '' && (!filter_var($correo, FILTER_VALIDATE_EMAIL) || mb_strlen($correo) > 120)) {
        $errores[] = 'El correo no tiene un formato válido (ejemplo: nombre@correo.com).';
    }
    $largo = mb_strlen($texto);
    if ($largo < 10) {
        $errores[] = 'El mensaje debe tener al menos 10 caracteres.';
    } elseif ($largo > 500) {
        $errores[] = 'El mensaje no puede pasar de 500 caracteres.';
    }

    if (!$errores) {
        $pdo = conectar();
        if ($pdo === null) {
            $errores[] = 'No pudimos guardar tu mensaje por un problema del servidor. Inténtalo más tarde.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO mensajes (nombre, correo, mensaje) VALUES (:n, :c, :m)'
                );
                $stmt->execute([
                    ':n' => $nombre !== '' ? $nombre : 'Anónimo',
                    ':c' => $correo !== '' ? $correo : null,
                    ':m' => $texto,
                ]);
                header('Location: contacto.php?ok=1');
                exit;
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $errores[] = 'No pudimos guardar tu mensaje. Inténtalo más tarde.';
            }
        }
    }
}

$titulo = 'Contacto';
$activa = 'contacto';
require __DIR__ . '/includes/header.php';
?>
<section class="seccion">
    <div class="contenedor">
        <div class="caja">
            <h1>Contacto y reporte</h1>
            <p class="ayuda">Puedes escribir de forma anónima: el nombre y el correo son opcionales.</p>

            <?php if ($exito): ?>
                <div class="aviso aviso-ok" role="status">Tu mensaje se envió y quedó guardado de forma confidencial. Gracias por avisar.</div>
            <?php endif; ?>
            <?php if ($errores): ?>
                <div class="aviso aviso-error" role="alert">
                    Revisa estos puntos:
                    <ul><?php foreach ($errores as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <form method="post" action="contacto.php" data-validar>
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <div class="campo-oculto" aria-hidden="true">
                    <label>No llenar <input type="text" name="sitio_web" tabindex="-1" autocomplete="off"></label>
                </div>

                <label for="nombre">Tu nombre (opcional)</label>
                <input type="text" id="nombre" name="nombre" maxlength="60" placeholder="Anónimo" value="<?= e($nombre) ?>">

                <label for="correo">Correo de contacto (opcional)</label>
                <input type="email" id="correo" name="correo" maxlength="120" placeholder="nombre@correo.com" value="<?= e($correo) ?>">

                <label for="mensaje">Detalles de la situación</label>
                <textarea id="mensaje" name="mensaje" rows="5" required minlength="10" maxlength="500" data-contador="cuenta"
                    placeholder="Describe qué sucedió, dónde y qué tipo de ayuda necesitas."><?= e($texto) ?></textarea>
                <p class="ayuda" id="cuenta">0 / 500 caracteres</p>

                <button class="boton boton-amarillo" type="submit">Enviar mensaje confidencial</button>
            </form>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
