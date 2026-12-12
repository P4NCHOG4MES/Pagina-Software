<!DOCTYPE html>
<!-- saved from url=(0066)file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html -->
<html lang="en"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./Document_files/style.css">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>

    <header class="header">
        <div class="menu container">
            <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="logo">logo</a>
            <input type="checkbox" id="menu">
            <label for="menu">
                <img src="./Document_files/menu.png" class="menu-icono" alt="menu">
            </label>
            <nav class="navbar">
                <ul>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">Inicio</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#"> Servicios</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#"> Productos</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#"> Contacto</a></li>  
                </ul>
            </nav>
            <div>
                <ul>
                    <li class="submenu">
                        <img id="img-carrito" src="./Document_files/car.svg" alt="car">
                        <div id="carrito">
                            <table id="lista-carrito">
                                <thead>
                                    <tr>
                                        <th>Imagen</th>
                                        <th>Nombre</th>
                                        <th>Precio</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                            <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" id="vaciar-carrito">vaciar carrito</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="head-content container">
            <div class="header-txt">
                <span>Bienvenidos a nuestra tienfa</span>
                <h1>Ofertas Especiales</h1>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                    Possimus velit, harum quo suscipit cum eum dolorem sunt 
                    ipsum accusantium neque rerum fugit quisquam, repudiandae 
                    dolorum debitis quod adipisci! Nihil, molestias.
                </p>
                <div class="butons">
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="btn-1">informacion</a>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="btn-1">leer mas</a>
                </div>
            </div>
            <div class="header-img">
                <img src="./Document_files/bag1.png.jpeg" alt="">
            </div>
        </div>

    </header>

    <section class="Ofertas container">
        <div class="ofert-1 b1">
            <div class="ofert-txt">
                <h3>Lorem ipsum dolor sit amet</h3>
                <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">leer mas</a>
            </div>
            <div class="ofert-img">
                <img src="./Document_files/S1.1.PNG.jpeg" alt="">
            </div>
        </div>
        <div class="ofert-1 b2">
            <div class="ofert-txt">
                <h3>Lorem ipsum dolor sit amet</h3>
                <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">leer mas</a>
            </div>
            <div class="ofert-img">
                <img src="./Document_files/Ban1.png.jpeg" alt="">
            </div>
        </div>
        <div class="ofert-1 b3">
            <div class="ofert-txt">
                <h3>Lorem ipsum dolor sit amet</h3>
                <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">leer mas</a>
            </div>
            <div class="ofert-img">
                <img src="./Document_files/s.3.png.jpeg" alt="">
            </div>
        </div>
    </section>

    <main class="products container">

        <h2>Productos</h2>

        <div class="box-container" id="lista-1">

            <iv class="box">
                <img src="./Document_files/pr1.pgn.jpg" alt="">
                <div class="product-txt">
                    <h3>Martillo Stanley</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$10</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
             </iv></div>
             <iv class="box">
                <img src="./Document_files/pr2.png" alt="">
                <div class="product-txt">
                    <h3>Pala truper</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$15</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
             
             <iv class="box">
                <img src="./Document_files/pr3.png" alt="">
                <div class="product-txt">
                    <h3>Taladro delwalt</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$20</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
            
            <iv class="box">
                <img src="./Document_files/pr4.png" alt="">
                <div class="product-txt">
                    <h3>Pulidora Makita</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$120</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
            
            <iv class="box">
                <img src="./Document_files/pr5.png" alt="">
                <div class="product-txt">
                    <h3>Almagana truper</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$20</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
            
            <iv class="box">
                <img src="./Document_files/pr6.png" alt="">
                <div class="product-txt">
                    <h3>Piocha truper</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$10</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
            
            <iv class="box">
                <img src="./Document_files/pr7.png" alt="">
                <div class="product-txt">
                    <h3>Pala duple truper</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$20</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
            
            <iv class="box">
                <img src="./Document_files/pr8.png" alt="">
                <div class="product-txt">
                    <h3>Sincel truper</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$20</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
            
            <iv class="box">
                <img src="./Document_files/pr9.png" alt="">
                <div class="product-txt">
                    <h3>Soldador</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$20</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
            
            <iv class="box">
                <img src="./Document_files/pr10.png" alt="">
                <div class="product-txt">
                    <h3>Conpresor de aire Total</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$20</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
            
            <iv class="box">
                <img src="./Document_files/pr11.png" alt="">
                <div class="product-txt">
                    <h3>Rotamartillo Total</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$20</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
            
            <iv class="box">
                <img src="./Document_files/pr12.png" alt="">
                <div class="product-txt">
                    <h3>Alicate</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$20</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
            
            <iv class="box">
                <img src="./Document_files/pr13.png" alt="">
                <div class="product-txt">
                    <h3>Cinta Metrica Total</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$20</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
            
            <iv class="box">
                <img src="./Document_files/pr14.png" alt="">
                <div class="product-txt">
                    <h3>Plomada Clasica</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$20</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                        Agregar al carrito
                    </a>
                </div>
            
            <iv class="box">
                <img src="./Document_files/pr15.png" alt="">
                <div class="product-txt">
                    <h3>Nivel Stanley</h3>
                    <p>calidad premium</p>
                    <p class="Precio">$20</p>
                    <a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#" class="agregar-carrito btn-3" data-="1">
                          Agregar al carrito
                    </a>
                </div>
            

         


    
    </iv></iv></iv></iv></iv></iv></iv></iv></iv></iv></iv></iv></iv></iv></main>

        <h2> Productos</h2>
    
        <div class="box-container" id="lista-1">
        </div>

        <div class="btn-2" id="load-more">Cargar mas</div>
    

    <section class="testimonial container">
        <samp>Testimoniales</samp>
        <h2>Que Opinan Nuestros Clientes</h2>
        <div class="testimonial-content">
            <div class="testimonial-1">
                <p>
                     Lorem ipsum dolor sit amet consectetur adipisicing elit.
                     Eaque officia consectetur id dignissimos adipisci a, inventore sint totam obcaecati.
                     Sed corporis similique natus minima temporibus blanditiis error, facilis nihil aliquid!
                </p>
                <img src="./Document_files/starts.png" alt="">
                <h4>Lorem ipsum</h4>
            <div>
            <div class="testimonial-1">
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                    Eaque officia consectetur id dignissimos adipisci a, inventore sint totam obcaecati.
                    Sed corporis similique natus minima temporibus blanditiis error, facilis nihil aliquid!
                </p>
                <img src="./Document_files/starts.png" alt="">
                <h4>Lorem ipsum</h4>
            <div>
        </div>
    </div></div></div></div></section>

    <footer class="footer">
        <div class="footer-content container">
            <div class="link">
                <h3>lorem</h3>
                <ul>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                </ul>
            </div>
            <div class="link">
                <h3>lorem</h3>
                <ul>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                </ul>
            </div>
            <div class="link">
                <h3>lorem</h3>
                <ul>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                </ul>
            </div>
            <div class="link">
                <h3>lorem</h3>
                <ul>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                    <li><a href="file:///C:/Users/MINEDUCYT/Downloads/Ferreteria%20vidri/index.html#">lorem</a></li>
                </ul>
            </div>
        </div>
    </footer>


    

    <script src="./Document_files/script.js.descarga"></script>

</body></html>