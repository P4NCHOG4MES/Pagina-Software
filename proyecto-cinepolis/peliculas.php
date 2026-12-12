<?php require 'verificacion.php'; require 'ui.php'; semilla(); arriba('Cartelera');
$l=q('SELECT * FROM '.T)->fetchAll(PDO::FETCH_ASSOC); ?>
<h1>Cartelera</h1><input id="b" type="search" placeholder="Buscar película"><div class="filtros"><button data-f="">Todas</button><?php foreach(array_unique(array_column($l,'categoria_id')) as $c) echo '<button data-f="'.e($c).'">'.e($c).'</button>'; ?></div>
<div class="grid"><?= implode('',array_map('tarjeta',$l)) ?></div>
<script>let g='';const f=()=>document.querySelectorAll('.peli').forEach(p=>p.hidden=(g&&p.dataset.g!==g)||!p.textContent.toLowerCase().includes(b.value.toLowerCase()));b.oninput=f;document.querySelectorAll('[data-f]').forEach(x=>x.onclick=()=>{g=x.dataset.f;f()})</script>
<style>.peli[hidden]{display:none}</style>
<?php abajo();
