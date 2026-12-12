<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Compra tus boletos - America Airlines</title>
<meta name="description" content="Reserva y compra tus boletos de avión en pocos pasos.">
<link rel="icon" href="icon/a.ico">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="aa.css">
<script src="aa.js" defer></script>
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script>
</head>
<body class="pagina-fondo">
<header class="hd"><div class="wrap">
  <a class="brand" href="index.html"><img src="icon/a.ico" alt="" onerror="this.style.display='none'">America Airlines</a>
  <button class="burger" aria-label="Abrir men&uacute;" aria-expanded="false"><span></span></button>
  <nav class="nav" id="nav">
    <a href="index.html">Inicio</a><a href="lugares.html">Lugares recomendados</a><a href="compra.php" class="on">Compra tus boletos</a><a href="info.html">Info</a>
    <a class="cta" id="navUser" href="login.php">Ingresar</a>
  </nav>
</div></header>
<main class="wrap" id="app">
<form id="form" novalidate>
<div class="compra">
  <div class="panel aparece v">
    <div class="paso">&#9312; Elige tu vuelo</div>
    <h2>Compra tus boletos</h2>
    <div class="seg" role="radiogroup" aria-label="Tipo de viaje">
      <label><input type="radio" name="tipo" value="vuelta" checked><span>Ida y vuelta</span></label>
      <label><input type="radio" name="tipo" value="ida"><span>Solo ida</span></label>
    </div>
    <div class="dos" style="margin-top:1.1rem">
      <div class="campo"><label for="origen">Origen</label><select id="origen" data-destinos data-def="San Salvador, El Salvador"></select></div>
      <div class="campo"><label for="destino">Destino</label><select id="destino" data-destinos data-ph="Elige un destino"></select></div>
      <div class="campo"><label for="ida">Fecha de ida</label><input id="ida" type="date"></div>
      <div class="campo" id="cRegreso"><label for="regreso">Fecha de regreso</label><input id="regreso" type="date"></div>
      <div class="campo"><label for="personas">Pasajeros</label><select id="personas"><option>1</option><option>2</option><option>3</option><option>4</option><option>5</option><option>6</option><option>7</option><option>8</option><option>9</option></select></div>
      <div class="campo"><label for="clase">Clase</label><select id="clase"><option>Turista</option><option>Turista Premium</option><option>Ejecutiva</option><option>Primera clase</option></select></div>
    </div>
    <h3>&#9313; Datos del pasajero principal</h3>
    <div class="dos">
      <div class="campo"><label for="nombre">Nombre completo</label><input id="nombre" type="text" autocomplete="name" placeholder="Como aparece en tu documento"></div>
      <div class="campo"><label for="correo">Correo electr&oacute;nico</label><input id="correo" type="email" autocomplete="email" placeholder="tucorreo@ejemplo.com"></div>
      <div class="campo"><label for="tel">Tel&eacute;fono</label><input id="tel" type="tel" autocomplete="tel" placeholder="7000-0000"></div>
    </div>
    <div class="err" id="err" role="alert"></div>
  </div>
  <aside class="panel resumen aparece v">
    <div class="paso">&#9314; Tu resumen</div>
    <div class="ruta"><div><span id="cO">SAL</span><small id="nO">San Salvador</small></div><div class="avion"></div><div style="text-align:right"><span id="cD">&mdash;</span><small id="nD" style="margin-left:auto">Elige un destino</small></div></div>
    <div class="fila"><span>Ida</span><b id="rIda">&mdash;</b></div>
    <div class="fila" id="fRegreso"><span>Regreso</span><b id="rReg">&mdash;</b></div>
    <div class="fila"><span>Pasajeros</span><b id="rPas">1</b></div>
    <div class="fila"><span>Clase</span><b id="rCla">Turista</b></div>
    <div class="fila"><span>Tarifa base (por persona)</span><b id="rBase">&mdash;</b></div>
    <div class="fila"><span>Impuestos y tasas (12%)</span><b id="rImp">&mdash;</b></div>
    <div class="total"><span>Total</span><span id="rTot">$0.00</span></div>
    <button class="btn sun" type="submit" style="width:100%;margin-top:1.2rem">Comprar boleto</button>
    <p class="nota">Precios de demostraci&oacute;n en d&oacute;lares. Sitio con fines educativos: no se realiza ning&uacute;n cobro y no se piden datos de tarjeta.</p>
  </aside>
