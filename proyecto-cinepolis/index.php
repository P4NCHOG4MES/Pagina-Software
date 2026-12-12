<?php require 'verificacion.php'; require 'ui.php'; semilla(); arriba('Inicio');
$l=q('SELECT * FROM '.T.' ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
echo '<section class="hero">'; foreach(array_slice($l,0,4) as $p) echo '<div class="slide"><div><h2>'.e($p['nombre']).'</h2><a class="btn" href="detalle_pelicula.php?id='.(int)$p['id'].'">Comprar boletos</a></div>'.poster($p).'</div>';
echo '</section><h2>En cartelera</h2><div class="grid">'.implode('',array_map('tarjeta',array_slice($l,0,10))).'</div><p style="text-align:center"><a class="btn" href="peliculas.php">Ver toda la cartelera</a></p>'; abajo();
