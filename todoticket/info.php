<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Conciertos</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="info.css" rel="stylesheet">
    <script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
    <body>

        <div class="container">
            
            <div class="slide">
                
                <div class="item" style="background-image: url(https://pbs.twimg.com/media/GFxB7XYX0AAd9M9.jpg);">
                    <div class="content">
                        <div class="name1">MORAT</div>
                        <div class="des2">
                            <br>
                            26 de octubre 2024
                            <br>8:30PM
                            <br>
                            Complejo Estadio Cuscatlán.
                        </div>
                        <button><i class="fa-solid fa-tablet-button"><a href="compra-boleto-morat.php">COMPRAR</a></i></button>
                    </div>
                </div>
                <div class="item" style="background-image: url(https://movistararena.co/wp-content/uploads/2022/09/tiago-pzk-16-scaled.jpg);">
                    <div class="content">
                        <div class="name1">TIAGO PZK</div>
                        <div class="des1">
                            <br><br>GOTTI A TOUR
                            <br>
                            14 de septiembre 2024
                            <br>
                            8:30PM
                            <br>
                            Complejo Estadio Cuscatlán.
                        </div>
                        <button><i class="fa-solid fa-tablet-button"><a href="pjk.php">COMPRAR</a></i></button>
                    </div>
                </div>
                <div class="item" style="background-image: url(https://images.bubbleup.com/vipnation/1-default/2-vipnationcom/static_vip_1280x1280_youngmiko_2024_national_1714430994.jpg);">
                    <div class="content">
                        <div class="name1">YOUNG MIKO</div>
                        <div class="des1"><br><br>4 de octubre de 2024
                            <br>8:30PM
                            <br>Completo Estadio Cuscatlán</div>
                        <button><i class="fa-solid fa-tablet-button"><a href="MIKO.php">COMPRAR</a></i></button>
                    </div>
                </div>
                <div class="item" style="background-image: url(https://www.stnj.org/assets/img/24_10_20_gilberto1_1440x720-b69b663c07.jpg);">
                    <div class="content">
                        <div class="name">GILBERTO SANTA ROSA</div>
                        <div class="des"><br>
                        <br>11 de octubre de 2024
                        <br>8:30PM
                        <br>Complejo Estadio Cuscatlán.
                    </div>
                        <button><i class="fa-solid fa-tablet-button"><a href="Gui.php">COMPRAR</a></i></button>
                    </div>
                </div>
                <div class="item" style="background-image: url(https://okmediamarketing.com/wp-content/uploads/2024/02/Web-2-1.png);">
                    <div class="content">
                        <div class="name1">AVENTURA</div>
                        <div class="des1"><br>
                        <br>CERRANDO CICLOS
                        <br>9 de noviembre 2024
                        <br>8:30PM
                        <br>ESTADIO "MAGICO" GONZALEZ.
                    </div>
                        <button><i class="fa-solid fa-tablet-button"><a href="AVENTURA.php">COMPRAR</a></i></button>
                    </div>
                </div>
                <div class="item" style="background-image: url(https://www.noticiany.com/wp-content/uploads/2023/12/maria_becerra-e1704035129686.jpg);">
                    <div class="content">
                        <div class="name1">MARIA BECERRA</div>
                        <div class="des1"><br><br>SALAMANCA EVENTOS Y EXPERIENCIAS
                        <br>19 de septiembre 2024
                        <br>8:30PM
                        <br>Estadio Cuscatlán.
                        
                    </div>
                        <button><i class="fa-solid fa-tablet-button"><a href="MARIA.php">COMPRAR</a></i></button>
                    </div>
                </div>
                <div class="item" style="background-image: url(https://img.freepik.com/free-vector/stage-spot-lights-rays-glowing-background_1017-31524.jpg?t=st=1722639634~exp=1722643234~hmac=1bd1e17b5bbad4d1c52dfdf284f75dd36917209b552e1d0ec12fd5744b593208&w=740);">
                    <div class="content">
                        <div class="name1">TODO TICKET</div>
                        <div class="des1">Conciertos solo en el Estadio Cuscatlán.</div>
                        <button><i class="fa-solid fa-house"><a href="pag_principal.php">Inicio</a></i></button>
                    </div>
                </div>
                <div class="item" style="background-image: url(https://lacajadmusicatv.com/wp-content/uploads/2024/05/Portada-Album-GARCIA--1068x1068.jpg);">
                        <div class="content">
                            <div class="name">KANY GARCIA</div>
                            <div class="des"><br><br>TOUR 2024
                            <br>6 de diciembre 2024
                            <br>8:30PM
                            <br>COMPLEJO ESTADIO CUSCATLAN
                        </div>
                            <button><i class="fa-solid fa-tablet-button"><a href="compra-boletosGarcia.php">Comprar</a></i></button>
                        </div>
                </div>
            </div>
                <div class="button">
                    <button class="prev"><i class="fa-solid fa-arrow-left-long"></i></button>
                    <button class="next"><i class="fa-solid fa-arrow-right-long"></i></button>
                </div>
        </div>
        <script src="d.js"></script>
    </body>
</html>

