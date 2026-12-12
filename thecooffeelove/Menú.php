<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú</title>
    <link rel="stylesheet" href="barrademenu.css">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>
    
    <title>Menú de Cafetería</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: bisque;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: auto;
            overflow: hidden;
        }
        .container img {
            max-width: 100%;
            height: auto;
        }
        header {
            background: #735938;
            color: #ffffff;
            padding: 10px 0;
            text-align: center;
        }
        h1 {
            margin: 0;
        }
        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .menu-item {
            background: #ffffff;
            border: 1px solid #dddddd;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        .menu-item:hover {
            transform: scale(1.05);
        }
        .menu-item h2 {
            color: #000000;
        }
        .menu-item p {
            color: #666666;
        }
        .menu-item .price {
            font-size: 1.2em;
            color: #e8491d;
        }
        footer {
            text-align: center;
            padding: 20px;
            background: #735938;
            color: #ffffff;
            position: relative;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <header>

		<ul class="menu">
    
            <li><a href="thecoffeelove.php">Inicio</a></li>
            <li><a href="Sobrenosotros.php">Sobre Nosotros</a></li>
            <li><a href="Menú.php">Menú</a></li>	
            <li><a href="Delivery.php" >Ordena aquí</a></li>
            <li><a href="Registrate.php">Registrate</a></li>
        </ul>






                <Hr>
        <h1>Menú de Bebidas, Postres, Dulces y Salados</h1>
    </header>
    <hr>
    <h2>Cafes y Más Bebidas.</h2>
    <hr>
    <div class="container">
        <div class="menu">
            <div class="menu-item">
                <img src="Caffè Latte.jpeg.webp" width="330" height="202">
                  <h2>Café Latte</h2>
                  <p>Dos shot de espresso finalizado con leche vaporizada.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Caffè Mocha.jpeg.webp" alt="">
                  <h2>Café Mocha</h2>
                  <p>Intenso espresso, chocolate y leche cremosa, recubierto con nata montada.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="cappuccino freddo.png.webp" alt="">
                  <h2>Cappuccino</h2>
                  <p>Intenso espresso con hielo ligeramente dulce y coronado con una suave y cremosa leche
                     fría elaborado con leche desnatada *no disponible en tamaño short.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Caramel Frappuccino® .jpeg.webp" alt="">
                  <h2>Caramel Frappuccino</h2>
                  <p>Intenso espresso con hielo ligeramente dulce y coronado con una suave y cremosa leche
                     fría elaborado con leche desnatada *no disponible en tamaño short.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Chai Cream Frappuccino® .jpeg.webp" alt="">
                  <h2>Chai Cream Frappuccino</h2>
                  <p>Dulce Mezcla de Té Negro con Especies Aromáticas y Leche Cremosa.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Chocolate Cream Frappuccino® .jpeg.webp" alt="">
                  <h2>Chocolate Cream Frappuccino</h2>
                  <p>Intenso Chocolate Starbucks, Leche, Hielo y Recubierto con Nata Montada con una Espiral
                     de Chocolate.</p>
                  <p class="price">$2.75</p>
              </div>
              <div class="menu-item">
                  <img src="chocolate.png.webp" alt="">
                  <h2>Chocolate</h2>
                  <p>Puedes añadirle avellana o caramelo.

                    Intenso chocolate y leche cremosa. También disponible en versión ICED.</p>
                  <p class="price">$3.00</p>
              </div>
              <div class="menu-item">
                  <img src="Classic Chai Tea Latte.jpeg.webp" alt="">
                  <h2>Té Chai Latte Clásico</h2>
                  <p>Bebida Baja en Calorías con Extracto de Café Verde y Refrescante Sabor a Lima.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Cold Brew Coffee .jpg.webp" alt="">
                  <h2>Café Frío</h2>
                  <p>Intensa mezcla de granos de café macerada durante 20h *Existencias limitadas cada día.
                     No diponible en short. </p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Cookies & Cream Frappuccino® .jpeg.webp" alt="">
                  <h2>Frapuccino de Galletas y Crema</h2>
                  <p>Frappuccino® Cookies & Cream Starbucks de crema con suave nata, leche e irresistibles 
                    cookies crujientes . Todo ello batido y bien frío.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Cool Lime Starbucks Refresha® Drink .jpeg.webp" alt="">
                  <h2>Refrescante de Lima Fresca</h2>
                  <p>Bebida Baja en Calorías con Extracto de Café Verde y Refrescante Sabor a Lima.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Espresso Con Panna.jpeg.webp" alt="">
                  <h2>Espresso con Panna</h2>
                  <p>Doble shot de espresso con nata.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Espresso Frappuccino® .jpeg.webp" alt="">
                  <h2>Espresso Frapuccino</h2>
                  <p>Base de café Starbucks espresso y leche, mezclado con hielo. Todo ello batido y
                     bien frío.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Espresso Macchiato.jpeg.webp" alt="">
                  <h2>Espresso Macchiato</h2>
                  <p>Shot de espresso con un toque ligero de leche finalizado con una cucharada de leche
                     vaporizada.

                    Elíge Macchiato Doppio con doble shot de café y hazlo más intenso.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Espresso.jpeg.webp" alt="">
                  <h2>Espresso</h2>
                  <p>Elígelo Solo o Doppio.

                    Café espresso con un sabor complejo e intenso. Elíge Espresso Dopio con doble shot de café
                     y hazlo más intenso.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Flat White.jpeg.webp" alt="">
                  <h2>Flat White</h2>
                  <p>Doble shot de café espresso con una fina capa de leche.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Iced Black Tea Lemonade.jpeg.webp" alt="">
                  <h2>Limonada de Té Negro Helado</h2>
                  <p>Té Negro Frio con Limonada. Bien Agitado en Coctelera y Servido con Hielo.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Iced Green Tea Lemonade.jpeg.webp" alt="">
                  <h2>Limonada de Té Verde Helado</h2>
                  <p>Té Verde Frio con Limonada. Bien Agitado en Coctelera y Servido con Hielo.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Iced Matcha Green Tea Latte.jpeg.webp" alt="">
                  <h2>Café con Leche Helado de Té Matcha</h2>
                  <p>Leche  o bebida vegetal, hielo y matcha con un sabor único.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Java Chip Frappuccino®.jpeg.webp" alt="">
                  <h2>Java Chip Frapuccino</h2>
                  <p>Intenso Chocolate, Chips de Chocolate, Leche, Hielo y Recubierto con Nata
                     Montada y Chocolate. Todo ello batido y bien frío.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Latte Macchiato.jpeg.webp" alt="">
                  <h2>Latte Machiato</h2>
                  <p>Leche vaporizada finalizada con dos shot de espresso.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Matcha Green Tea Cream Frappuccino® .jpeg.webp" alt="">
                  <h2>Matcha Green Tea Cream Frapuccino.</h2>
                  <p>Frappuccino de crema con té verde con leche y matcha. Recubierto con nata montada.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Matcha Green Tea Latte.jpeg.webp" alt="">
                  <h2>Matcha Green Tea Latte</h2>
                  <p>Leche o bebida vegetal con matcha con un sabor único.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Mocha Frappuccino® .jpeg.webp" alt="">
                  <h2>Mocha Frapuccino</h2>
                  <p>Base de café arábiga, intenso chocolate, leche y hielo. Todo ello batido y bien frío.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="SBX-UK-MOP-CaffèAmericano.jpg.webp" alt="">
                  <h2>Café Americano</h2>
                  <p>Intenso espresso con agua caliente.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="SBX-UK-MOP-Cappuccino.jpg.webp" alt="">
                  <h2>Capuccino</h2>
                  <p>Nuestro intenso espresso con leche y una capa de espuma cremosa.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="SBX-UK-MOP-CaramelMacchiato.jpg.webp" alt="">
                  <h2>Caramel Machiato</h2>
                  <p>Combinación de leche cremosa, vainilla e intenso espresso, decorado con una rejilla de sirope
                     de caramelo</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="SBX-UK-MOP-IcedChaiTeaLatte.jpg.webp" alt="">
                  <h2>Iced Chai Tea Latte</h2>
                  <p>Té negro chai, hielo y leche o bebida vegetal</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="SBX-UK-MOP-PeachIcedTea.jpg.webp" alt="">
                  <h2>Té de Melocotón Helado</h2>
                  <p>Té Verde Frio con Melocotón y Limonada. Bien Agitado en Coctelera y Servido con Hielo</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="White Chocolate Mocha Frappuccino® .jpeg.webp" alt="">
                  <h2>Frapuccino Mocha de Chocolate Blanco</h2>
                  <p>Base de café arábiga, intenso chocolate blanco, leche y hielo, recubierto con nata montada.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Strawberries & Cream Frappuccino® .jpeg.webp" alt="">
                  <h2>Frapuccino de Fresas y Cremas</h2>
                  <p>Dulce Combinación de Fresa y Crema Cubierta con Nata Montada.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="Vanilla Cream Frappuccino® .jpeg.webp" alt="">
                  <h2>Frapuccino e Vainilla</h2>
                  <p>Vainilla, Leche, Hielo y Nata Montada. Todo ello batido y bien frío.</p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="White Chocolate Mocha Frappuccino® .jpeg.webp" alt="">
                  <h2>Frapuccino Mocha de Chocolate Blanco</h2>
                  <p>Intenso Chocolate blanco, Leche, Hielo y Recubierto con Nata Montada. </p>
                  <p class="price">$4.00</p>
              </div>
              <div class="menu-item">
                  <img src="SBX-UK-MOP-Cappuccino.jpg.webp" alt="">
                  <h2>Capuccino</h2>
                  <p>Nuestro intenso espresso con leche y una capa de espuma cremosa.</p>
                  <p class="price">$4.00</p>
              </div>
        </div>
    </div>
    <hr>
    <h2>Postres, Dulces y Salados.</h2>
    <hr>
    <div class="container">
        <div class="menu">
            <div class="menu-item">
              <img src="Bagel pastrami aguacate huevo.jpg.webp" width="330" height="202">
                <h2>Bagel Pastrami aguacate huevo</h2>
                <p>Delicioso pan en forma de bagel con semillas relleno de delicioso pastrami, huevo frito
                  y aguacate.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Bagel salmon aguacate.jpg.webp" alt="">
                <h2>Bagel salmon aguacate.</h2>
                <p>Delicioso pan en forma de bagel con semillas relleno de salmón, huevos revueltos, crema de queso y aguacate. 

                    Los productos de la pesca crudos han sido previamente congelados a Tª ≤ de -20ºC, mínimo 24 horas.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="bocadillo jamon queso.png.webp" alt="">
                <h2>Bocadillo Jamón Queso</h2>
                <p>Pan gallego horneado cada día en nuestra tienda con jamón de cebo ibérico, queso manchego D.O. aceite y
                   tomate triturado.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="cookie choco blanco.png.webp" alt="">
                <h2>Galleta de Chocolate Blanco</h2>
                <p>Cookie con masa horneada con pepitas de chocolate blanco y nueces de macadamia.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="cookie choco.png.webp" alt="">
                <h2>Galleta con Chispas de Chocolate</h2>
                <p>Cookie con masa horneada con pepitas de chocolate.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Croissant salmon aguacate.jpg.webp" alt="">
                <h2>Croissant Salmon Aguacate</h2>
                <p>Delicioso croissant horneado con salmón, aguacate y brotes. Lo preparamos cada día.

                    Los productos de la pesca crudos han sido previamente congelados a Tª ≤ de -20ºC, mínimo 24 horas.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="doble chocolate.png.webp" alt="">
                <h2>Galleta Doble Horneada de Chocolate.</h2>
                <p>Cookie con masa de chocolate horneada con pepitas de chocolate blanco</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="egg sandwich.png.webp" alt="">
                <h2>Sandwich de Huevo</h2>
                <p>Esponjoso mollete con huevo, bacon y queso. Con salsa holandesa.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Ensalada fusilli.jpg.webp" alt="">
                <h2>Ensalada Fusili</h2>
                <p>Ensalada de pasta fusilli, tomate cherry, perlas de queso mozzarella, tomate seco,
                   aceitunas negras, queso grana padano, nueces y rúcula. </p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Food_brownie.jpg.webp" alt="">
                <h2>Brownie</h2>
                <p>Brownie de chocolate.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="glaseado.png.webp" alt="">
                <h2>Dona con Glaseado</h2>
                <p>Clásico glaseado de azúcar</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Glaseado blueberry.jpg.webp" alt="">
                <h2>Dona con Glaseado Blueberry</h2>
                <p>Dulce glaseado con una cobertura de chocolate blanco y arándanos.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Glaseado crocantisimo.jpg.webp" alt="">
                <h2>Dona con Glaseado Crocantisimo</h2>
                <p>Delicioso glaseado relleno de crema de chocolate con cobertura de chocolate y barquillo</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Muffin choco.jpg.webp" alt="">
                <h2>Muffin Chocolate</h2>
                <p>Muffin con suave bizcocho de chocolate con trocitos de chocolate en su interior.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Muffin vainilla sin gluten.jpg.webp" alt="">
                <h2>Muffin de Vainilla sin Gluten</h2>
                <p>Muffin de vainilla rellena de una deliciosa crema.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Muffin blueberry.jpg.webp" alt="">
                <h2>Muffin de Arándanos</h2>
                <p>Muffin con suave bizcocho y trozos de arándano azul.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Non chicken toastie.jpg.webp" alt="">
                <h2>Sandwich Tostado</h2>
                <p>Sándwich en pan de molde recubierto de un cremoso preparado vegano con tiras de proteína
                  vegetal y toques de mostaza. Plant-based.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="pollo mozzarella.png.webp" alt="">
                <h2>Sandwich Pollo Mozarella</h2>
                <p>Sándwich de pollo con queso mozzarella.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="roll canela.png.webp" alt="">
                <h2>Rollo de Canela</h2>
                <p>Suave masa horneada cada día en nuestras tiendas con canela y una espiral de glaseado.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="roule jamon queso.png.webp" alt="">
                <h2>Bagel con Jamón y Queso.</h2>
                <p>Bagel con jamón y queso edam de la mejor calidad.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Sandwich Bechamel.jpg.webp" alt="">
                <h2>Sandwich con Bacon y Bechamel</h2>
                <p>Sándwich en pan de molde tostado con queso havarti, butifarra, bacon, tomate seco,
                  huevo y bechamel.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Sandwich club gourmet.jpg.webp" alt="">
                <h2>Sandwich Club Gourment</h2>
                <p>Jugoso sandwich club con bacon, huevo, jamón york, queso y mayonesa.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Sandwich Falafel.jpg.webp" alt="">
                <h2>Sandwich Falafel</h2>
                <p>Sándwich en pan de molde tostado con falafel, queso monterrey, chutney de cebolla
                  y mango con salsa mayonesa cajún.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Sandwich sin gluten.jpg.webp" alt="">
                <h2>Sandwich sin Gluten</h2>
                <p>Sándwich multicereal con pollo, bacon, queso cheddar y una deliciosa salsa de mayonesa,
                  mostaza y miel. Apto para celíacos.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="tarta chocolate.png.webp" alt="">
                <h2>Tarta de Chocolate</h2>
                <p>Tarta de chocolate con una deliciosa crema en su interior y una capa con trozos de bizcocho
                  y glaseado de chocolate. </p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="tarta frambuesa.png.webp" alt="">
                <h2>Tarta Frambuesa</h2>
                <p>Cheesecake de queso con mermelada de frambuesa.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Toastie 5 quesos.jpg.webp" alt="">
                <h2>Toastie 5 Quesos</h2>
                <p>Sandwich con mezcla de queso cheddar ahumado, emmental, cheddar, mozzarella y parmesano reggiano,
                 con bechamel con un toque de mostaza.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="Tostada mermelada.jpg.webp" alt="">
                <h2>Tostada Mermelada</h2>
                <p>Puedes elegir entre pan gallego, multicereal y bagel. Añade tus ingredientes favoritos,
                  puedes elegir entre AOVE, aceite, jamón ibérico, mantequilla y mermelada.</p>
                <p class="price">$4.00</p>
            </div>
            <div class="menu-item">
                <img src="tostadas 2.png.webp" alt="">
                <h2>Tostada Queso Crema</h2>
                <p>Elige entre tus panes favoritos y añádele crema de queso.</p>
                <p class="price">$4.00</p>
            </div>
        </div>
    </div>
    <footer>
        <p>&copy; 2024 The Coffee Love. Hecho con fines educativos.</p>
    </footer>
</body>
</html>

</body>
</html>