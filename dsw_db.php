<?php
/*
 * DSW - base de datos interna de los proyectos.
 *
 * Los proyectos NO necesitan un servidor MySQL ni ninguna configuración:
 *  - Los proyectos con formularios "de adorno" no guardan nada (los formularios
 *    funcionan y muestran su mensaje, pero los datos se descartan).
 *  - Los proyectos que sí leen datos (inicio de sesión, listados) usan un archivo
 *    SQLite que se crea solo, la primera vez, en la carpeta dsw_data/.
 *
 * Este archivo reemplaza las funciones mysqli_* y la conexión PDO de los proyectos.
 * Requisito del servidor: PHP con la extensión pdo_sqlite (casi todos los hostings).
 */
if (defined('DSW_DB_CARGADO')) { return; }
define('DSW_DB_CARGADO', 1);
define('DSW_ESQUEMA_VERSION', 1);

if (!defined('MYSQLI_ASSOC')) { define('MYSQLI_ASSOC', 1); }
if (!defined('MYSQLI_NUM')) { define('MYSQLI_NUM', 2); }
if (!defined('MYSQLI_BOTH')) { define('MYSQLI_BOTH', 3); }

/* Proyectos cuyas tablas solo se escriben (formularios) y nunca se leen. */
function dsw_proyectos_sin_bd() {
    return array('autodrive', 'cafe-elchunche', 'cinemark', 'dulcemagia', 'pasteleriacarlitajoya', 'proyecto-adoc', 'proyecto-centro-de-bienestar-emocional', 'proyecto-diforno', 'proyecto-fitnessworld', 'proyecto-food-divcode', 'proyecto-freakyfood', 'proyecto-japenessefood', 'proyecto-md', 'proyecto-panaderiasanjose', 'proyecto-programacion-orientada-a-objetos', 'proyecto-sanpedro', 'proyecto-starscoffe', 'proyecto-techzone', 'proyecto-theabys', 'proyecto-thehouseofsport', 'proyecto-tiendanetosport', 'proyecto-vidri', 'proyecto-zonadigital', 'radioshack', 'starlilasv', 'superrepuestos', 'thecooffeelove');
}

/* Carpeta del proyecto que está ejecutándose (primera carpeta bajo la raíz del sitio). */
function dsw_proyecto_actual() {
    $raiz = realpath(dirname(__FILE__));
    $script = isset($_SERVER['SCRIPT_FILENAME']) ? realpath($_SERVER['SCRIPT_FILENAME']) : false;
    if ($raiz === false || $script === false) { return ''; }
    $raiz = str_replace('\\', '/', $raiz);
    $script = str_replace('\\', '/', $script);
    if (strpos($script, $raiz . '/') !== 0) { return ''; }
    $partes = explode('/', substr($script, strlen($raiz) + 1));
    return $partes[0];
}

function dsw_ruta_sqlite() {
    $dir = dirname(__FILE__) . '/dsw_data';
    if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
    if (is_dir($dir) && !file_exists($dir . '/.htaccess')) {
        @file_put_contents($dir . '/.htaccess', "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\n");
        @file_put_contents($dir . '/index.html', '');
    }
    return $dir . '/bd_' . substr(sha1(dirname(__FILE__) . php_uname('n') . 'dsw'), 0, 24) . '.sqlite';
}

