<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cine Starlight - El Salvador</title>
    <link rel="icon" href="img/20240812_234431[1].ico">
    <link rel="stylesheet" href="cinestarlight.css">
    <link rel="stylesheet" href="lightslider.css">
    <link rel="stylesheet" href="footer.css">
    <script src="JS/JQuery3.3.1.js"></script>
    <script src="JS/lightslider.js"></script>
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>
    <nav>
        <label class="logo"><a href="cinestarlight.php">CINE STARLIGHT®</a></label>
        <ul>
            <li><a class="active" href="cinestarlight.php">PELICULAS</a></li>
            <li><a href="cartelera.php">CARTELERA</a></li>
            <li><a href="#PREVENTAS">‎ ‎ ‎ ‎ ‎ ‎</a></li>
        </ul>
    </nav>
    
    <section id="main">
        <h1 class="showcase-heading">Cartelera Semanal</h1>
        <br>
        <ul id="autoWidth" class="cs-hidden">
            <li class="item-a">
                <a href="mivillanofav4\mivillanofav4.php" class="link-image">
                <div class="showcase-box">
                    <img src="images/10.jpeg" alt="Película 1">
                    <div class="overlay">
                        <div class="movie-title">MI VILLANO FAVORITO 4</div>
                        <span class="function">2D-3D TRADICIONAL</span>
                        <span class="details">95 min | A</span>
                    </div>
                </div>
                </a>
            </li>

            <li class="item-b">
                <div class="showcase-box">
                    <a href="intensamente2\intensamente2.php" class="link-image">
                    <img src="images/14.jpeg" alt="Película2">
                    <div class="overlay">
                        <div class="movie-title">INTENSAMENTE 2</div>
                        <span class="function">2D TRADICIONAL</span>
                        <span class="details">100 min | A</span>
                    </div>
                </div>
                </a>
            </li>

            <li class="item-c"> 
                <div class="showcase-box">
                    <a href="lugarensilenciodia1\lugarensilencio.php" class="link-image">
                    <img src="images/12.jpeg" alt="Película 3">
                    <div class="overlay">
                        <div class="movie-title">LUGAR EN SILENCIO DIA 1</div>
                        <span class="function">2D TRADICIONAL</span>
                        <span class="details">100 min | B</span>  
                    </div>
                </div>
            </li>

            <li class="item-d">
                <div class="showcase-box"> 
                    <a href="tornados\tornados.php" class="link-image">
                    <img src="images/13.jpeg" alt="Película 4">
                    <div class="overlay">
                        <div class="movie-title">TORNADOS</div>
                        <span class="function">2D TRADICIONAL</span>
                        <span class="details">120 min | B</span>
                    </div>
                </div>
            </li>

            <li class="item-e">
                <div class="showcase-box">
                    <a href="badboys\badboys.php" class="link-image">
                    <img src="images/11.jpeg" alt="Película 5">
                    <div class="overlay">
                        <div class="movie-title">BAD BOYS HASTA LA MUERTE</div>
                        <span class="function">2D TRADICIONAL</span>
                        <span class="details">115 min | B</span>
                    </div>
                </div>
            </li>
        </ul>
    </section>

    <section id="latest">
        <h2 class="latest-heading"></h2>
        <ul id="autoWidth2" class="cs-hidden">
            <li class="item-a">
                <div class="latest-box">
                    <div class="latest-b-img">
                       <a href="deadpool/deadpool.php"> <img src="files/040.jpeg" alt="Deadpool y Wolverine"> </a>
                    </div>
                    <div class="latest-b-text">
                        <strong>Deadpool y Wolverine</strong>
                        <p>C 130 min</p>
                    </div>
                </div>
            </li>

            <li class="item-b">
                <div class="latest-box">
                    <div class="latest-b-img">
                        <img src="files/010.jpeg" alt="Born Pink">
                    </div>
                    <div class="latest-b-text">
                        <strong>Born Pink</strong>
                        <p>B 93 min</p>
                    </div>
                </div>
            </li>

            <li class="item-c">
                <div class="latest-box">
                    <div class="latest-b-img">
                        <img src="files/030.jpeg" alt="El Megaciclón">
                    </div>
                    <div class="latest-b-text">
                        <strong>El Megaciclón</strong>
                        <p>B 76 min</p>
                    </div>
                </div>
            </li>

            <li class="item-d">
                <div class="latest-box">
                    <div class="latest-b-img">
                        <img src="files/020.jpeg" alt="Pacto Satanico">
                    </div>
                    <div class="latest-b-text">
                        <strong>Pacto Satanico</strong>
                        <p>D 105 min</p>
                    </div>
                </div>
            </li>

            <li class="item-e">
                <div class="latest-box">
                    <div class="latest-b-img">
                        <img src="files/050.jpeg" alt="Alien Romulus">
                    </div>
                    <div class="latest-b-text">
                        <strong>Alien Romulus</strong>
                        <p>D 120 min</p>
                    </div>
                </div>
            </li>

            <li class="item-f">
                <div class="latest-box">
                    <div class="latest-b-img">
                        <img src="files/060.jpeg" alt="Coraline 15 Aniversario">
                    </div>
                    <div class="latest-b-text">
                        <strong>Coraline 15 Aniversario</strong>
                        <p>B 100 min</p>
                    </div>
                </div>
            </li>
        </ul>
    </section>

    <div class="footer">
    <div class="container">
        <div class="footer-top">
            <img src="img/20240813_213701.png" alt="Cine Starlight Logo"> 
            <div class="footer-links">
                <div class="column">
                    <div><strong>Programación</strong></div>
                    <hr class="footer-divider">
                    <ul class="col-links">
                        <li><a href="cartelera.php">Cartelera</a></li>
                        <li><a href="#">Próximamente</a></li>
                        <li><a href="#">Preventa</a></li>
                    </ul>
                </div>
                <div class="column">
                    <div><strong>Sobre Cinestarlight</strong></div>
                    <hr class="footer-divider">
                    <ul class="col-links">
                        <li><a href="#">Quienes somos</a></li>
                        <li><a href="#">Formatos y salas</a></li>
                        <li><a href="#">Términos y condiciones</a></li>
                    </ul>
                </div>
                <div class="column">
                    <div><strong>Legales</strong></div>
                    <hr class="footer-divider">
                    <ul class="col-links">
                        <li><a href="#">Ventas empresariales</a></li>
                        <li><a href="#">Aviso de privacidad</a></li>
                        <li><a href="#">Publicidad</a></li>
                    </ul>
                </div>
                <div class="column">
                    <div><strong>Contáctenos</strong></div>
                    <hr class="footer-divider">
                    <ul class="col-links">
                        <li><a href="#">Escríbenos</a></li>
                        <li><a href="#">Trabaja con nosotros</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .item-c .showcase-box img {
    width: 101.4%;
    }

    .item-d .showcase-box img {
    width: 101.4%;
    }

    .item-e .showcase-box img {
    width: 101.4%;
    }
</style>

    <script>
        $(document).ready(function() {
            $('#autoWidth,#autoWidth2').lightSlider({
                autoWidth: true,
                loop: true,
                onSliderLoad: function() {
                    $('#autoWidth,#autoWidth2').removeClass('cs-hidden');
                }
            });
        });
    </script>
</body>
</html>