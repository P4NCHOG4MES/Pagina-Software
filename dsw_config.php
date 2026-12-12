<?php
/*
 * Configuración del sitio.
 *
 * Ya NO hay que configurar ninguna base de datos: los proyectos usan una base
 * interna (SQLite) que se crea sola en la carpeta dsw_data/ (ver dsw_db.php).
 * Las constantes DSW_DB_* se dejan solo para que el código antiguo no falle.
 *
 * IMPORTANTE: no subas este archivo con contraseñas reales a un repositorio público.
 */
define('DSW_DB_HOST', 'localhost');
define('DSW_DB_USER', '');
define('DSW_DB_PASS', '');
define('DSW_DB_NAME', 'dsw');

// Solo para el formulario de contacto de Don Beto (enviar-prueba.php, correo por Gmail).
// Usa una "contraseña de aplicación" de Google, nunca tu contraseña normal.
define('DSW_SMTP_USER', 'PON_AQUI_EL_CORREO');
define('DSW_SMTP_PASS', 'PON_AQUI_LA_CLAVE_DE_APLICACION');

require_once dirname(__FILE__) . '/dsw_db.php';