</div>
</form>
<section id="pase" hidden></section>
</main>
<footer class="ft"><div class="wrap">
  <div class="cols">
    <div><a class="brand" href="index.html" style="padding:0;color:#fff"><img src="icon/a.ico" alt="" onerror="this.style.display='none'">America Airlines</a><p>Elige el destino para ti y tu familia. Nosotros velamos por la seguridad de todos en nuestros vuelos.</p></div>
    <div><h4>Explora</h4><a href="index.html">Inicio</a><a href="lugares.html">Lugares recomendados</a><a href="compra.php">Compra tus boletos</a><a href="info.html">Informaci&oacute;n</a></div>
    <div><h4>Tu cuenta</h4><a href="login.php">Ingresar</a><a href="login.php?registro=1">Crear cuenta</a></div>
  </div>
  <div class="copy">Con fines educativos &middot; Copyright &copy; 2023 WilliamBs &amp; Andreina &middot; Restaurado y actualizado en <span id="anio">2026</span></div>
</div></footer>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var $ = function (id) { return document.getElementById(id); };
  var D = {}; AA.destinos.forEach(function (d) { D[d[0]] = { cod: d[1], base: d[2] }; });
  function hoy() { var d = new Date(); return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2); }
  $('ida').min = hoy(); $('regreso').min = hoy();
  function fecha(v) { if (!v) return '\u2014'; var p = v.split('-'); return new Date(p[0], p[1] - 1, p[2]).toLocaleDateString('es-SV', { weekday: 'short', day: 'numeric', month: 'long', year: 'numeric' }); }
  function nombreCorto(n) { return n ? n.split(',')[0] : ''; }
  function dinero(n) { return '$' + n.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','); }
  function tipo() { return document.querySelector('input[name=tipo]:checked').value; }
  function tarifa() {
    var o = D[$('origen').value], d = D[$('destino').value]; if (!o || !d || $('origen').value === $('destino').value) return null;
    var p = o.base === 0 ? d.base : (d.base === 0 ? o.base : (o.base + d.base) * 0.6);
    if (tipo() === 'ida') p *= 0.55;
    return Math.round(p * AA.clases[$('clase').value]);
  }
  function calcular() {
    var o = D[$('origen').value], d = D[$('destino').value], t = tarifa(), n = parseInt($('personas').value, 10);
    $('cO').textContent = o ? o.cod : '\u2014'; $('nO').textContent = nombreCorto($('origen').value);
    $('cD').textContent = d ? d.cod : '\u2014'; $('nD').textContent = d ? nombreCorto($('destino').value) : 'Elige un destino';
    $('rIda').textContent = fecha($('ida').value); $('rReg').textContent = fecha($('regreso').value);
    $('cRegreso').style.display = $('fRegreso').style.display = tipo() === 'ida' ? 'none' : '';
    $('rPas').textContent = n; $('rCla').textContent = $('clase').value;
    if (t === null) { $('rBase').textContent = $('rImp').textContent = '\u2014'; $('rTot').textContent = '$0.00'; return null; }
    var sub = t * n, imp = Math.round(sub * 0.12 * 100) / 100, tot = sub + imp;
    $('rBase').textContent = dinero(t); $('rImp').textContent = dinero(imp); $('rTot').textContent = dinero(tot);
    return { tarifa: t, imp: imp, total: tot };
  }
  /* valores iniciales: parámetros de la URL y sesión */
  var q = new URLSearchParams(location.search);
  function poner(id, v) { if (v) { var e = $(id); e.value = v; if (e.value !== v) e.value = e.options && e.options[0] ? e.value : ''; } }
  poner('origen', q.get('origen')); poner('destino', q.get('destino')); poner('ida', q.get('ida')); poner('regreso', q.get('regreso')); poner('personas', q.get('personas')); poner('clase', q.get('clase'));
  var u = AA.usuario(); if (u && u.indexOf('@') > 0) $('correo').value = u;
  ['origen', 'destino', 'ida', 'regreso', 'personas', 'clase', 'nombre', 'correo', 'tel'].forEach(function (id) { $(id).addEventListener('input', calcular); $(id).addEventListener('change', calcular); });
  document.querySelectorAll('input[name=tipo]').forEach(function (r) { r.addEventListener('change', calcular); });
  calcular();
  $('ida').addEventListener('change', function () { $('regreso').min = $('ida').value || hoy(); });

  $('form').addEventListener('submit', function (e) {
    e.preventDefault();
    var err = $('err'), r = calcular(), n = parseInt($('personas').value, 10), msg = '';
    if (!$('destino').value) msg = 'Elige un destino.';
    else if ($('origen').value === $('destino').value) msg = 'El origen y el destino no pueden ser el mismo.';
    else if (!$('ida').value) msg = 'Elige la fecha de ida.';
    else if ($('ida').value < hoy()) msg = 'La fecha de ida no puede ser anterior a hoy.';
    else if (tipo() === 'vuelta' && !$('regreso').value) msg = 'Elige la fecha de regreso o selecciona \u201cSolo ida\u201d.';
    else if (tipo() === 'vuelta' && $('regreso').value < $('ida').value) msg = 'El regreso no puede ser antes de la ida.';
    else if (!$('nombre').value.trim()) msg = 'Escribe el nombre del pasajero.';
    else if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test($('correo').value.trim())) msg = 'Escribe un correo v\u00e1lido.';
    else if ($('tel').value.replace(/\D/g, '').length < 7) msg = 'Escribe un tel\u00e9fono v\u00e1lido (m\u00ednimo 7 n\u00fameros).';
    err.textContent = msg; err.classList.toggle('v', !!msg);
    if (msg || !r) { if (msg) err.scrollIntoView({ behavior: 'smooth', block: 'center' }); return; }
    var limpio = function (s) { return String(s).replace(/['"\\]/g, ' ').trim(); };
    var reserva = { codigo: 'AA-' + Date.now().toString(36).toUpperCase().slice(-6), tipo: tipo(), origen: $('origen').value, destino: $('destino').value,
      ida: $('ida').value, regreso: tipo() === 'vuelta' ? $('regreso').value : '', personas: n, clase: $('clase').value,
      nombre: $('nombre').value.trim(), correo: $('correo').value.trim(), tel: $('tel').value.trim(), total: r.total };
    try { localStorage.setItem('aa_reserva', JSON.stringify(reserva)); } catch (x) {}
    try {
      var fd = new FormData(); fd.append('send', '1'); fd.append('name', limpio(reserva.nombre)); fd.append('password', limpio(reserva.origen + ' > ' + reserva.destino));
      fd.append('email', limpio(reserva.correo)); fd.append('clase', limpio(reserva.clase)); fd.append('personas', String(n)); fd.append('precio', r.total.toFixed(2)); fd.append('phone', limpio(reserva.tel));
      fetch('compra/send.php', { method: 'POST', body: fd }).catch(function () {});
    } catch (x) {}
    pase(reserva);
  });
  function pase(b) {
    var o = D[b.origen], d = D[b.destino], s = $('pase');
    var esc = function (t) { return String(t).replace(/&/g, '&amp;').replace(/</g, '&lt;'); };
    s.innerHTML = '<div style="text-align:center;color:#fff;margin:2rem 0 1.4rem"><div class="ok-ic">&#10003;</div><h1 style="font-size:clamp(1.6rem,4vw,2.4rem)">&iexcl;Compra confirmada!</h1><p style="color:#d6e3ff">Gracias, ' + esc(b.nombre.split(' ')[0]) + '. Estos son los datos de tu boleto.</p></div>' +
      '<div class="pase"><div class="top"><div><small style="opacity:.8">C&Oacute;DIGO DE RESERVA</small><br><b>' + b.codigo + '</b></div><b>America Airlines</b></div>' +
      '<div class="cuerpo"><div class="ruta"><div>' + o.cod + '<small>' + esc(nombreCorto(b.origen)) + '</small></div><div class="avion" style="flex:1;height:2px;background:repeating-linear-gradient(90deg,#c5d2ec 0 8px,transparent 8px 14px)"></div><div style="text-align:right">' + d.cod + '<small>' + esc(nombreCorto(b.destino)) + '</small></div></div>' +
      '<div class="cols"><div><span>Pasajero</span><b>' + esc(b.nombre) + '</b></div><div><span>Ida</span><b>' + fecha(b.ida) + '</b></div>' + (b.regreso ? '<div><span>Regreso</span><b>' + fecha(b.regreso) + '</b></div>' : '') +
      '<div><span>Pasajeros</span><b>' + b.personas + '</b></div><div><span>Clase</span><b>' + esc(b.clase) + '</b></div><div><span>Total pagado</span><b>' + dinero(b.total) + '</b></div></div></div>' +
      '<div class="pie no-print"><span style="color:var(--mut);font-size:.9rem">Reserva registrada para ' + esc(b.correo) + '</span><span><button class="btn sm" type="button" onclick="window.print()">Imprimir boleto</button> <a class="btn sm sun" href="compra.php">Comprar otro</a></span></div></div>';
    $('form').hidden = true; s.hidden = false; window.scrollTo({ top: 0, behavior: 'smooth' });
  }
});
</script>
</body></html>
