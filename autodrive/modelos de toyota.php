<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDrive - Vehículos TOYOTA</title>
    <link rel="stylesheet" href="estilo 2.css">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>
    <header>
        <div class="logo">
            <a href="http://autodrive.softwareinu.online/Pagina.php#modelos">
            <img src="logo toyota.png" alt="logo toyota">
            </a>
        </div>
        <nav>
            <ul class="menu">
                <li><a href="http://autodrive.softwareinu.online/Pagina.php#modelos" menu="menu" data-filter="Regresar">Regresar</a></li>
                <li><a href="#" class="filter" data-filter="all">Todos</a></li>
                <li><a href="#" class="filter" data-filter="sedan">Sedanes</a></li>
                <li><a href="#" class="filter" data-filter="suv">SUV</a></li>
                <li><a href="#" class="filter" data-filter="pickup">Pick Ups</a></li>
                <li><a href="#" class="filter" data-filter="commercial">Comerciales</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section class="product-list">
            <div class="product suv">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                    <img src="toyota rush.png" alt="Vehículo 1">
                </a>
                <h2>TOYOTA RUSH</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Encendido automático de luces </li>
                    <li>Rines bi-tono de aluminio de 17”</li>
                    <li>Tracción 4x2 trasera</li>
                    <li>Sistema de inyección Electrónica, Dual VVT-i</li>
                    <li>Motor 1.5L </li>
                    <li>Transmisión Automática</li>
                    <li>Tecnología Cámara de retroceso</li>
                </ul>
                <p class="price">Desde $29,600</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>
            </div>
            <div class="product suv">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                    <img src="toyota rav4.png" alt="Vehículo 2">
                </a>
                <h2>TOYOTA RAV4</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Transmisión CVT</li>
                    <li>Control de Estabilidad del Vehículo (VSC)</li>
                    <li>Inyección Electrónica de combustible y (VVT-i Dual)</li>
                    <li>Sistema de frenos Antibloqueo (ABS) con BA y EBD</li>
                    <li>Motor 2.0L</li>
                    <li>Transmisión Mecánica de 6 velocidades</li>
                    <li>Tecnología Cámara de retroceso</li>
                    <li>Seguridad Bolsas de aire para conductor y pasajero frontales</li>
                </ul>
                <p class="price">Desde $42,050</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
            <div class="product suv">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                    <img src="4Runner Limited.jpg" alt="Vehículo 3">
                </a>
                <h2>4Runner Limited</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Asistente para ascenso (HAC) y descenso (DAC)</li>
                    <li>Piñón de montaña</li>
                    <li>Capacidad de 23 galones</li>
                    <li>Control de tracción Automática (A-TRC)</li>
                    <li>Motor 2800cc</li>
                    <li>Equipamiento Control Crucero</li>
                    <li>Transmisión Secuencial de 5 velocidades</li>
                </ul>
                <p class="price">Desde $73,300</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
            <div class="product pickup">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                    <img src="hilux 2.8L.png" alt="Vehículo 4">
                </a>
                <h2>Hilux 2.8 L</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>201 caballos de fuerza</li>
                    <li>Sistema de apertura y arranque inteligente</li>
                    <li>Luces frontales LED</li>
                    <li>Cámara de retroceso</li>
                    <li>Motor 2.8l Turbo diésel intercooler</li>
                    <li>Tecnología</li>
                    <li>Audio display con Apple CarPlay® y Android Auto™</li>
                </ul>
                <p class="price">Desde $37,700</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
            <div class="product suv">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                    <img src="Land Cruiser Prado.png" alt="Vehículo 5">
                </a>
                <h2>Land Cruiser Prado</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Llantas radiales 265/65R18</li>
                    <li>Retrovisores de color, retráctiles con desempañador y luces direccionales</li>
                    <li>Sistema de apertura y arranque inteligente</li>
                    <li>Motor turbo diésel intercooler 2800 c.c., cuatro cilindros</li>
                    <li>Potencia máxima 201 H.P./ 3,000-3,400 r.p.m.</li>
                    <li>Torque máximo 500 Nm / 1,600-2,800 r.p.m.</li>
                    <li>Capacidad 7 pasajeros</li>
                </ul>
                <p class="price">Desde $90,000</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
            <div class="product sedan">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                    <img src="Yaris Cross.png" alt="Vehículo 6">
                </a>
                <h2>Yaris Cross</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor gasolina 1.5L, 4 cilindros en línea, 16 válvulas DOCH con VVT-i dual</li>
                    <li>Potencia máxima de 105 H.P. / 6,000 r.p.m.</li>
                    <li>Torque máximo: 138 N.m. / 4,200 r.p.m.</li>
                    <li>Transmisión CVT</li>
                    <li>Espejos laterales eléctricos con luces direccionales</li>
                </ul>
                <p class="price">Desde $29,600</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
            <div class="product sedan">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                    <img src="Toyota Agya.png" alt="Vehículo 7">
                </a>
                <h2>Toyota Agya</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor 1.2L, 3 Cilindros en línea</li>
                    <li>Torque 113 N.m / 4,500 rpm</li>
                    <li>Potencia 87 H.P / 6,000 r.p.m.</li>
                    <li>Transmisión CVT</li>
                    <li>Llantas 175/65R14 con Rines de Aluminio</li>
                </ul>
                <p class="price">Desde $15,990</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
            <div class="product sedan">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                    <img src="Yaris Sedán.png" alt="Vehículo 8">
                </a>
                <h2>Yaris Sedán</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Transmisión mecánica de cinco velocidades</li>
                    <li>Motor gasolina Doble árbol de levas (DOHC), 16 válvulas 1300 c.c.</li>
                    <li>Modo de conducción ECO</li>
                    <li>Dirección eléctrica con sensor de velocidad</li>
                    <li>Inyección electrónica de combustible con VVT-i Dual</li>
                </ul>
                <p class="price">Desde $24,850</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
            <div class="product sedan">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="Corolla.png" alt="Vehículo 9">
                </a>
                <h2>Corolla</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Transmisión CVT</li>
                    <li>Potencia de 138 caballos de fuerza; 6,400 rpm</li>
                    <li>Tanque de combustible de 13 galones</li>
                    <li>Tracción delantera</li>
                    <li>Motor 1,800 cc</li>
                </ul>
                <p class="price">Desde $27,990</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
            <div class="product commercial">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="Lite Ace.jpg" alt="Vehículo 10">
                </a>
                <h2>Lite Ace</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor 1,496, 16V DOCH, 4cly con dual VVT-i</li>
                    <li>Torque 134@4400 (Nm@rpm)</li>
                    <li>Transmisión Manual de 5 velocidades</li>
                    <li>Suspensión delantera Mac Pherson</li>
                </ul>
                <p class="price">Desde $16,500</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
            <div class="product commercial">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="DYNA.png" alt="Vehículo 11">
                </a>
                <h2>DYNA</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor 3.0 L</li>
                    <li>90 HP</li>
                    <li>Frenos delanteros de disco</li>
                </ul>
                <p class="price">Desde $24,550</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
            <div class="product commercial">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="HIACE.png" alt="Vehículo 12">
                </a>
                <h2>HIACE</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor 2800 cc, DOHC</li>
                    <li>Equipamiento Asientos abatibles en la última fila</li>
                    <li>Capacidad 15 pasajeros</li>
                    <li>Combustible 17.17 galones</li>
                </ul>
                <p class="price">Desde $38,950</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
            <div class="product pickup">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="Toyota Hilux CS.png" alt="Vehículo 13">
                </a>
                <h2>Toyota Hilux CS</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor	2,500 cc</li>
                    <li>Carga	1.5 toneladas</li>
                    <li>Equipamiento	Aire acondicionado</li>
                    <li>Combustible	Diésel</li>
                    <li>Sistema de frenos ABS en las cuatro ruedas</li>
                    <li>Bolsas de aire para conductor y pasajero y de rodilla para el conductor.</li>
                    <li>Tercera luz de freno en compuerta trasera</li>
                </ul>
                <p class="price">Desde $25,600</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
            <div class="product pickup">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="Toyota Hilux Doble Cabina 2.4L.png" alt="Vehículo 14">
                </a>
                <h2>Toyota Hilux Doble Cabina 2.4L</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor	2,400 cc</li>
                    <li>Transmisión	mecánica de 6 velocidades</li>
                    <li>Combustible	Diésel</li>
                    <li>Capacidad de carga	1.5 toneladas</li>
                    <li>147 caballos de fuerza</li>
                    <li>Frenos ABS en cuatro ruedas</li>
                    <li>Compuerta trasera con apertura de toque</li>
                </ul>
                <p class="price">Desde $26,600</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
            <div class="product pickup">
                <a href="http://autodrive.softwareinu.online/Pagina.php#registro">
                <img src="hilux doble cabina 2.8L.png" alt="Vehículo 15">
                </a>
                <h2>Toyota Hilux Doble Cabina 2.8L</h2>
                <b>Especificaciones</b>
                <ul>
                    <li>Motor	2.8 L</li>
                    <li>Tecnología	Sistema de entrada inteligente</li>
                    <li>Combustible	Diésel</li>
                    <li>174 caballos de fuerza</li>
                    <li>Frenos ABS en las 4 ruedas</li>
                    <li>Audio display con cámara de retroceso</li>
                    <li>Controles de audio en el timón</li>
                </ul>
                <p class="price">Desde $37,200</p>
                <b><p>*Precios incluyen IVA, IPM y gastos de placas.</p></b>  
            </div>
        </section>
    </main>
    <script src="script toyota.js"></script>

    <br><br><br><br><br><br>
    
    <footer class="footer">
        <p>&copy; 2024 Página con fines educativos. Todos los derechos reservados.</p>
    </footer>
</body>
</html>

