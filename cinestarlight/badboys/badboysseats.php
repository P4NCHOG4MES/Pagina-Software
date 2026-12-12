<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Cine Starlight - El Salvador</title>
    <link rel="icon" href="../img/20240812_234431[1].ico">
    <link rel="stylesheet" href="seats.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>

    <nav>
        <label class="logo"><a href="../cinestarlight.php">CINE STARLIGHT®</a></label>
        <ul>
            <li><a class="active" href="../cinestarlight.php">PELICULAS</a></li>
            <li><a href="../cartelera.php">CARTELERA</a></li>
            <li><a href="#PREVENTAS">‎ ‎ ‎ ‎ ‎ ‎</a></li>
        </ul>
    </nav>

    <div class="book">
        <div class="left">
            <img src="../poster/07.webp" alt="Bad Boys: hasta la muerte">
            <div class="cont">
                <h6>> ‎ ‎ ‎ FECHA Y HORARIO</h6>
                <p> ‎ ‎ ‎ ‎ ‎ <strong id="date-time"></strong></p>
                <h6>> ‎ ‎ ‎ BOLETOS</h6>
                <p><strong id="ticket-info"></strong></p>
                <h6>> ‎ ‎ ‎ CINE</h6>
                <p> ‎ ‎ ‎ ‎ ‎ <strong>Usulután - Plaza Mundo</strong></p>
                <h6>> ‎ ‎ ‎ FORMATO</h6>
                <p>
                    <span class="highlight-circle highlight-grey-white">2D</span>
                    <span class="highlight-circle highlight-grey-white">DOB</span>
                </p>
            </div>
        </div>
        <div class="right" id="details">
            <div class="head_time">
                <h1>Bad Boys: hasta la muerte</h1>
                <h6>Acción / Comedia / Policíatico</h6>
                <span class="highlight-circle-right highlight-orange">C</span> 
                <span class="highlight-circle-right highlight-purple">115 min</span>
            </div>
            <div class="line-separator"></div>
        </div>
    </div>

    <div class="steps-container">
        <div class="step" id="step1">
            <h2>PASO 2</h2>
            <div class="step-content">
                <h3>Selecciona tus asientos</h3>
                <p><strong>Para cambiar tu lugar asignado da clic en el asiento deseado.</strong></p>
            </div>

            <div class="step2">
                <div class="selection-info">
                    <h3>Puedes seleccionar:</h3>
                    <p id="available-seats">0 asientos disponibles</p>
                </div>
                <ul class="showcase">
                    <li>
                        <div class="seat"></div>
                        <small>Tradicional</small>
                    </li>
                    <li>
                        <div class="seat selected"></div>
                        <small>Seleccionado</small>
                    </li>
                    <li>
                        <div class="seat sold"></div>
                        <small>Ocupado</small>
                    </li>
                    <li>
                        <div class="seat disabled"></div>
                        <small>Deshabilitado</small>
                    </li>
                </ul>
                <div class="container">
                    <div class="screen"></div>
            
                    <div class="row">
                        <span class="row-label">A</span>
                        <div class="seat">1</div>
                        <div class="seat">2</div>
                        <div class="seat sold">3</div>
                        <div class="seat">4</div>
                        <div class="seat">5</div>
                        <div class="seat sold">6</div>
                        <div class="seat disabled">7</div>
                        <div class="seat">8</div>
                        <div class="seat">9</div>
                        <div class="seat">10</div>
                    </div>
            
                    <div class="row">
                        <span class="row-label">B</span>
                        <div class="seat sold">1</div>
                        <div class="seat">2</div>
                        <div class="seat">3</div>
                        <div class="seat">4</div>
                        <div class="seat">5</div>
                        <div class="seat">6</div>
                        <div class="seat">7</div>
                        <div class="seat">8</div>
                        <div class="seat">9</div>
                        <div class="seat">10</div>
                    </div>
            
                    <div class="row">
                        <span class="row-label">C</span>
                        <div class="seat">1</div>
                        <div class="seat">2</div>
                        <div class="seat">3</div>
                        <div class="seat sold">4</div>
                        <div class="seat">5</div>
                        <div class="seat">6</div>
                        <div class="seat">7</div>
                        <div class="seat">8</div>
                        <div class="seat">9</div>
                        <div class="seat">10</div>
                    </div>
            
                    <div class="row">
                        <span class="row-label">D</span>
                        <div class="seat">1</div>
                        <div class="seat sold">2</div>
                        <div class="seat">3</div>
                        <div class="seat">4</div>
                        <div class="seat">5</div>
                        <div class="seat">6</div>
                        <div class="seat sold">7</div>
                        <div class="seat">8</div>
                        <div class="seat">9</div>
                        <div class="seat">10</div>
                    </div>
            
                    <div class="row">
                        <span class="row-label">E</span>
                        <div class="seat">1</div>
                        <div class="seat">2</div>
                        <div class="seat">3</div>
                        <div class="seat">4</div>
                        <div class="seat">5</div>
                        <div class="seat">6</div>
                        <div class="seat">7</div>
                        <div class="seat">8</div>
                        <div class="seat">9</div>
                        <div class="seat">10</div>
                    </div>
            
                    <div class="row">
                        <span class="row-label">F</span>
                        <div class="seat">1</div>
                        <div class="seat">2</div>
                        <div class="seat">3</div>
                        <div class="seat">4</div>
                        <div class="seat">5</div>
                        <div class="seat">6</div>
                        <div class="seat sold">7</div>
                        <div class="seat">8</div>
                        <div class="seat">9</div>
                        <div class="seat">10</div>
                    </div>

                    <div class="row">
                        <span class="row-label">G</span>
                        <div class="seat">1</div>
                        <div class="seat">2</div>
                        <div class="seat sold">3</div>
                        <div class="seat">4</div>
                        <div class="seat disabled">5</div>
                        <div class="seat sold">6</div>
                        <div class="seat">7</div>
                        <div class="seat">8</div>
                        <div class="seat">9</div>
                        <div class="seat">10</div>
                    </div>

                    <div class="row">
                        <span class="row-label">H</span>
                        <div class="seat">1</div>
                        <div class="seat">2</div>
                        <div class="seat sold">3</div>
                        <div class="seat">4</div>
                        <div class="seat">5</div>
                        <div class="seat">6</div>
                        <div class="seat">7</div>
                        <div class="seat">8</div>
                        <div class="seat">9</div>
                        <div class="seat">10</div>
                    </div>

                    <div class="row">
                        <span class="row-label">I</span>
                        <div class="seat">1</div>
                        <div class="seat">2</div>
                        <div class="seat">3</div>
                        <div class="seat">4</div>
                        <div class="seat">5</div>
                        <div class="seat">6</div>
                        <div class="seat">7</div>
                        <div class="seat">8</div>
                        <div class="seat">9</div>
                        <div class="seat">10</div>
                    </div>

                    <div class="row">
                        <span class="row-label">J</span>
                        <div class="seat">1</div>
                        <div class="seat">2</div>
                        <div class="seat sold">3</div>
                        <div class="seat">4</div>
                        <div class="seat">5</div>
                        <div class="seat sold">6</div>
                        <div class="seat">7</div>
                        <div class="seat">8</div>
                        <div class="seat">9</div>
                        <div class="seat">10</div>
                    </div>
            
                </div>
            </div>

            <div class="steps-footer">
                <p class="footer-text">*Se realizará un cargo por servicio de $0.50 en cada boleto dentro de la orden.</p>
                <p class="total-text">Total (IVA incluido):</p>
                <a href="./badboysuser.php" id="continue-link">
                <button id="continue-btn" class="continue-btn"><strong>CONTINUAR</strong></button>
                </a>
            </div>
        </div>
    </div>

    <style>
        nav ul li a {
        color: #228b22;
        }

        .book .left .cont h6 {
        color: #228b22;
        }

        .step-content p {
        color: #228b22;
        }

        .seat.sold {
        background-color: #228b22;
        }

        .book .left img {
        width: 182pt;
        height: 290pt;
        }
    </style>

    <script>
        const selectedDateData = JSON.parse(localStorage.getItem('selectedDateData'));
        const selectedTime = localStorage.getItem('selectedTime');

        if (selectedDateData && selectedTime) {
            const dateTimeElement = document.getElementById('date-time');
            dateTimeElement.textContent = `${selectedDateData.day} ${selectedDateData.date} ${selectedDateData.month}, ${selectedTime}`;
        }

    </script>

<script src="seats.js"></script>

</body>
</html>
