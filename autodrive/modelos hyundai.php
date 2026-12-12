<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehículos Hyundai</title>
    <link rel="stylesheet" href="estilo_hyundai.css">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>
    <header>
        <div class="logo">
            <a href="http://autodrive.softwareinu.online/Pagina.php#modelos">
            <img src="hyundai logo.webp" alt="logo toyota">
            </a>
        </div>
    </header>
    <nav>
        <ul>
            <li><a href="http://autodrive.softwareinu.online/Pagina.php#modelos" menu="menu" data-filter="Regresar">Regresar</a></li>
            <li><a href="#" class="filter active" data-filter="all">Todos los Vehículos</a></li>
            <li><a href="#" class="filter" data-filter="sav">SAV</a></li>
            <li><a href="#" class="filter" data-filter="compacto">Compacto</a></li>
            <li><a href="#" class="filter" data-filter="suv">SUV</a></li>
            <li><a href="#" class="filter" data-filter="eco">Eco</a></li>
            <li><a href="#" class="filter" data-filter="comercial">Comercial</a></li>
        </ul>
    </nav>
    <section class="product-list">
        <div class="product sav">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="NuevaSantaCruz-.webp" alt="Nueva Santa Cruz">
            </a>
            <h2>Nueva Santa Cruz</h2>
            <div class="details">
                <p>Motor: 2.5L, 191 HP</p>
                <p>Transmisión: Automática</p>
                <p>Capacidad de carga: 1,000 kg</p>
                <p>Consumo de combustible: 12 km/l</p>
                <p>Sistema de tracción: AWD</p>
                <p class="price">Precio: $27,000</p>
            </div>
        </div>
        <div class="product compacto">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="Grandi10- hyundai.webp" alt="Grandi10">
            </a>
            <h2>Grandi10</h2>
            <div class="details">
                <p>Motor: 1.2L, 83 HP</p>
                <p>Transmisión: Manual</p>
                <p>Consumo de combustible: 16 km/l</p>
                <p>Capacidad de asientos: 5</p>
                <p>Sistema de infoentretenimiento: Pantalla táctil de 8 pulgadas</p>
                <p class="price">Precio: $12,000</p>
            </div>
        </div>
        <div class="product suv">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="Venue-hyundai.webp" alt="Venue">
            </a>
            <h2>Venue</h2>
            <div class="details">
                <p>Motor: 1.6L, 121 HP</p>
                <p>Transmisión: Automática</p>
                <p>Consumo de combustible: 14 km/l</p>
                <p>Sistema de seguridad: 6 airbags</p>
                <p>Capacidad de asientos: 5</p>
                <p class="price">Precio: $19,000</p>
            </div>
        </div>
        <div class="product suv">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="Creta-hyundai.webp" alt="Creta">
            </a>
            <h2>Creta</h2>
            <div class="details">
                <p>Motor: 1.5L, 115 HP</p>
                <p>Transmisión: Automática</p>
                <p>Consumo de combustible: 15 km/l</p>
                <p>Capacidad de asientos: 5</p>
                <p>Sistema de infoentretenimiento: Pantalla táctil de 10.25 pulgadas</p>
                <p class="price">Precio: $18,500</p>
            </div>
        </div>
        <div class="product suv">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="NuevaKONAGasolina-hyundai.webp" alt="Nueva KONA Gasolina">
            </a>
            <h2>Nueva KONA Gasolina</h2>
            <div class="details">
                <p>Motor: 2.0L, 147 HP</p>
                <p>Transmisión: Automática</p>
                <p>Consumo de combustible: 13 km/l</p>
                <p>Capacidad de asientos: 5</p>
                <p>Sistema de tracción: FWD</p>
                <p class="price">Precio: $21,000</p>
            </div>
        </div>
        <div class="product suv">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="NuevaStargazer-hyundai.webp" alt="Nueva Stargazer">
            </a>
            <h2>Nueva Stargazer</h2>
            <div class="details">
                <p>Motor: 1.5L, 113 HP</p>
                <p>Transmisión: Manual</p>
                <p>Consumo de combustible: 17 km/l</p>
                <p>Capacidad de asientos: 7</p>
                <p>Sistema de seguridad: Control de estabilidad</p>
                <p class="price">Precio: $17,500</p>
            </div>
        </div>
        <div class="product suv">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="CretaGrand-hyundai.webp" alt="Creta Grand">
            </a>
            <h2>Creta Grand</h2>
            <div class="details">
                <p>Motor: 2.0L, 150 HP</p>
                <p>Transmisión: Automática</p>
                <p>Consumo de combustible: 12 km/l</p>
                <p>Capacidad de asientos: 7</p>
                <p>Sistema de infoentretenimiento: Pantalla táctil de 10.25 pulgadas</p>
                <p class="price">Precio: $24,000</p>
            </div>
        </div>
        <div class="product suv">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="Tucson-hyundai.webp" alt="Tucson">
            </a>
            <h2>Tucson</h2>
            <div class="details">
                <p>Motor: 2.5L, 187 HP</p>
                <p>Transmisión: Automática</p>
                <p>Consumo de combustible: 11 km/l</p>
                <p>Capacidad de asientos: 5</p>
                <p>Sistema de tracción: AWD</p>
                <p class="price">Precio: $26,000</p>
            </div>
        </div>
        <div class="product suv">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="SantaFe-hyundai.webp" alt="Santa Fe">
            </a>
            <h2>Santa Fe</h2>
            <div class="details">
                <p>Motor: 2.4L, 185 HP</p>
                <p>Transmisión: Automática</p>
                <p>Consumo de combustible: 10 km/l</p>
                <p>Capacidad de asientos: 7</p>
                <p>Sistema de seguridad: 8 airbags</p>
                <p class="price">Precio: $28,000</p>
            </div>
        </div>
        <div class="product suv">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="NuevaSantaFe-hyundai.webp" alt="Nueva Santa Fe">
            </a>
            <h2>Nueva Santa Fe</h2>
            <div class="details">
                <p>Motor: 2.5L, 191 HP</p>
                <p>Transmisión: Automática</p>
                <p>Consumo de combustible: 12 km/l</p>
                <p>Capacidad de asientos: 7</p>
                <p>Sistema de tracción: AWD</p>
                <p class="price">Precio: $29,500</p>
            </div>
        </div>
        <div class="product suv">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="Palisade-hyundai.webp" alt="Palisade">
            </a>
            <h2>Palisade</h2>
            <div class="details">
                <p>Motor: 3.8L, 291 HP</p>
                <p>Transmisión: Automática</p>
                <p>Consumo de combustible: 9 km/l</p>
                <p>Capacidad de asientos: 8</p>
                <p>Sistema de infoentretenimiento: Pantalla táctil de 12.3 pulgadas</p>
                <p class="price">Precio: $32,000</p>
            </div>
        </div>
        <div class="product eco">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="NuevaKONAHibrida-hyundai.webp" alt="Nueva KONA Hibrida">
            </a>
            <h2>Nueva KONA Hibrida</h2>
            <div class="details">
                <p>Motor: 1.6L híbrido, 139 HP</p>
                <p>Transmisión: Automática</p>
                <p>Consumo de combustible: 20 km/l</p>
                <p>Capacidad de asientos: 5</p>
                <p>Sistema de tracción: FWD</p>
                <p class="price">Precio: $25,000</p>
            </div>
        </div>
        <div class="product eco">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="NuevaTucsonHibrida-hyundai.webp" alt="Nueva Tucson Hibrida">
            </a>
            <h2>Nueva Tucson Hibrida</h2>
            <div class="details">
                <p>Motor: 1.6L híbrido, 226 HP</p>
                <p>Transmisión: Automática</p>
                <p>Consumo de combustible: 18 km/l</p>
                <p>Capacidad de asientos: 5</p>
                <p>Sistema de tracción: AWD</p>
                <p class="price">Precio: $30,000</p>
            </div>
        </div>
        <div class="product comercial">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="Staria-hyundai.webp" alt="Staria">
            </a>
            <h2>Staria</h2>
            <div class="details">
                <p>Motor: 2.2L, 177 HP</p>
                <p>Transmisión: Automática</p>
                <p>Capacidad de carga: 2,000 kg</p>
                <p>Consumo de combustible: 10 km/l</p>
                <p>Capacidad de asientos: 11</p>
                <p class="price">Precio: $35,000</p>
            </div>
        </div>
        <div class="product comercial">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="H100-hyundai.webp" alt="H100">
            </a>
            <h2>H100</h2>
            <div class="details">
                <p>Motor: 2.6L, 130 HP</p>
                <p>Transmisión: Manual</p>
                <p>Capacidad de carga: 1,500 kg</p>
                <p>Consumo de combustible: 12 km/l</p>
                <p>Capacidad de asientos: 3</p>
                <p class="price">Precio: $20,000</p>
            </div>
        </div>
        <div class="product comercial">
            <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
            <img src="County-hyundai.webp" alt="County">
            </a>
            <h2>County</h2>
            <div class="details">
                <p>Motor: 3.9L, 150 HP</p>
                <p>Transmisión: Manual</p>
                <p>Capacidad de asientos: 30</p>
                <p>Consumo de combustible: 8 km/l</p>
                <p>Sistema de seguridad: Frenos ABS</p>
                <p class="price">Precio: $40,000</p>
            </div>
        </div>
    </section>
    <script src="script_hyundai.js"></script>
    
    <br><br><br><br><br><br>
    
    <footer class="footer">
        <p>&copy; 2024 Página con fines educativos. Todos los derechos reservados.</p>
    </footer>
    
</body>
</html>
