<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDrive - Vehículos CHEVROLET</title>
    <link rel="stylesheet" href="estilo_chevrolet.css">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>
    <header>
        <div class="logo">
            <!--imagen como hipervinculo-->
            <a href="http://autodrive.softwareinu.online/Pagina.php#modelos">
            <img src="chevrolet logo.png" alt="logo chevrolet">
            </a>
        </div>
        <nav>
            <ul class="menu">
                <li><a href="http://autodrive.softwareinu.online/Pagina.php#modelos" class="menu" data-filter="Regresar">Regresar</a></li>
                <li><a href="#" class="filter" data-filter="all">Todos</a></li>
                <li><a href="#" class="filter" data-filter="suv">SUV</a></li>
                <li><a href="#" class="filter" data-filter="commercial">Comerciales</a></li>
                <li><a href="#" class="filter" data-filter="sports">Deportivos</a></li>
                <li><a href="#" class="filter" data-filter="pickup">Pick Ups</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section class="product-list">
            <!-- SUV -->
            <div class="product suv">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="chevrolet Blazer.png" alt="Chevrolet Blazer">
                </a>
                <h2>Chevrolet Blazer</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor 3.6L V6</li>
                    <li>Tracción delantera o integral</li>
                    <li>Sistema de infoentretenimiento Chevrolet</li>
                    <li>Rines de aluminio de 18”</li>
                </ul>
                <p class="price">Desde $32,000</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>
            <div class="product suv">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="chevrolet_Groove.jpg" alt="Chevrolet Groove">
                </a>
                <h2>Chevrolet Groove</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor 1.5L</li>
                    <li>Transmisión manual o automática</li>
                    <li>Sistema de infoentretenimiento Chevrolet</li>
                    <li>Asientos de tela</li>
                </ul>
                <p class="price">Desde $20,000</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>
            <div class="product suv">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="Chevrolet-tracker.png" alt="Chevrolet Tracker">
                </a>
                <h2>Chevrolet Tracker</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor 1.2L Turbo</li>
                    <li>Tracción delantera</li>
                    <li>Sistema de infoentretenimiento Chevrolet</li>
                    <li>Rines de aluminio de 17”</li>
                </ul>
                <p class="price">Desde $24,000</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>
            <div class="product suv">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="Suburban.jpg" alt="Chevrolet Suburban">
                </a>
                <h2>Chevrolet Suburban</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor V8 de 5.3L</li>
                    <li>Tracción 4x4</li>
                    <li>Capacidad de remolque de 8,300 libras</li>
                    <li>Asistente de descenso de pendientes</li>
                </ul>
                <p class="price">Desde $52,000</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>
            <div class="product suv">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="chevrolet Tahoe.jpg" alt="Chevrolet Tahoe">
                </a>
                <h2>Chevrolet Tahoe</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor V8 de 5.3L</li>
                    <li>Transmisión automática de 10 velocidades</li>
                    <li>Sistema de tracción integral</li>
                    <li>Asientos de cuero</li>
                </ul>
                <p class="price">Desde $55,000</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>
            <div class="product suv">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="chevrolet Captiva.png" alt="Chevrolet Captiva">
                </a>
                <h2>Chevrolet Captiva</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor 1.5L Turbo</li>
                    <li>Transmisión CVT</li>
                    <li>Control de estabilidad</li>
                    <li>Sistema de asistencia de mantenimiento de carril que no sirve</li>
                </ul>
                <p class="price">Desde $3 dolares</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>
            <div class="product suv">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="chevrolet_traverse.png" alt="Chevrolet Traverse">
                </a>
                <h2>Chevrolet Traverse</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor 5.8l v16</li>
                    <li>Mejor que un bugati</li>
                    <li>Sistema de infoentretenimiento Chevrolet</li>
                    <li>Rines de aluminio de 20”</li>
                </ul>
                <p class="price">Desde $43,000</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>
            
            <!-- Comerciales -->
            <div class="product commercial">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="chevrolet_n400_microbus.png" alt="Chevrolet N400 Microbus">
                </a>
                <h2>Chevrolet N400 Microbus</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor 1.2L</li>
                    <li>Capacidad para 8 pasajeros</li>
                    <li>Transmisión manual de 5 velocidades</li>
                    <li>Suspensión delantera independiente</li>
                </ul>
                <p class="price">Desde $18,000</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>
            <div class="product commercial">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="chevrolet_n400_panel.jpg" alt="Chevrolet N400 Panel">
                </a>
                <h2>Chevrolet N400 Panel</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor 1.2L</li>
                    <li>Capacidad de carga de 600 kg</li>
                    <li>Transmisión manual de 5 velocidades</li>
                    <li>Suspensión delantera independiente</li>
                </ul>
                <p class="price">Desde $17,500</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>

            <!-- Deportivos -->
            <div class="product sports">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="chevrolet_corvette.png" alt="Chevrolet Corvette">
                </a>
                <h2>Chevrolet Corvette</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor V8 de 6.2L</li>
                    <li>Transmisión automática de 8 velocidades</li>
                    <li>Sistema de tracción trasera</li>
                    <li>Rines de aluminio de 19”</li>
                </ul>
                <p class="price">Desde $60,000</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>
            <div class="product sports">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="chevrolet_camaro.avif" alt="Chevrolet Camaro">
                </a>
                <h2>Chevrolet Camaro</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor V8 de 6.2L</li>
                    <li>Transmisión manual de 6 velocidades</li>
                    <li>Sistema de tracción trasera</li>
                    <li>Rines de aluminio de 20”</li>
                </ul>
                <p class="price">Desde $45,000</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>

            <!-- Pick Ups -->
            <div class="product pickup">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="chevrolet_silverado.png" alt="Chevrolet Silverado RST">
                </a>
                <h2>Chevrolet Silverado RST</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor V8 de 5.3L</li>
                    <li>Tracción 4x4</li>
                    <li>Capacidad de remolque de 9,600 libras</li>
                    <li>Asistente de descenso de pendientes</li>
                </ul>
                <p class="price">Desde $40,000</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>
            <div class="product pickup">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="chevrolet_colorado.png" alt="Chevrolet Colorado">
                </a>
                <h2>Chevrolet Colorado</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor 2.5L I4</li>
                    <li>Tracción trasera</li>
                    <li>Capacidad de remolque de 7,000 libras</li>
                    <li>Sistema de infoentretenimiento Chevrolet</li>
                </ul>
                <p class="price">Desde $33,000</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>
        </section>
    </main>
    <script src="script_chevrolet.js"></script>

    <br><br><br><br><br><br>
    
    <footer class="footer">
        <p>&copy; 2024 Página con fines educativos. Todos los derechos reservados.</p>
    </footer>
    
</body>
</html>
</body>
</html>

    