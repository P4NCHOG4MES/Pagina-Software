<?php
require_once dirname(__DIR__, 3) . '/dsw_config.php';

class Database{
    private $hostname = DSW_DB_HOST;
    private $database = DSW_DB_NAME;
    private $username = DSW_DB_USER;
    private $password = DSW_DB_PASS;
    private $charset = "utf8";

    function conectar(){
        try{
        $conexion = "mysql:host=" .$this->hostname . "; 
                            dbname=" .$this->database . ";
                            charset" .$this->charset;

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        $pdo = dsw_pdo();

        return $pdo;
    } catch(PDOException $e){
        echo 'Error conexion:' .$e->getMessage();
        exit;
    }
    }
}

?>