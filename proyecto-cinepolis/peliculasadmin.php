<?php require 'verificacion_admin.php'; require 'ui.php';
$k=['nombre','sinopsis','categoria_id','fecha','hora','precio']; $msg='';
$id=(int)($_POST['id']??$_GET['id']??0);
$act=$id?q('SELECT * FROM '.T.' WHERE id=?',[$id])->fetch(PDO::FETCH_ASSOC):false;
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(isset($_POST['borrar'])){q('DELETE FROM '.T.' WHERE id=?',[$id]);header('Location: peliculasadmin.php');exit;}
 $v=array_map(fn($c)=>trim($_POST[$c]??''),$k); $img=$act['imagen']??'';
 $f=$_FILES['imagen']??null;
 if($f&&$f['name']!==''){ $i=$f['error']?false:@getimagesize($f['tmp_name']); $x=[IMAGETYPE_JPEG=>'jpg',IMAGETYPE_PNG=>'png',IMAGETYPE_WEBP=>'webp'][$i[2]??0]??null;
  if($x&&$f['size']<3e6){$img=uniqid('p').'.'.$x; if(!move_uploaded_file($f['tmp_name'],'img/'.$img))$msg='No se pudo guardar la imagen.';} else $msg='Usa una imagen JPG, PNG o WEBP de menos de 3 MB.';}
 if(!$msg){ $v[]=$img;
  if($act) q('UPDATE '.T.' SET nombre=?,sinopsis=?,categoria_id=?,fecha=?,hora=?,precio=?,imagen=? WHERE id=?',array_merge($v,[$id]));
  else q('INSERT INTO '.T.' (nombre,sinopsis,categoria_id,fecha,hora,precio,imagen) VALUES (?,?,?,?,?,?,?)',$v);
  header('Location: peliculasadmin.php');exit;}
}
arriba('Administrador'); ?>
<h1>Administrar películas</h1><p role="alert"><?= e($msg) ?></p>
<form method="post" enctype="multipart/form-data" class="caja" action="peliculasadmin.php"><input type="hidden" name="id" value="<?= $act?$id:0 ?>">
<?php foreach(array_combine($k,['text','text','text','date','time','number']) as $c=>$t) echo '<input type="'.$t.'" step="'.($t=='number'?'0.01':'1').'" name="'.$c.'" placeholder="'.($c=='categoria_id'?'categoría':$c).'" aria-label="'.$c.'" value="'.e($act[$c]??'').'" required>'; ?>
<input type="file" name="imagen" accept="image/*"><button class="btn"><?= $act?'Guardar cambios':'Agregar película' ?></button> <a href="peliculasadmin.php">Limpiar</a></form>
<div class="caja tabla"><table><?php foreach(q('SELECT * FROM '.T)->fetchAll(PDO::FETCH_ASSOC) as $p) echo '<tr><td>'.e($p['nombre']).'</td><td>$'.e($p['precio']).'</td><td><a href="?id='.(int)$p['id'].'">Editar</a></td><td><form method="post" onsubmit="return confirm(\'¿Borrar esta película?\')"><input type="hidden" name="id" value="'.(int)$p['id'].'"><button name="borrar">Borrar</button></form></td></tr>'; ?></table></div>
<?php abajo();
