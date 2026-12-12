<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechZone</title>
    <link rel="stylesheet" href="estilotienda.css">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>
    <header>
        <nav class="nav">
        <img src="imgs/logo.jpeg" width="60" height="60">
    <a href="index.php">Inicio</a>
    <a href="contacto.php">Contacto</a>
    <a href="tienda.php">Productos</a>
    <a href="contacto.php">Sobre nosotros</a>
    <a href="carritopag.php">
      <img src="imgs/carritoshop.png" width="40" height="40" alt="Carrito de compras">
            </a>
            <input type="text" placeholder="Buscar" id="search">
          </nav>
    </header>
    <h1>CATALOGO DE PRODUCTOS</h1>
    

    <section class="products">
        <article class="product">
            <a href="mouse gamer.php">
                <img src="imgs/product1.jpg" alt="Producto 1">
            </a>
            <h2>Mouse Gamer Steren</h2>
            <span class="price">$38</span>
           <a href="mousegamer.php"><button>Ver mas</button></a>
       
        </article>

        <article class="product">
            <img src="imgs/product2.jpg" alt="Producto 2">
            <h2>Teclado Gamer </h2>
            <span class="price">$45 </span>
            <a href="teclado.php"><button>Ver mas</button></a>
        </article>

        <article class="product">
            <img src="imgs/product3.jpg" alt="Producto 3">
            <h2>CPU Gamer</h2>
            <span class="price">$180 </span>
            <a href="cpu.php"><button>Ver mas</button></a>
        </article>

        <article class="product">
            <img src="imgs/product4.jpg" alt="Producto 4">
            <h2>Wirelles</h2>
            <span class="price">$35
            </span>
            <a href="wirelles.php"><button>Ver mas</button></a>
        </article>

    <article class="product">
        <img src="imgs/product5.jpg" alt="Producto 5">
        <h2>Silla Gamer</h2>
        <span class="price">$120
        </span>
        <a href="silla gamer.php"><button>Ver mas</button></a>
    </article>

    <article class="product">
        <img src="imgs/product6.jpg" alt="Producto 6">
        <h2>Escritorio Gamer</h2>
        <span class="price">$200</span>
        <a href="escritorio gamer.php"><button>Ver mas</button></a>
    </article>
  
    <article class="product">
        <img src="imgs/product7.png" alt="Producto 7">
        <h2>LAPTOP 15-DY500LA iCore i7</h2>
        <span class="price">$800</span>
        <a href="laptop gamer.php"><button>Ver mas</button></a>
    </article>
    <article class="product">
        <a href="file:///C:/Users/MINEDUCYT/Desktop/techzone/carrito/teclado.html">
            <img src="imgs/product8.png" alt="Producto 8">
        </a>
        <h2>Teclado Mecanico Redragon Dracon</h2>
        <span class="price">$38</span>
       <a href="file:///C:/Users/MINEDUCYT/Desktop/techzone/carrito/teclado.html">
       <a href="teclado.php"><button>Ver mas</button></a>
   
    </article>
  
    <article class="product">
        <img src="imgs/product9.png" alt="Producto 9">
        <h2>MOUSE GAMER MEETION G3325 HADES</h2>
        <span class="price">$65</span>
        <a href="mousegamer.php"><button>Ver mas</button></a>
    </article>
  
      
    <article class="product">
        <a href=""><img src="imgs/product10.png" alt="Producto 10">
            </a>
        <h2>ROG PHONE 6D ULTIMATE </h2>
        <span class="price">$700</span>
        <a href="rogphone.php"><button>Ver mas</button> </a>

    </article>

    <article class="product">
        <img src="imgs/product11.png" alt="Producto 11">
        <h2>CSG500 Gabinete Gamer 2023 </h2>
        <span class="price">$230</span>
        <a href="gabinete gamer.php"><button>Ver mas</button> </a>
    </article>

    <article class="product">
        <img src="imgs/product12.png" alt="Producto 12">
        <h2>Auriculares gamer Onikuma K2 Pro</h2>
        <span class="price">$90</span>
        <a href="audifonos gamer.php"><button>Ver mas</button></a>
    </article>

    <article class="product">
        <img src="imgs/product13.png" alt="Producto 13">
        <h2>Mouse Pad Gamer Glide RGB Trust</h2>
        <span class="price">$25</span>
        <a href="mouse pad.php"><button>Ver mas</button></a>
    </article>

    <article class="product">
        <img src="imgs/product14.png" alt="Producto 2">
        <h2>E-VGA GEFORCE RTX-3090 FTW3</h2>
        <span class="price">$250</span>
        <a href="tarjetagrafica.php"><button>Ver mas</button></a>
    </article>
    <script src="script.js"></script>
</section>
</body>
</html>