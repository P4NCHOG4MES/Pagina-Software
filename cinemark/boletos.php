<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprar boletos - Cinemark</title>
    <link rel="stylesheet" href="css/style.css">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script>
<body>
<nav>
        <a href="index.php" class="logo">
           <img src="imagenes/WhatsApp Image 2024-07-28 at 08.21.29.jpeg" alt="">
        </a>
        <input type="checkbox" class="menu-btn" id="menu-btn"/>
        <label class="menu-icon" for="menu-btn">
            <samp class="nav-icon"></samp>
        </label>
        <ul class="menu">
            <li><a href="index.php">Inicio</a></li>
            <li><a href="peliculas.php">Películas</a></li>
            <li><a href="cartelera.php">Cartelera</a></li>
            <li><a href="boletos.php">Boletos</a></li>
            <li><a href="reservas.php">Reservas</a></li>
        </ul>
        <div class="btns">
            <a href="sesion.php">Iniciar sesión</a>
        </div>
    </nav>





    </head>
<body>
<nav>
        <a href="index.php" class="logo">
           <img src="imagenes/WhatsApp Image 2024-07-28 at 08.21.29.jpeg" alt="">
        </a>
        <input type="checkbox" class="menu-btn" id="menu-btn"/>
        <label class="menu-icon" for="menu-btn">
            <samp class="nav-icon"></samp>
        </label>
        <ul class="menu">
            <li><a href="index.php">Inicio</a></li>
            <li><a href="peliculas.php">Películas</a></li>
            <li><a href="cartelera.php">Cartelera</a></li>
            <li><a href="boletos.php">Boletos</a></li>
            <li><a href="reservas.php">Reservas</a></li>
        </ul>
        <div class="btns">
            <a href="sesion.php">Iniciar sesión</a>
        </div>
    </nav>





        <style>
        .bol { max-width: 760px; margin: 110px auto 40px; padding: 0 16px; }
        .bol-card { background: #fff; border-radius: 12px; box-shadow: 0 6px 24px rgba(0,0,0,.12); padding: 24px; }
        .bol h2 { text-align: center; color: #800000; margin: 0 0 6px; }
        .bol .sub { text-align: center; color: #555; margin: 0 0 18px; }
        .bol .fila { display: flex; flex-wrap: wrap; gap: 14px; }
        .bol .campo { flex: 1 1 220px; margin: 0 0 14px; }
        .bol label { display: block; margin-bottom: 5px; color: #800000; font-weight: bold; font-size: 14px; }
        .bol input, .bol select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 15px; box-sizing: border-box; background: #fff; }
        .bol .pantalla { text-align: center; background: #800000; color: #fff; border-radius: 6px 6px 40px 40px; padding: 6px; margin: 6px 0 14px; font-size: 13px; letter-spacing: 3px; }
        .bol .sala { display: grid; grid-template-columns: repeat(8, minmax(0, 1fr)); gap: 8px; max-width: 460px; margin: 0 auto 8px; }
        .bol .asiento { border: 1px solid #800000; background: #fff; color: #800000; border-radius: 6px; padding: 8px 0; font-size: 13px; cursor: pointer; }
        .bol .asiento.sel { background: #800000; color: #fff; }
        .bol .resumen { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; margin: 14px 0; font-weight: bold; }
        .bol .total { color: #800000; font-size: 20px; }
        .bol button { width: 100%; padding: 13px; background: #800000; color: #fff; border: 0; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .bol button:hover { background: #5e0000; }
        .bol .error { color: #b00020; text-align: center; min-height: 20px; margin: 8px 0 0; font-size: 14px; }
        .bol .nota { color: #666; font-size: 12px; text-align: center; margin-top: 10px; }
    </style>
</head>

<div class="bol"><div class="bol-card">
  <h2>Comprar boletos</h2>
  <p class="sub">Elige tu película, horario y asientos.</p>
  <form id="formBoletos" novalidate>
    <div class="fila">
      <div class="campo"><label for="nombre">Nombre</label><input id="nombre" type="text" placeholder="Tu nombre completo" autocomplete="name"></div>
      <div class="campo"><label for="correo">Correo</label><input id="correo" type="email" placeholder="tucorreo@ejemplo.com" autocomplete="email"></div>
    </div>
    <div class="fila">
      <div class="campo"><label for="pelicula">Película</label><select id="pelicula"><option value="">Selecciona una película</option><option value="Aquaman">Aquaman</option><option value="Bad Boys for Life">Bad Boys for Life</option><option value="Beverly Hills Chihuahua">Beverly Hills Chihuahua</option><option value="El Conjuro 3: El diablo me obligó a hacerlo">El Conjuro 3: El diablo me obligó a hacerlo</option><option value="Los Croods">Los Croods</option><option value="Rápidos y Furiosos 8">Rápidos y Furiosos 8</option><option value="Godzilla: King of the Monsters">Godzilla: King of the Monsters</option><option value="Interestelar">Interestelar</option><option value="Life">Life</option><option value="Mi Villano Favorito 4">Mi Villano Favorito 4</option><option value="Passengers">Passengers</option><option value="¿Dónde están las rubias?">¿Dónde están las rubias?</option><option value="Stuart Little 2">Stuart Little 2</option><option value="Toy Story 3">Toy Story 3</option></select></div>
      <div class="campo"><label for="horario">Horario</label><select id="horario"><option value="">Selecciona un horario</option><option>08:00AM</option><option>10:00AM</option><option>12:00MM</option><option>14:00PM</option><option>16:00PM</option><option>18:00PM</option></select></div>
    </div>
    <div class="campo"><label>Asientos</label>
      <div class="pantalla">PANTALLA</div>
      <div class="sala" id="sala"></div>
      <p class="nota" id="notaAsientos">Toca los asientos que quieres (máximo 10).</p>
    </div>
    <div class="campo"><label for="metodo">Método de pago</label>
      <select id="metodo"><option value="">Selecciona cómo vas a pagar</option><option>Efectivo (pago en taquilla)</option><option>Tarjeta (pago en taquilla)</option></select></div>
    <div class="resumen"><span>Boletos: <span id="cant">0</span></span><span class="total">Total: $<span id="total">0.00</span></span></div>
    <button type="submit">Confirmar compra</button>
    <p class="error" id="error"></p>
    <p class="nota">El pago se realiza en taquilla; aquí no se piden datos de tarjeta.</p>
  </form>
</div></div>
<script>
(function () {
  var PRECIO = 5.00;                       /* precio por boleto: cámbialo aquí */
  var FILAS = ['A', 'B', 'C', 'D', 'E'], COLS = 8, MAX = 10;
  var sala = document.getElementById('sala'), elegidos = [];
  FILAS.forEach(function (f) {
    for (var c = 1; c <= COLS; c++) {
      var b = document.createElement('button');
      b.type = 'button'; b.className = 'asiento'; b.textContent = f + c;
      b.addEventListener('click', function () {
        var id = this.textContent, i = elegidos.indexOf(id);
        if (i >= 0) { elegidos.splice(i, 1); this.classList.remove('sel'); }
        else if (elegidos.length < MAX) { elegidos.push(id); this.classList.add('sel'); }
        actualizar();
      });
      sala.appendChild(b);
    }
  });
  function actualizar() {
    document.getElementById('cant').textContent = elegidos.length;
    document.getElementById('total').textContent = (elegidos.length * PRECIO).toFixed(2);
  }
  var q = new URLSearchParams(location.search);
  function elegir(id, valor) {
    var s = document.getElementById(id);
    if (!valor) return;
    for (var i = 0; i < s.options.length; i++) { if (s.options[i].value === valor || s.options[i].text === valor) { s.selectedIndex = i; break; } }
  }
  elegir('pelicula', q.get('pelicula')); elegir('horario', q.get('horario'));
  document.getElementById('formBoletos').addEventListener('submit', function (e) {
    e.preventDefault();
    var v = function (id) { return document.getElementById(id).value.trim(); }, err = document.getElementById('error');
    if (!v('nombre') || !v('correo') || !v('pelicula') || !v('horario') || !v('metodo')) { err.textContent = 'Completa todos los campos.'; return; }
    if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v('correo'))) { err.textContent = 'Escribe un correo válido.'; return; }
    if (!elegidos.length) { err.textContent = 'Elige al menos un asiento.'; return; }
    try {
      localStorage.setItem('nombre', v('nombre')); localStorage.setItem('correo', v('correo'));
      localStorage.setItem('pelicula', v('pelicula')); localStorage.setItem('horario', v('horario'));
      localStorage.setItem('selectedSeats', elegidos.join(', ')); localStorage.setItem('metodoPago', v('metodo'));
      localStorage.setItem('totalAmount', (elegidos.length * PRECIO).toFixed(2));
    } catch (x) { err.textContent = 'Tu navegador no permite guardar la compra.'; return; }
    location.href = 'factura.php';
  });
})();
</script>
</body>
</html>
