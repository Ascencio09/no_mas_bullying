<?php
require __DIR__ . '/includes/init.php';

$errores = [];
$correo = '';
$exito = isset($_GET['ok']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = strtolower(trim((string) filter_input(INPUT_POST, 'correo', FILTER_UNSAFE_RAW)));

    if (!csrf_valido()) {
        $errores[] = 'La sesión expiró. Recarga la página e inténtalo de nuevo.';
    }
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || mb_strlen($correo) > 120) {
        $errores[] = 'Escribe un correo válido (ejemplo: nombre@correo.com).';
    }
    if (empty($_POST['acepto'])) {
        $errores[] = 'Debes aceptar recibir información para suscribirte.';
    }

    if (!$errores) {
        $pdo = conectar();
        if ($pdo === null) {
            $errores[] = 'No pudimos registrar tu correo por un problema del servidor. Inténtalo más tarde.';
        } else {
            try {
                $stmt = $pdo->prepare('INSERT INTO suscriptores (correo) VALUES (:c)');
                $stmt->execute([':c' => $correo]);
                header('Location: correo.php?ok=1');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') { // llave UNIQUE duplicada
                    $errores[] = 'Ese correo ya está registrado.';
                } else {
                    error_log($e->getMessage());
                    $errores[] = 'No pudimos registrar tu correo. Inténtalo más tarde.';
                }
            }
        }
    }
}

$titulo = 'Correo';
$activa = 'correo';
require __DIR__ . '/includes/header.php';
?>
<section class="seccion">
    <div class="contenedor">
        <div class="caja">
            <h1>Recibe información por correo</h1>
            <p class="ayuda">Te enviaremos guías para reconocer y prevenir el acoso escolar. Solo guardamos tu correo.</p>

            <?php if ($exito): ?>
                <div class="aviso aviso-ok" role="status">Listo, tu correo quedó registrado.</div>
            <?php endif; ?>
            <?php if ($errores): ?>
                <div class="aviso aviso-error" role="alert">
                    Revisa estos puntos:
                    <ul><?php foreach ($errores as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <form method="post" action="correo.php">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <label for="correo">Tu correo electrónico</label>
                <input type="email" id="correo" name="correo" required maxlength="120" placeholder="nombre@correo.com" value="<?= e($correo) ?>">
                <label style="font-weight:500"><input type="checkbox" name="acepto" value="1" required> Acepto recibir información de la campaña</label>
                <button class="boton boton-amarillo" type="submit">Suscribirme</button>
            </form>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
