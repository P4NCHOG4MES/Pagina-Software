<!DOCTYPE php>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú</title>
    <link rel="stylesheet" href="menu.css">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>

<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php" target="_blank">Inicio</a></li>
                <li><a href="menu.php" target="_blank">Menú</a></li>
                <li><a href="contacto.php" target="_blank">Contacto</a></li>
                <li><a href="pedidos.php" target="_blank">Pedidos</a></li>
                <li><a href="sobrenosotros.php" target="_blank">Sobre Nosotros</a></li>
            </ul>
        </nav>
    </header>
    <section id="menu">
        <h1>Menú</h1>
    </section>

    <section>
        <div class="menu-item">
            <h3>1- Panini de Pollo</h3>
            <p>Panini prensado relleno de pollo tierno, con una mezcla de quesos y vegetales.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/panini de pollo.jpg">
            </a>
            <p>$2.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>2- Sándwich de jamón</h3>
            <p>Sándwich relleno de jamón, queso, lechuga fresca y tomate.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/Imagen de WhatsApp 2024-08-14 a las 09.47.37_1d1eacaf.jpg">
            </a>
            <p>$3.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>3- Baguette</h3>
            <p>
                Pan largo y delgado, con una corteza crujiente, un interior suave y aireado. 
                Su textura ligera y su sabor fresco lo hacen muy delicioso.
            </p>
            <a href="pedidos.php">
            <img src="imagenes 2/Bagels.jpg">
            </a>
            <p>$1.50</p>
        </div>
    </section>

  <section>
        <div class="menu-item">
            <h3>4- Pañuelos</h3>
            <p>
                Pan dulce esponjoso con una capa crujiente en la parte superior 
                con una textura suave y sabor ligeramente dulce.
            </p>
            <a href="pedidos.php">
            <img src="imagenes 2/pan pañuelos.jpg">
            </a>
            <p>$1.00</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>5- Tartaleta de Frutas</h3>
            <p>Base de masa crujiente rellena con una crema suave y cubierta con una variedad de frutas frescas
                . Su sabor dulce y ácido ofrece un contraste delicioso.
            </p>
            <a href="pedidos.php">
            <img src="imagenes 2/Imagen de WhatsApp 2024-08-14 a las 09.47.38_1026ec5a.jpg">
            </a>
            <p>$1.00</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>6- Galletas de Mantequilla con Chocolate</h3>
            <p>Galletas de mantequilla crujientes, rellenas con trozos de chocolate.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/Imagen de WhatsApp 2024-08-14 a las 09.47.38_75916b02.jpg">
            </a>
            <p>$2.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>7- Galletas de Mantequilla</h3>
            <p>
                Galletas suaves y crujientes, hechas con mantequilla. Su sabor dulce las hace ideales para acompañar una taza de café o té.
            </p>
            <a href="pedidos.php">
            <img src="imagenes 2/Galletas de mantequillas.jpg">
            </a>
            <p>$1.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>8- Bagels</h3>
            <p>
                Pan redondo con un agujero en el centro, con una textura densa y muy masticable.
            </p>
            <a href="pedidos.php">
            <img src="imagenes 2/bagels (2).jpg">
            </a>
            <p>$1.25</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>9- Brownies de Chocolate</h3>
            <p>Dulces de chocolate con una textura densa y suave.
                 Su sabor intenso a cacao hace que sean perfectos para disfrutar en 
                 cualquier momento del día.
            </p>
            <a href="pedidos.php">
            <img src="imagenes 2/Imagen de WhatsApp 2024-08-14 a las 09.47.40_5bf8c946.jpg">
            </a>
            <p>$1.75</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>10- Dona de Chocolate</h3>
            <p>
                Dona suave y esponjosa, cubierta con un delicioso glaseado de chocolate.
                 Su sabor dulce y textura ligera la convierten en un delicioso acompañamiento.
            </p>
            <a href="pedidos.php">
            <img src="imagenes 2/Dona de chocolate.jpg">
            </a>
            <p>$1.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>11- Té verde</h3>
            <p>Un té con un sabor fresco y vegetal. Es conocido por sus beneficios para la salud y tiene un contenido moderado de cafeína.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/Té verde.jpg">
            </a>
            <p>$1.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>12- Té Negro</h3>
            <p>Un té con un sabor robusto y profundo. Es el té más fuerte en términos de cafeína y suele ser acompañado con leche o limón.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/Té negro.jpg">
            </a>
            <p>$2.00</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>13- Taza de Leche</h3>
            <p>Leche caliente. Su sabor suave y reconfortante es perfecto para cualquier momento del día.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/leche.jpg">
            </a>
            <p>$0.75</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>14- Chocolate Caliente </h3>
            <p>Bebida dulce y cremosa hecha con chocolate derretido y leche caliente.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/chocolate.jpg">
            </a>
            <p>$1.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>15- Iced Coffee</h3>
            <p>Un café servido frío, con un sabor refrescante y ligeramente amargo. Puede ser endulzado y complementado con leche o crema.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/iced coffie (2).jpg">
            </a>
            <p>$2.75</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>16- Café con Leche de Coco</h3>
            <p>Café mezclado con leche de coco. Genera un sabor tropical, exótico y cremoso al café.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/cafe con leche de coco.jpg">
            </a>
            <p>$2.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>17- Café Vienés </h3>
            <p>Expreso con crema batida en lugar de leche, con una textura rica y suave.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/café vienes.jpg">
            </a>
            <p>$3.00</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>18- Affogato</h3>
            <p>Espresso caliente vertido sobre una bola de helado, creando un contraste entre el café fuerte y el helado frío.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/Affogato.jpg">
            </a>
            <p>$3.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>19- Frappé</h3>
            <p>Bebida fría y espumosa a base de café mezclado con hielo, leche y sabores variados que le dan un toque de dulzura.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/frappe.jpg">
            </a>
            <p>$2.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>20- Cold Brew</h3>
            <p>
                Café preparado en frío. Una bebida suave, refrescante y menos ácida.
            </p>
            <a href="pedidos.php">
            <img src="imagenes 2/iced coffie.jpg">
            </a>
            <p>$3.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>21- Flat White</h3>
            <p>Café intenso con una capa delgada de leche vaporizada, creando una textura suave y cremosa. Un sabor robusto y bien equilibrado.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/flat white.jpg">
            </a>
            <p>$3.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>22- Café con Leche </h3>
            <p>
                Café fuerte mezclado conde leche caliente. Su sabor equilibrado combina la intensidad y la suavidad.
            </p>
            <a href="pedidos.php">
            <img src="imagenes 2/cafe con leche.jpg">
            </a>
            <p>$1.00</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>23- Café Ristretto</h3>
            <p>Una versión más concentrada y fuerte del café, 
                elaborado con menos agua y una cantidad estándar de café molido. 
                Intenso y rico con una textura densa y cremosa.
            </p>
            <a href="pedidos.php">
            <img src="imagenes 2/cafe ristretto.jpg">
            </a>
            <p>$3.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>24- Café Macchiato</h3>
            <p>Expreso con un toque de espuma de leche en la parte superior. Ofrece un sabor robusto con una suave capa cremosa.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/cafe machiatto.jpg">
            </a>
            <p>$2.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>25- Café Moca</h3>
            <p>Expreso mezclado con leche vaporizada y chocolate, cubierto con crema batida. Combina el sabor intenso del café con un toque dulce y rico.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/cafe moka.jpg">
            </a>
            <p>$2.00</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>26- Café Latte </h3>
            <p>Café delicado y menos intenso. Una mezcla suave de espresso con leche vaporizada, con una capa ligera de espuma.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/cafe latte.jpg">
            </a>
            <p>$3.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>27- Café Capuchino </h3>
            <p>Café cremoso con una mezcla equilibrada de expreso, leche vaporizada y espuma densa con una textura suave y ligera.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/cafe capuchino.jpg">
            </a>
            <p>$2.75</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>28- Café Americano</h3>
            <p>Café ligero, suave y diluido, con un sabor equilibrado y aromático.</p>
            <a href="pedidos.php">
            <img src="imagenes 2/cafe americano.jpg">
            </a>
            <p>$3.50</p>
        </div>
    </section>

    <section>
        <div class="menu-item">
            <h3>29- Café Expreso</h3>
            <p>
                Café intenso y aromático, con una crema dorada en la superficie. Ideal para tomarse solo o como base para otras bebidas.
            </p>
            <a href="pedidos.php">
            <img src="imagenes 2/cafe expreso.jpg">
            </a>
            <p>$1.50</p>
        </div>
    </section>
</body>
</php>