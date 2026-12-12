<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__.'/bd.php';
const T='cinepolis_películas';
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function q($sql,$p=[]){global $conexion;$s=$conexion->prepare($sql);$s->execute($p);return $s;}
function semilla(){
 $f=__DIR__.'/img/.semilla'; if(file_exists($f))return;
 $l=[['Dune: Parte Dos','Ciencia ficción','Paul Atreides se une a los Fremen para vengar a su familia.'],['Intensa-Mente 2','Animación','Riley entra a la adolescencia y llegan nuevas emociones.'],['Deadpool & Wolverine','Acción','Dos antihéroes forman la alianza menos esperada.'],['Gladiador II','Drama','Lucio entra a la arena para recuperar el honor de Roma.'],['Wicked','Musical','La historia no contada de las brujas de Oz.'],['Moana 2','Animación','Moana zarpa hacia mares lejanos de Oceanía.'],['Alien: Romulus','Terror','Jóvenes colonos hallan algo letal en una estación abandonada.'],['Kung Fu Panda 4','Animación','Po busca un sucesor mientras enfrenta a una nueva villana.'],['Interestelar','Ciencia ficción','Un viaje a través de un agujero de gusano para salvar a la humanidad.']];
 foreach($l as $i=>$m){ if(q('SELECT COUNT(*) FROM '.T.' WHERE nombre=?',[$m[0]])->fetchColumn())continue;
  q('INSERT INTO '.T.' (nombre,sinopsis,categoria_id,imagen,fecha,hora,precio) VALUES (?,?,?,?,?,?,?)',[$m[0],$m[2],$m[1],'',date('Y-m-d',strtotime('+'.($i+1).' day')),sprintf('%02d:00:00',13+$i),5]);}
 @file_put_contents($f,'ok');
}
function poster($p){ $s=trim(preg_replace('/[^a-z0-9]+/','-',strtolower($p['nombre'])),'-').'.jpg';
 if(!$p['imagen'] && is_file(__DIR__.'/img/'.$s)) $p['imagen']=$s;
 return $p['imagen'] && is_file(__DIR__.'/img/'.$p['imagen'])
 ? '<img loading="lazy" src="img/'.e(rawurlencode($p['imagen'])).'" alt="'.e($p['nombre']).'">'
 : '<div class="sinposter" style="--h:'.(crc32($p['nombre'])%360).'">'.e($p['nombre']).'</div>';}
function tarjeta($p){return '<a class="peli" data-g="'.e($p['categoria_id']).'" href="detalle_pelicula.php?id='.(int)$p['id'].'">'.poster($p).'<b>'.e($p['nombre']).'</b><small>'.e($p['categoria_id']).' | $'.e($p['precio']).'</small></a>';}
function arriba($t){ echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($t).' | Cinépolis</title><link rel="icon" href="'.(is_file(__DIR__.'/imgutil/cinepolis_share.ico')?'imgutil/cinepolis_share.ico':'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Ctext y=%22.9em%22 font-size=%2290%22%3E🎬%3C/text%3E%3C/svg%3E').'"><link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/cine.css"></head><body><header><a class="logo" href="index.php">Cinépolis<i>★</i></a><nav><a href="index.php">Inicio</a><a href="peliculas.php">Cartelera</a><a href="nosotros.php">Nosotros</a><a class="oro" href="inicioadmin.php">Modo administrador</a><a href="cerrar.php">Salir</a></nav></header><main>';}
function abajo(){ echo '</main><footer>&copy; '.date('Y').' Cinépolis. Con Fines Educativos.</footer></body></html>';}
