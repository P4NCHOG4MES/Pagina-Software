<?php // Registra los libros y blogs cuyos archivos ya existen (una sola vez)
(function($db){
 $marca=__DIR__.'/libros/.semilla';
 $hechos=is_file($marca)?file($marca,FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES):[];
 $antes=$hechos;
 $id=$db->getAttribute(PDO::ATTR_DRIVER_NAME)==='sqlite'?'id INTEGER PRIMARY KEY AUTOINCREMENT':'id INT AUTO_INCREMENT PRIMARY KEY';
 $db->exec("CREATE TABLE IF NOT EXISTS aprende_uml_libros($id,titulo VARCHAR(255),descripcion TEXT,fecha VARCHAR(20),portada VARCHAR(255),pdf VARCHAR(255),categoria VARCHAR(100),autor VARCHAR(255))");
 $db->exec("CREATE TABLE IF NOT EXISTS aprende_uml_publicaciones($id,titulo VARCHAR(255),contenido TEXT,portada VARCHAR(255),categoria VARCHAR(100),video_url VARCHAR(255))");
 $db->exec("CREATE TABLE IF NOT EXISTS aprende_uml_categoria($id,categoria VARCHAR(100))");
 $contar=function($t)use($db){ $s=$db->prepare("SELECT COUNT(*) FROM $t");$s->execute();return (int)$s->fetchColumn();};
 if(!$contar('aprende_uml_categoria'))foreach(['UML','Diagramas'] as $c)$db->prepare("INSERT INTO aprende_uml_categoria(categoria) VALUES(?)")->execute([$c]);
 $vacia=['aprende_uml_libros'=>!$contar('aprende_uml_libros'),'aprende_uml_publicaciones'=>!$contar('aprende_uml_publicaciones')];
 $poner=function($t,$clave,$fila)use($db,$vacia,&$hechos){ if(in_array($clave,$hechos)&&!$vacia[$t])return;
  if(!in_array($clave,$hechos))$hechos[]=$clave;
  $s=$db->prepare("SELECT COUNT(*) FROM $t WHERE portada=?");$s->execute([$fila['portada']]); if($s->fetchColumn())return;
  $db->prepare("INSERT INTO $t(".implode(',',array_keys($fila)).') VALUES('.implode(',',array_fill(0,count($fila),'?')).')')->execute(array_values($fila));};
 foreach([['1698631260','UML y Patrones','Craig Larman'],['1698632759','Desarrollo Orientado a Objetos con UML','CECyT Juan de Dios Bátiz, IPN'],['1698708731','Manual de UML','Paul Kimmel'],['1698709499','Introducción a UML','Israel Rosales T.'],['1698710128','Aprende a modelar aplicaciones con UML','Julián Esteban Gracia Burgués'],['1698711280','Desarrollo de software con Dinámica de Sistemas','Varios autores'],['1698712099','Utilización de UML en Ingeniería del Software','Perdita Stevens y Rob Pooley'],['1698712469','UML: Arquitectura de aplicaciones en Java, C++ y Python','Carlos Jiménez de Parga'],['1698713191','Diseño ágil con TDD','Carlos Blé Jurado'],['1698725309','Aprendiendo UML en 24 horas','Joseph Schmuller'],['1698725381','Ingeniería de Software','Roger S. Pressman']] as [$n,$t,$a]){
  $img=glob(__DIR__."/libros/{$n}_*"); $pdf=glob(__DIR__."/pdf/{$n}_*");
  if($img&&$pdf)$poner('aprende_uml_libros',$n,['titulo'=>$t,'descripcion'=>"$t, de $a.",'fecha'=>date('Y-m-d',(int)$n),'portada'=>basename($img[0]),'pdf'=>basename($pdf[0]),'categoria'=>'UML','autor'=>$a]);}
 foreach([['1698764748','Diagrama de actividades','Muestra el flujo de pasos y decisiones de un proceso.'],['1698764769','Diagrama de casos de uso','Muestra qué puede hacer cada actor con el sistema.'],['1698764780','Diagrama de clases','Describe las clases, sus atributos, métodos y relaciones.'],['1698764791','Diagrama de colaboración','Muestra los mensajes que intercambian los objetos y su orden.'],['1698764808','Diagrama de componentes','Representa los módulos del sistema y sus interfaces.']] as [$n,$t,$c]){
  $img=glob(__DIR__."/imagenes/{$n}_*");
  if($img)$poner('aprende_uml_publicaciones',$n,['titulo'=>$t,'contenido'=>$c,'portada'=>basename($img[0]),'categoria'=>'Diagramas','video_url'=>'']);}
 if($hechos!==$antes)@file_put_contents($marca,implode("\n",$hechos)."\n");
})($conexion);
