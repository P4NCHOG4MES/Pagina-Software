<?php require 'verificacion.php'; require 'ui.php';
$p=q('SELECT * FROM '.T.' WHERE id=?',[(int)($_GET['id']??0)])->fetch(PDO::FETCH_ASSOC);
if(!$p){header('Location: peliculas.php');exit;}
$ocu=array_map('intval',q('SELECT numero_asiento FROM cinepolis_reserva WHERE nombre_pelicula=?',[$p['nombre']])->fetchAll(PDO::FETCH_COLUMN));
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $s=array_unique(array_map('intval',$_POST['asientos']??[])); $n=trim($_POST['nombre']??'');
 if(!$s||$n===''||array_intersect($s,$ocu)||min($s)<1||max($s)>40) $msg='Elige al menos un asiento libre y escribe tu nombre.';
 else { foreach($s as $a){q('INSERT INTO cinepolis_reserva (nombre_pelicula,nombre_reserva,numero_asiento) VALUES (?,?,?)',[$p['nombre'],$n,$a]);$ocu[]=$a;} $msg='Reserva guardada: asientos '.implode(', ',$s).'.'; }
}
arriba('Reservar'); ?>
<form method="post" class="caja"><h1><?= e($p['nombre']) ?></h1><p role="status"><b><?= e($msg) ?></b></p><div class="pantalla">Pantalla</div><div class="sala">
<?php for($i=1;$i<=40;$i++) echo '<label><input type="checkbox" name="asientos[]" value="'.$i.'"'.(in_array($i,$ocu)?' disabled':'').'><span>'.$i.'</span></label>'; ?>
</div><div class="angosta"><input name="nombre" placeholder="Tu nombre" required><button class="btn">Reservar</button></div></form>
<?php abajo();
