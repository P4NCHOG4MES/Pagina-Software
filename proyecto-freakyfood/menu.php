<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="stylemenu.css">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>
    <header class="main-header">
        <nav class="nav">
          <img src="imgs/logo.png" width="60" height="60">
          <a href="index.php">Inicio</a>
          <a href="contacto.php">Sobre Nosotros</a>
          <a href="reservaciones.php">Reservaciones
          </a>
          <input type="text" placeholder="Buscar" id="search">
        </nav>
      </header>
    <h1>Menú principal</h1>
    <section class="product-section">
      <div class="product">
          <img src="imgs/1.png" width="100" height="80px" alt="Producto 1">
          <h2>Hamburguesa Americana</h2>
          <p></p>
          <p class="price">$13.00</p>
          <a href="reservaciones.php" class="details-button">Ordenar</a>
      </div>
  
      <div class="product">
          <img src="imgs/2.png" width="100" height="100" alt="Producto 2">
          <h2>Pizza Italiana</h2>
          <p></p>
          <p class="price">$13.00</p>
          <a href="reservaciones.php" class="details-button">Ordenar</a>
      </div>
  
      <div class="product">
          <img src="imgs/3.png" width="100" height="100" alt="Producto 3">
          <h2>Sushi Tradicional</h2>
          <p></p>
          <p class="price">$22.00</p>
          <a href="reservaciones.php" class="details-button">Ordenar</a>
      </div>
  
      <div class="product">
          <img src="imgs/4.png" width="100" height="100" alt="Producto 4">
          <h2>Burrito Mexicano</h2>
          <p></p>
          <p class="price">$6.00</p>
          <a href="reservaciones.php" class="details-button">Ordenar</a>
      </div>

      <div class="product">
        <img src="imgs/5.png" width="100" height="100" alt="Producto 4">
        <h2>Carne asada</h2>
        <p></p>
        <p class="price">$6.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>

    <div class="product">
        <img src="imgs/6.png" width="100" height="100" alt="Producto 4">
        <h2>Pollo frito</h2>
        <p></p>
        <p class="price">$6.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>

    <div class="product">
        <img src="imgs/7.png" width="100" height="100" alt="Producto 4">
        <h2>Ramen de pollo</h2>
        <p></p>
        <p class="price">$6.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>

    <div class="product">
        <img src="imgs/8.png" width="100" height="100" alt="Producto 4">
        <h2>Pasta Italiana</h2>
        <p></p>
        <p class="price">$6.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>

    <div class="product">
        <img src="imgs/9.png" width="100" height="100" alt="Producto 4">
        <h2>Pad Thai</h2>
        <p></p>
        <p class="price">$6.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>

    <div class="product">
        <img src="imgs/10.png" width="100" height="100" alt="Producto 4">
        <h2>Langosta</h2>
        <p></p>
        <p class="price">$6.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>

    <div class="product">
        <img src="imgs/11.png" width="100" height="100" alt="Producto 4">
        <h2>Pescado</h2>
        <p></p>
        <p class="price">$6.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>
    <div class="product">
        <img src="imgs/12.png" width="100" height="100" alt="Producto 4">
        <h2>Lasaña</h2>
        <p></p>
        <p class="price">$6.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>
  </section>
  <h1>Comida típica</h1>
  <section class="product-section">
    <div class="product">
        <img src="imgs/13.png" width="100" height="100px" alt="Producto 1">
        <h2>Pupusas</h2>
        <p></p>
        <p class="price">3 x $1.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>

    <div class="product">
        <img src="imgs/14.png" width="100" height="100" alt="Producto 2">
        <h2>Atol de Elote</h2>
        <p></p>
        <p class="price">$0.75</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>

    <div class="product">
        <img src="imgs/15.png" width="100" height="100" alt="Producto 3">
        <h2>Tamal de Elote</h2>
        <p></p>
        <p class="price">$1.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>

    <div class="product">
        <img src="imgs/16.png" width="100" height="100" alt="Producto 4">
        <h2>Tamal de Gallina</h2>
        <p></p>
        <p class="price">$1.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>

    <div class="product">
      <img src="imgs/17.png" width="100" height="100" alt="Producto 4">
      <h2>Nuegados</h2>
      <p></p>
      <p class="price">$1.50</p>
      <a href="reservaciones.php" class="details-button">Ordenar</a>
  </div>

  <div class="product">
      <img src="imgs/18.png" width="100" height="100" alt="Producto 4">
      <h2>Sopa de Res</h2>
      <p></p>
      <p class="price">$3.00</p>
      <a href="reservaciones.php" class="details-button">Ordenar</a>
  </div>

  <div class="product">
      <img src="imgs/19.png" width="100" height="100" alt="Producto 4">
      <h2>Yuca Frita</h2>
      <p></p>
      <p class="price">$1.50</p>
      <a href="reservaciones.php" class="details-button">Ordenar</a>
  </div>

  <div class="product">
      <img src="imgs/20.png" width="100" height="100" alt="Producto 4">
      <h2>Yuca Cocida</h2>
      <p></p>
      <p class="price">$1.50</p>
      <a href="reservaciones.php" class="details-button">Ordenar</a>
  </div>

  <div class="product">
      <img src="imgs/21.png" width="100" height="100" alt="Producto 4">
      <h2>Mariscada</h2>
      <p></p>
      <p class="price">$9.00</p>
      <a href="reservaciones.php" class="details-button">Ordenar</a>
  </div>

  <div class="product">
      <img src="imgs/22.png" width="100" height="100" alt="Producto 4">
      <h2>Coctel de Camaron</h2>
      <p></p>
      <p class="price">$6.00</p>
      <a href="reservaciones.php" class="details-button">Ordenar</a>
  </div>

  <div class="product">
      <img src="imgs/23.png" width="100" height="100" alt="Producto 4">
      <h2>Coctel de Concha</h2>
      <p></p>
      <p class="price">$6.00</p>
      <a href="reservaciones.php" class="details-button">Ordenar</a>
  </div>
  <div class="product">
      <img src="imgs/24.png" width="100" height="100" alt="Producto 4">
      <h2>Casamiento</h2>
      <p></p>
      <p class="price">$2.00</p>
      <a href="reservaciones.php" class="details-button">Ordenar</a>
  </div>
</section>

<h1>Bebidas</h1>
  <section class="product-section">
    <div class="product">
        <img src="imgs/25.png" width="100" height="100px" alt="Producto 1">
        <h2>Coca Cola</h2>
        <p></p>
        <p class="price">$1.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>

    <div class="product">
        <img src="imgs/26.png" width="100" height="100" alt="Producto 2">
        <h2>Jugo del valle</h2>
        <p></p>
        <p class="price">$1.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>

    <div class="product">
        <img src="imgs/27.png" width="100" height="100" alt="Producto 3">
        <h2>Horchata</h2>
        <p></p>
        <p class="price">$1.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>

    <div class="product">
        <img src="imgs/28.png" width="100" height="100" alt="Producto 4">
        <h2>Pilsener</h2>
        <p></p>
        <p class="price">$1.00</p>
        <a href="reservaciones.php" class="details-button">Ordenar</a>
    </div>
</section>

  <footer>Página con fines educativos</footer>
</body>
</html>
