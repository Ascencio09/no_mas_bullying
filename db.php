<?php
/**
 * db.php - Conexión PDO a la base de datos MySQL.
 *
 * PRODUCCIÓN (InfinityFree): edita los valores de abajo con los datos de tu
 * panel (MySQL Databases) ANTES de subir por FTP.
 * LOCAL (XAMPP): se usa el archivo db.local.php (NO se sube a InfinityFree
 * ni a GitHub), así este archivo queda limpio de datos locales.
 */
$config = [
    'host'     => 'sqlXXX.infinityfree.com',      // MySQL Hostname del panel
    'dbname'   => 'if0_XXXXXXXX_nomasbullying',   // MySQL DB Name del panel
    'user'     => 'if0_XXXXXXXX',                 // MySQL User Name del panel
    'password' => 'CLAVE_ASIGNADA',               // Contraseña de tu cuenta
];

if (file_exists(__DIR__ . '/db.local.php')) {
    $config = require __DIR__ . '/db.local.php';
}

/**
 * Devuelve un objeto PDO o null si la conexión falla.
 * Nunca muestra detalles técnicos al visitante (se guardan en el log).
 */
function conectar(): ?PDO
{
    global $config;
    try {
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4";
        return new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        error_log('Error de conexión: ' . $e->getMessage());
        return null;
    }
}
