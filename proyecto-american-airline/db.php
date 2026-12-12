<?php
// Base de datos SQLite propia del proyecto: se crea sola en data/
session_start();
function db(){
  static $p; if($p) return $p;
  $p=new PDO('sqlite:'.__DIR__.'/data/aerolinea.sqlite');
  $p->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
  $p->exec('CREATE TABLE IF NOT EXISTS usuarios(id INTEGER PRIMARY KEY,usuario TEXT UNIQUE,correo TEXT UNIQUE,clave TEXT);
  CREATE TABLE IF NOT EXISTS reservas(id INTEGER PRIMARY KEY,usuario_id INTEGER,codigo TEXT,nombre TEXT,correo TEXT,telefono TEXT,destino TEXT,ida TEXT,regreso TEXT,personas INTEGER,clase TEXT,total REAL,creado TEXT DEFAULT CURRENT_TIMESTAMP)');
  return $p;
}
function q($sql,$v=[]){$s=db()->prepare($sql);$s->execute($v);return $s;}
function e($t){return htmlspecialchars((string)$t,ENT_QUOTES,'UTF-8');}
function post($k){return is_string($_POST[$k]??null)?trim($_POST[$k]):'';}
function token(){return $_SESSION['t']??=bin2hex(random_bytes(16));}
function valido(){return hash_equals(token(),post('t'));}
