<!DOCTYPE php>
<php lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE-edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cinemark</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="shortcut icon" href="imagenes/loo (2).jpg">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 20px;
    }

    .container {
      display: flex;
      background-color: white;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      padding: 20px;
      max-width: 800px;
      margin: 40px auto;
    }

    .image {
      width: 200px; /* Ajusta el tamaño de la imagen */
      border-radius: 8px;
      margin-right: 20px; /* Espacio entre la imagen y el contenido */
    }

    .content {
      flex: 1; /* Toma el espacio restante */
    }

    .title {
      font-size: 20px;
      font-weight: bold;
      margin: 10px 0;
    }

    .info,
    .horarios {
      margin: 5px 0;
    }

    .dates {
      margin-top: 10px;
    }

    .dates div {
      margin: 4px 0;
      padding: 4px;
      background-color: #e4e0e0;
      border-radius: 5px;
    }
    .dates a:hover{
        color: #fcf9f9;
    }

    .dates div a {
      text-decoration: none;
      color: #0e0d0d;
    }

    .dates div:hover {
      background-color: #8d2727;
    }
    footer {
      text-align: center;
      margin-top: 20px;
    }

    .social-links {
      list-style: none;
      padding: 0;
    }

    .social-links li {
      display: inline;
      margin: 0 10px;
    }
  </style>
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>

<body>
  <nav>
    <a href="index.php" class="logo">
      <img src="imagenes/WhatsApp Image 2024-07-28 at 08.21.29.jpeg" alt="">
    </a>
    <input type="checkbox" class="menu-btn" id="menu-btn" />
    <label class="menu-icon" for="menu-btn">
      <samp class="nav-icon"></samp>
    </label>
    <ul class="menu">
      <li><a href="index.php">Inicio</a></li>
      <li><a href="peliculas.php">Películas</a></li>
      <li><a href="cartelera.php">Cartelera</a></li>
      <li><a href="boletos.php">Boletos</a></li>
    </ul>
    <div class="btns">
      <a href="sesion.php">Iniciar sesión</a>
    </div>
  </nav>

  <div class="container">
    <img src="images/godzilla-jpg.jfif" alt="Harold y su crayon mágico" class="image">
    <div class="content">
      <div class="title">Godzilla: King of the Monsters</div>
      <div class="info">Aproximadamente 132 minutos.</div>
      <div class="info">PG-13 (se recomienda supervisión parental para menores de 13 años debido a
        contenido intenso y escenas de acción).</div>
      <div class="horarios"></div>
      <div class="dates">
        <p><strong>HORARIOS:</strong></p>
        <center><div><a href="boletos.php" target="_blank">08:00AM</a></div>
        <div><a href="boletos.php" target="_blank">10:00AM</a></div>
        <div><a href="boletos.php" target="_blank">12:00PM</a></div>
        <div><a href="boletos.php" target="_blank">14:00PM</a></div>
        <div><a href="boletos.php" target="_blank">16:00PM</a></div>
        <div><a href="boletos.php" target="_blank">18:00PM</a></div>
      </div>
    </div>
  </div>
  <div class="container">
    <img src="images/conju.jfif" alt="" class="image">
    <div class="content">
      <div class="title">El Conjuro 3: El diablo me obligó a hacerlo</div>
      <div class="info">Aproximadamente 112 minutos.</div>
      <div class="info">R (para adultos; puede contener contenido no adecuado para menores)</div>
      <div class="horarios"></div>
      <div class="dates">
        <p><strong>HORARIOS:</strong></p>
        <center><div><a href="boletos.php" target="_blank">08:00AM</a></div>
        <div><a href="boletos.php" target="_blank">10:00AM</a></div>
        <div><a href="boletos.php" target="_blank">12:00PM</a></div>
        <div><a href="boletos.php" target="_blank">14:00PM</a></div>
        <div><a href="boletos.php" target="_blank">16:00PM</a></div>
        <div><a href="boletos.php" target="_blank">18:00PM</a></div>
      </div>
    </div>
  </div>
  <div class="container">
    <img src="images/niñera.jfif" alt="Harold y su crayon mágico" class="image">
    <div class="content">
      <div class="title">Niñera a prueba de balas</div>
      <div class="info">95 minutos</div>
      <div class="info">PG (apta para público general, aunque puede contener material que no sea
        adecuado para niños más pequeños)</div>
      <div class="horarios"></div>
      <div class="dates">
        <p><strong>HORARIOS:</strong></p>
        <center><div><a href="boletos.php" target="_blank">08:00AM</a></div>
        <div><a href="boletos.php" target="_blank">10:00AM</a></div>
        <div><a href="boletos.php" target="_blank">12:00PM</a></div>
        <div><a href="boletos.php" target="_blank">14:00PM</a></div>
        <div><a href="boletos.php" target="_blank">16:00PM</a></div>
        <div><a href="boletos.php" target="_blank">18:00PM</a></div>
      </div>
    </div>
  </div>
  <div class="container">
    <img src="images/rubias.jfif" alt="Harold y su crayon mágico" class="image">
    <div class="content">
      <div class="title">¿Dónde están las rubias?</div>
      <div class="info">85 minutos</div>
      <div class="info">PG-13 (se recomienda supervisión parental para menores de 13 años)</div>
      <div class="horarios"></div>
      <div class="dates">
        <p><strong>HORARIOS:</strong></p>
        <center><div><a href="boletos.php" target="_blank">08:00AM</a></div>
        <div><a href="boletos.php" target="_blank">10:00AM</a></div>
        <div><a href="boletos.php" target="_blank">12:00PM</a></div>
        <div><a href="boletos.php" target="_blank">14:00PM</a></div>
        <div><a href="boletos.php" target="_blank">16:00PM</a></div>
        <div><a href="boletos.php" target="_blank">18:00PM</a></div>
      </div>
    </div>
  </div>
  <footer>
    <div class="contact-content">
      <h2>Contacto</h2>
      <p><strong>Dirección:</strong> Centro Comercial Metrocentro, San Miguel</p>
      <p><strong>Teléfono:</strong> +503 2667-1364</p>
      <p><strong>Redes Sociales:</strong>
      <ul class="social-links">
        <li>
          <a href="https://www.facebook.com/cinemarksv/?locale=es_LA" target="_blank" rel="noopener noreferrer">
            <img src="imagenes/facebook (1).jpg" alt="Facebook">
          </a>
        </li>
        <li>
          <a href="https://x.com/cinemarksv" target="_blank" rel="noopener noreferrer">
            <img src="imagenes/twiter (1).jpg" alt="Twitter">
          </a>
        </li>
        <li>
          <a href="https://www.instagram.com/cinemark_ca/?hl=es" target="_blank" rel="noopener noreferrer">
            <img src="imagenes/instagram (1).jpg" alt="Instagram">
          </a>
        </li>
      </ul>
      </p>
    </div>
    <p>&copy; Con fines educativos 2024</p>
  </footer>
  <script src="files/JQuery3.3.1.js"></script>
</body>

</php>
