<?php require 'verificacion.php'; require 'ui.php';
$p=q('SELECT * FROM '.T.' WHERE id=?',[(int)($_GET['id']??0)])->fetch(PDO::FETCH_ASSOC);
if(!$p){header('Location: peliculas.php');exit;} arriba($p['nombre']); ?>
<div class="caja ficha"><div><?= poster($p) ?></div><div><h1><?= e($p['nombre']) ?></h1><p><?= e($p['categoria_id']) ?></p><p><?= e($p['sinopsis']) ?></p><p><b><?= e($p['fecha']) ?>, <?= e(substr($p['hora'],0,5)) ?> | $<?= e($p['precio']) ?></b></p><a class="btn" href="reservas.php?id=<?= (int)$p['id'] ?>">Elegir asientos</a></div></div>
<?php abajo();