function dsw_esquema_sql() {
    return <<<'DSW_SQL'
CREATE TABLE IF NOT EXISTS `aprende_uml_publicaciones` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `titulo` TEXT COLLATE NOCASE, `contenido` TEXT COLLATE NOCASE, `portada` TEXT COLLATE NOCASE, `categoria` TEXT COLLATE NOCASE, `video_url` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `aprende_uml_libros` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `titulo` TEXT COLLATE NOCASE, `descripcion` TEXT COLLATE NOCASE, `fecha` TEXT COLLATE NOCASE, `portada` TEXT COLLATE NOCASE, `pdf` TEXT COLLATE NOCASE, `categoria` TEXT COLLATE NOCASE, `autor` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `aprende_uml_categoria` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `categoria` TEXT COLLATE NOCASE, `portada` TEXT COLLATE NOCASE, `titulo` TEXT COLLATE NOCASE, `contenido` TEXT COLLATE NOCASE, `video_url` TEXT COLLATE NOCASE, `pdf` TEXT COLLATE NOCASE, `descripcion` TEXT COLLATE NOCASE, `fecha` TEXT COLLATE NOCASE, `autor` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `cinestarlight_clientes` (`ID` INTEGER PRIMARY KEY AUTOINCREMENT, `Nombre` TEXT COLLATE NOCASE, `Apellido` TEXT COLLATE NOCASE, `Email` TEXT COLLATE NOCASE, `Teléfono` TEXT COLLATE NOCASE, `DUI` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `cinestarlight_pago` (`ID` INTEGER PRIMARY KEY AUTOINCREMENT, `Titular` TEXT COLLATE NOCASE, `N°Tarjeta` TEXT COLLATE NOCASE, `Cvv` TEXT COLLATE NOCASE, `Expiración` TEXT COLLATE NOCASE)
-- ;;
CREATE TRIGGER IF NOT EXISTS `cinestarlight_pago_sin_tarjeta` AFTER INSERT ON `cinestarlight_pago` BEGIN UPDATE `cinestarlight_pago` SET `N°Tarjeta`='', `Cvv`='', `Expiración`='' WHERE rowid = NEW.rowid; END
-- ;;
CREATE TABLE IF NOT EXISTS `cinestarlight_boletos` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `Película` TEXT COLLATE NOCASE, `ClienteID` TEXT COLLATE NOCASE, `Asientos` TEXT COLLATE NOCASE, `HoraFuncion` TEXT COLLATE NOCASE, `PagoID` TEXT COLLATE NOCASE, `PagoTotal` TEXT COLLATE NOCASE, `FechaCompra` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `american_airline_datos` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre` TEXT COLLATE NOCASE, `destino` TEXT COLLATE NOCASE, `email` TEXT COLLATE NOCASE, `telefono` TEXT COLLATE NOCASE, `fecha` TEXT COLLATE NOCASE, `why` TEXT COLLATE NOCASE, `clase` TEXT COLLATE NOCASE, `precio` NUMERIC, `personas` NUMERIC)
-- ;;
CREATE TABLE IF NOT EXISTS `american_airline_usuarios` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre_completo` TEXT COLLATE NOCASE, `correo` TEXT COLLATE NOCASE, `nombre_usuario` TEXT COLLATE NOCASE, `contrasena` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `burgerweb_tabla_form` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre` TEXT COLLATE NOCASE, `usuario` TEXT COLLATE NOCASE, `contraseña` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `cinepolis_películas` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre` TEXT COLLATE NOCASE, `sinopsis` TEXT, `categoria_id` TEXT COLLATE NOCASE, `imagen` TEXT DEFAULT 'imagen.jpg', `fecha` TEXT, `hora` TEXT, `precio` REAL)
-- ;;
CREATE TABLE IF NOT EXISTS `cinepolis_usuarios` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre_completo` TEXT COLLATE NOCASE, `correo` TEXT COLLATE NOCASE UNIQUE, `nombre_usuario` TEXT COLLATE NOCASE UNIQUE, `contrasena` TEXT)
-- ;;
CREATE TABLE IF NOT EXISTS `cinepolis_reserva` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre_pelicula` TEXT COLLATE NOCASE, `nombre_reserva` TEXT COLLATE NOCASE, `numero_asiento` INTEGER)
-- ;;
CREATE TABLE IF NOT EXISTS `clinica_registro` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre_completo` TEXT COLLATE NOCASE, `correo_electrónico` TEXT COLLATE NOCASE, `usuario` TEXT COLLATE NOCASE, `contraseña` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `clinica_expedientes` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `Nombre` TEXT COLLATE NOCASE, `Edad` NUMERIC, `Teléfono` TEXT COLLATE NOCASE, `Enfermedades` TEXT COLLATE NOCASE, `Medicamentos` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `clinica_citas` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre` TEXT COLLATE NOCASE, `Usuario_c` TEXT COLLATE NOCASE, `fecha` TEXT COLLATE NOCASE, `hora` TEXT COLLATE NOCASE, `tipo` TEXT COLLATE NOCASE, `motivo` TEXT COLLATE NOCASE, `datos` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `donbeto1_usuarios` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre` TEXT COLLATE NOCASE, `apellidos` TEXT COLLATE NOCASE, `Reservacion` TEXT COLLATE NOCASE, `usuario` TEXT COLLATE NOCASE, `clave` TEXT COLLATE NOCASE, `telefono` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `librosmarcianin_usuarios` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre_completo` TEXT COLLATE NOCASE, `correo` TEXT COLLATE NOCASE, `usuario` TEXT COLLATE NOCASE, `contrasena` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `librosmarcianin_libros` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre` TEXT COLLATE NOCASE, `imagen` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `librosmarcianin_películas` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre` TEXT COLLATE NOCASE, `imagen` TEXT COLLATE NOCASE, `precio` NUMERIC)
-- ;;
CREATE TABLE IF NOT EXISTS `salonangel_crear_cuenta` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `Nombre_Completo` TEXT COLLATE NOCASE, `Correo_Electronico` TEXT COLLATE NOCASE, `Telefono` TEXT COLLATE NOCASE, `Usuario` TEXT COLLATE NOCASE, `Contrasena` TEXT COLLATE NOCASE, `Repetir_Contrasena` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `salonangel_reserva_citas` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `Nombre` TEXT COLLATE NOCASE, `Telefono` TEXT COLLATE NOCASE, `Fecha` TEXT COLLATE NOCASE, `Hora` TEXT COLLATE NOCASE, `AM_PM` TEXT COLLATE NOCASE, `Servicio` TEXT COLLATE NOCASE, `Usuario_r` TEXT COLLATE NOCASE, `Mensaje` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `stamp_lamp_usuarios` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre_completo` TEXT COLLATE NOCASE, `correo` TEXT COLLATE NOCASE, `usuario` TEXT COLLATE NOCASE, `contraseña` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `sunflower_suscripciones` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `gmail` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `sunflower_usuarios` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre_completo` TEXT COLLATE NOCASE, `correo` TEXT COLLATE NOCASE, `usuario` TEXT COLLATE NOCASE, `contrasena` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `sunflower_comentario` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre` TEXT COLLATE NOCASE, `email_c` TEXT COLLATE NOCASE, `telefono` TEXT COLLATE NOCASE, `mensaje` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `technologystore_registrarse` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombres` TEXT COLLATE NOCASE, `apellidos` TEXT COLLATE NOCASE, `correo` TEXT COLLATE NOCASE, `contraseña` TEXT COLLATE NOCASE, `fecha_reg` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `technologystore_productos` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `activo` NUMERIC, `nombre` TEXT COLLATE NOCASE, `descripcion` TEXT COLLATE NOCASE, `precio` NUMERIC, `descuento` NUMERIC, `categoria` TEXT COLLATE NOCASE, `seccion` TEXT COLLATE NOCASE, `ok` TEXT COLLATE NOCASE, `sub` TEXT COLLATE NOCASE, `cantidad` NUMERIC)
-- ;;
CREATE TABLE IF NOT EXISTS `thebestshave_usuarios` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `correo` TEXT COLLATE NOCASE, `consena` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `thebestshave_barberia` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre_completo` TEXT COLLATE NOCASE, `Numero_de_telefono` TEXT COLLATE NOCASE, `Fecha_de_cita` TEXT COLLATE NOCASE, `Mensaje` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `tinker_cars_ty` (`id` TEXT, `Nombre` TEXT COLLATE NOCASE, `Direccion` TEXT COLLATE NOCASE, `Telefono` TEXT COLLATE NOCASE, `codigo` TEXT COLLATE NOCASE, `Tarjeta` TEXT COLLATE NOCASE, `Correo` TEXT COLLATE NOCASE)
-- ;;
CREATE TRIGGER IF NOT EXISTS `tinker_cars_ty_sin_tarjeta` AFTER INSERT ON `tinker_cars_ty` BEGIN UPDATE `tinker_cars_ty` SET `Tarjeta`='' WHERE rowid = NEW.rowid; END
-- ;;
CREATE TABLE IF NOT EXISTS `tinker_cars_usuarios` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `nombre_completo` TEXT COLLATE NOCASE, `correo` TEXT COLLATE NOCASE, `Usuario` TEXT COLLATE NOCASE, `consena` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `todoticket_registrousuario` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `user` TEXT COLLATE NOCASE, `Dui` TEXT COLLATE NOCASE, `pw` TEXT COLLATE NOCASE, `email` TEXT COLLATE NOCASE, `rememberme` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `todoticket_compradeboletos` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `ticketQuantity` TEXT COLLATE NOCASE, `ticketType` TEXT COLLATE NOCASE, `totalPrice` TEXT COLLATE NOCASE, `paymentMethod` TEXT COLLATE NOCASE, `email` TEXT COLLATE NOCASE)
-- ;;
CREATE TABLE IF NOT EXISTS `todoticket_iniciarseccion` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `pw` TEXT COLLATE NOCASE, `email` TEXT COLLATE NOCASE)
-- ;;
INSERT OR IGNORE INTO `cinepolis_películas` (`id`, `nombre`, `sinopsis`, `categoria_id`, `imagen`, `fecha`, `hora`, `precio`) VALUES
(1,  'Oppenheimer',
     'La historia del físico J. Robert Oppenheimer y el desarrollo de la bomba atómica durante la Segunda Guerra Mundial.',
     'Drama', '1693322241_oppenheimer-2885987 (2).jpg', '2023-09-15', '19:00:00', 5.50),
(2,  'Blue Beetle',
     'Un joven recibe un antiguo artefacto alienígena que le otorga una armadura con poderes extraordinarios.',
     'Acción', '1693322411_003_m (2).jpg', '2023-09-15', '17:30:00', 5.00),
(3,  'El Exorcista del Papa',
     'Un sacerdote exorcista investiga la posesión de un niño y destapa un secreto que el Vaticano ha ocultado durante siglos.',
     'Terror', '1693322552_exorcista-papa-3005606 (2).jpg', '2023-09-16', '21:00:00', 5.00),
(4,  'Spider-Man: A través del Spider-Verso',
     'Miles Morales viaja por el multiverso y se enfrenta a una sociedad de Spider-People.',
     'Animación', '1693323148_42305-115953-20230531033258 (2).jpg', '2023-09-16', '15:00:00', 4.50),
(5,  'Megalodón 2',
     'Un equipo de buzos se enfrenta a criaturas gigantes del océano en una misión de rescate submarina.',
     'Acción', '1693323282_keyart_megalodon (2).jpg', '2023-09-17', '18:30:00', 5.00),
(6,  'Tortugas Ninja: Caos mutante',
     'Las cuatro tortugas adolescentes intentan ser aceptadas por los humanos mientras enfrentan a una banda de mutantes.',
     'Animación', '1693323443_2-d (2).jpg', '2023-09-17', '14:00:00', 4.50),
(7,  'Bohemian Rhapsody',
     'La historia de Freddie Mercury y el ascenso de la banda Queen hasta su legendaria actuación en Live Aid.',
     'Biografía', '1693323539_1518397 (2).jpg', '2023-09-18', '20:00:00', 4.00),
(8,  'Terrifier 2',
     'Art el Payaso regresa para aterrorizar a una joven y a su hermano en la noche de Halloween.',
     'Terror', '1693323613_2297863 (2).jpg', '2023-09-18', '22:00:00', 5.00),
(9,  'Rápidos y Furiosos X',
     'Dom Toretto y su familia enfrentan al enemigo más peligroso que han tenido, surgido de su pasado.',
     'Acción', '1693323795_41958-723264-20230519041114 (2).jpg', '2023-09-19', '19:30:00', 5.00),
(10, 'La Monja 2',
     'En 1956, un sacerdote es asesinado y una monja con vínculos con el mal debe enfrentarse a una fuerza demoníaca.',
     'Terror', '1693323935_jc0t2q2bq2r4Vhdcf9suEpoJxN7 (2).jpg', '2023-09-19', '21:30:00', 5.00),
(11, 'Barbie',
     'Barbie y Ken viven en Barbieland hasta que una crisis existencial los lleva al mundo real.',
     'Comedia', '1693341671_5479684 (2).jpg', '2023-09-20', '16:00:00', 5.00),
(12, 'Una Voz Silenciosa',
     'Un joven arrepentido de haber acosado a una compañera sorda busca redimirse y reconectar con ella.',
     'Anime', '1693874524_wIN7wlxyZTxqkstDodMUS9ABel8 (2).jpg', '2023-09-20', '18:00:00', 4.00),
(13, 'A dos metros de ti',
     'Dos adolescentes con fibrosis quística deben mantenerse a distancia, pero se enamoran.',
     'Romance', '1693940515_unnamed.jpg', '2023-09-21', '17:00:00', 4.00),
(14, 'Yo antes de ti',
     'Una joven cuidadora y un hombre tetrapléjico cambian la vida del otro de forma inesperada.',
     'Romance', '1694468106_20d5708d15616c1cacb57351d47118756a5abd3037583b62b8ebe44525ae54d9._RI_TTW_.jpg', '2023-09-21', '19:00:00', 4.00),
(15, 'Annabelle',
     'Una muñeca poseída aterroriza a una familia y desata una cadena de sucesos sobrenaturales.',
     'Terror', '1694468459_002_m.jpg', '2023-09-22', '21:00:00', 4.50)
DSW_SQL;
}

function dsw_crear_tablas($pdo) {
    $partes = explode("\n-- ;;\n", str_replace("\r", '', dsw_esquema_sql()));
    foreach ($partes as $s) {
        $s = trim($s);
        if ($s === '') { continue; }
        try { $pdo->exec($s); } catch (Exception $e) { }
    }
}

/* Datos iniciales que tú editas en dsw_semilla.sql (se aplican cuando el archivo cambia). */
function dsw_aplicar_semilla($pdo) {
    $f = dirname(__FILE__) . '/dsw_semilla.sql';
    if (!is_file($f)) { return; }
    $txt = file_get_contents($f);
    $hash = md5($txt);
    $pdo->exec('CREATE TABLE IF NOT EXISTS dsw_meta (clave TEXT PRIMARY KEY, valor TEXT)');
    $st = $pdo->prepare('SELECT valor FROM dsw_meta WHERE clave = ?');
    $st->execute(array('semilla'));
    $v = $st->fetchColumn();
    if ($v === $hash) { return; }
    $txt = preg_replace('/^\s*--.*$/m', '', str_replace("\r", '', $txt));
    foreach (explode(";\n", $txt . "\n") as $s) {
        $s = trim($s);
        if ($s === '') { continue; }
        try { $pdo->exec($s); } catch (Exception $e) { }
    }
    $ins = $pdo->prepare('INSERT OR REPLACE INTO dsw_meta (clave, valor) VALUES (?, ?)');
    $ins->execute(array('semilla', $hash));
}

/* Conexión PDO compartida a la base interna. */
function dsw_pdo() {
    static $pdo = null;
    if ($pdo !== null) { return $pdo; }
    if (!class_exists('PDO') || !in_array('sqlite', PDO::getAvailableDrivers())) {
        throw new Exception('Este servidor no tiene SQLite (pdo_sqlite) activado.');
    }
    $ruta = dsw_ruta_sqlite();
    $pdo = new PDO('sqlite:' . $ruta);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA busy_timeout = 5000');
    $v = (int) $pdo->query('PRAGMA user_version')->fetchColumn();
    if ($v < DSW_ESQUEMA_VERSION) {
        dsw_crear_tablas($pdo);
        $pdo->exec('PRAGMA user_version = ' . DSW_ESQUEMA_VERSION);
    }
    dsw_aplicar_semilla($pdo);
    return $pdo;
}

/* Convierte SQL de MySQL a SQLite en los casos que usan los proyectos. */
function dsw_traducir($sql) {
    $sql = preg_replace('/\bINSERT\s+IGNORE\b/i', 'INSERT OR IGNORE', $sql);
    $sql = preg_replace('/\bVALUE\s*\(/i', 'VALUES (', $sql);
    $sql = preg_replace('/\bNOW\s*\(\s*\)/i', "datetime('now','localtime')", $sql);
    $sql = preg_replace('/\bCURDATE\s*\(\s*\)/i', "date('now','localtime')", $sql);
    $sql = str_replace("\\'", "''", $sql);
    return $sql;
}

class DswResultado {
    public $num_rows = 0;
    private $filas = array();
    private $pos = 0;
    public function __construct($filas) {
        $this->filas = $filas;
        $this->num_rows = count($filas);
    }
    public function fetch_assoc() {
        if ($this->pos >= count($this->filas)) { return null; }
        return $this->filas[$this->pos++];
    }
    public function fetch_array($modo = 3) {
        $f = $this->fetch_assoc();
        if ($f === null) { return null; }
        $num = array_values($f);
        if ($modo == 1) { return $f; }
        if ($modo == 2) { return $num; }
        $r = $f;
        foreach ($num as $i => $v) { $r[$i] = $v; }
        return $r;
    }
    public function fetch_row() {
        $f = $this->fetch_assoc();
        return ($f === null) ? null : array_values($f);
    }
    public function fetch_object() {
        $f = $this->fetch_assoc();
        return ($f === null) ? null : (object) $f;
    }
    public function fetch_all($modo = 2) {
        $out = array();
        while (($f = $this->fetch_array($modo)) !== null) { $out[] = $f; }
        return $out;
    }
    public function data_seek($n) { $this->pos = (int) $n; return true; }
    public function free() { return true; }
    public function close() { return true; }
}

class DswSentencia {
    public $error = '';
    public $errno = 0;
    public $affected_rows = 0;
    public $insert_id = 0;
    public $num_rows = 0;
    private $con;
    private $sql;
    private $vars = array();
    private $filas = array();
    public function __construct($con, $sql) {
        $this->con = $con;
        $this->sql = $sql;
    }
    public function bind_param($tipos, &...$vars) {
        $this->vars = array();
        foreach ($vars as $i => &$v) { $this->vars[$i] = &$v; }
        return true;
    }
    public function execute() {
        $this->error = '';
        $this->errno = 0;
        $p = array();
        foreach ($this->vars as $v) { $p[] = $v; }
        $r = $this->con->dsw_ejecutar($this->sql, $p);
        if ($r === false) {
            $this->error = $this->con->error;
            $this->errno = $this->con->errno;
            return false;
        }
        if (is_array($r)) {
            $this->filas = $r;
            $this->num_rows = count($r);
        } else {
            $this->affected_rows = $this->con->affected_rows;
            $this->insert_id = $this->con->insert_id;
        }
        return true;
    }
    public function get_result() { return new DswResultado($this->filas); }
    public function store_result() { return true; }
    public function close() { return true; }
}

class DswMysqli {
    public $connect_error = null;
    public $connect_errno = 0;
    public $error = '';
    public $errno = 0;
    public $insert_id = 0;
    public $affected_rows = 0;
    private $sin_bd = false;
    private $pdo = null;
    public function __construct($host = null, $user = null, $pass = null, $db = null, $port = null, $socket = null) {
        $this->sin_bd = in_array(dsw_proyecto_actual(), dsw_proyectos_sin_bd());
        if (!$this->sin_bd) {
            try {
                $this->pdo = dsw_pdo();
            } catch (Exception $e) {
                $this->connect_error = $e->getMessage();
                $this->connect_errno = 2002;
            }
        }
    }
    /* Ejecuta una sentencia (con o sin parámetros). Devuelve array de filas, true o false. */
    public function dsw_ejecutar($sql, $params) {
        $this->error = '';
        $this->errno = 0;
        $esConsulta = (bool) preg_match('/^\s*(SELECT|SHOW|DESCRIBE|PRAGMA|WITH)\b/i', $sql);
        if ($this->sin_bd) {
            $this->insert_id = 0;
            $this->affected_rows = 1;
            return $esConsulta ? array() : true;
        }
        $sql = dsw_traducir($sql);
        try {
            if ($esConsulta) {
                $st = $this->pdo->prepare($sql);
                $st->execute($params);
                return $st->fetchAll(PDO::FETCH_ASSOC);
            }
            $st = $this->pdo->prepare($sql);
            $st->execute($params);
            $this->affected_rows = (int) $st->rowCount();
            $this->insert_id = (int) $this->pdo->lastInsertId();
            return true;
        } catch (Exception $e) {
            $this->error = $e->getMessage();
            $this->errno = (stripos($this->error, 'UNIQUE') !== false) ? 1062 : 1064;
            return false;
        }
    }
    public function query($sql, $modo = 0) {
        $r = $this->dsw_ejecutar($sql, array());
        if (is_array($r)) { return new DswResultado($r); }
        return $r;
    }
    public function prepare($sql) { return new DswSentencia($this, $sql); }
    public function real_escape_string($s) { return str_replace("'", "''", (string) $s); }
    public function escape_string($s) { return $this->real_escape_string($s); }
    public function set_charset($c) { return true; }
    public function select_db($d) { return true; }
    public function close() { return true; }
}

function dsw_mysqli_connect($host = null, $user = null, $pass = null, $db = null, $port = null, $socket = null) {
    $c = new DswMysqli();
    if ($c->connect_error !== null) {
        $GLOBALS['dsw_error_conexion'] = $c->connect_error;
        return false;
    }
    return $c;
}
function dsw_mysqli_connect_error() {
    return isset($GLOBALS['dsw_error_conexion']) ? $GLOBALS['dsw_error_conexion'] : null;
}
function dsw_mysqli_query($c, $sql, $modo = 0) { return $c->query($sql); }
function dsw_mysqli_close($c = null) { return true; }
function dsw_mysqli_error($c = null) { return is_object($c) ? $c->error : ''; }
function dsw_mysqli_num_rows($r) { return is_object($r) ? $r->num_rows : 0; }
function dsw_mysqli_fetch_assoc($r) { return $r->fetch_assoc(); }
function dsw_mysqli_fetch_array($r, $modo = 3) { return $r->fetch_array($modo); }
function dsw_mysqli_free_result($r) { return true; }
function dsw_mysqli_select_db($c, $d) { return true; }
