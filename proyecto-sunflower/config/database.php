<?php
require_once dirname(__DIR__, 2) . '/dsw_config.php';

class Database {
   
    private $hostname = DSW_DB_HOST;
    private $database = DSW_DB_NAME;
    private $username = DSW_DB_USER;
    private $password = DSW_DB_PASS;
    private $charset = "utf8";



    function conectar()
    {
        try{  
            $conexion = "mysql:host=" . $this->hostname . "; dbname=" . $this->database . ";
            charser=" . $this->charset ;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false
            ];

            $pdo = dsw_pdo();
            
            return $pdo;
        } catch (PDOException $e) {
            echo 'Erro conexion' . $e->getMessage();
            exit;
        }
    }
}

?>

<?php

$SERVER="localhost";
$user="Hola";
$pass="DiegoAmaya1";
$database="tienda_online";

$conn = dsw_mysqli_connect($SERVER,$user,$pass,$database);

if(!$conn){
    die("Conexion fallida");
    
}





?>
