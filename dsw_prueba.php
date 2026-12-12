<?php
/* Prueba rápida del servidor. Ábrelo una vez en el navegador (tusitio/dsw_prueba.php)
   y BÓRRALO después. Comprueba que PHP, SQLite y la carpeta dsw_data funcionan. */
header('Content-Type: text/html; charset=utf-8');
require_once dirname(__FILE__) . '/dsw_config.php';

$filas = array();
function ok($t, $bien, $extra = '') {
    global $filas;
    $filas[] = '<tr><td>' . htmlspecialchars($t) . '</td><td style="color:' . ($bien ? '#0a7a2f' : '#b00020') . ';font-weight:bold">' . ($bien ? 'OK' : 'FALLA') . '</td><td>' . htmlspecialchars($extra) . '</td></tr>';
}
ok('Versión de PHP', version_compare(PHP_VERSION, '7.0.0', '>='), PHP_VERSION);
ok('Extensión PDO', class_exists('PDO'));
$drv = class_exists('PDO') ? PDO::getAvailableDrivers() : array();
ok('Controlador SQLite (pdo_sqlite)', in_array('sqlite', $drv), implode(', ', $drv));
$dir = dirname(__FILE__) . '/dsw_data';
@mkdir($dir, 0755, true);
ok('Carpeta dsw_data con permiso de escritura', is_dir($dir) && is_writable($dir), $dir);
try {
    $pdo = dsw_pdo();
    ok('Base de datos interna abierta', true);
    $pdo->exec('CREATE TABLE IF NOT EXISTS dsw_prueba (id INTEGER PRIMARY KEY AUTOINCREMENT, t TEXT)');
    $pdo->exec("INSERT INTO dsw_prueba (t) VALUES ('hola')");
    $n = (int) $pdo->query('SELECT COUNT(*) FROM dsw_prueba')->fetchColumn();
    ok('Escribir y leer', $n > 0, $n . ' fila(s) de prueba');
    $pdo->exec('DROP TABLE dsw_prueba');
    $c = (int) $pdo->query('SELECT COUNT(*) FROM `cinepolis_películas`')->fetchColumn();
    ok('Tablas de los proyectos creadas', $c >= 0, 'cinepolis_películas: ' . $c . ' película(s)');
    $con = new DswMysqli();
    $r = $con->query('SELECT COUNT(*) AS n FROM `cinepolis_usuarios`');
    ok('Capa de compatibilidad mysqli', is_object($r), is_object($r) ? 'consulta correcta' : $con->error);
} catch (Exception $e) {
    ok('Base de datos interna', false, $e->getMessage());
}
echo '<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Prueba del servidor</title></head><body style="font-family:sans-serif;max-width:760px;margin:2rem auto"><h1>Prueba del servidor</h1><table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">' . implode('', $filas) . '</table><p>Si todo dice OK, los proyectos con base de datos ya funcionan. Borra este archivo cuando termines.</p></body></html>';
