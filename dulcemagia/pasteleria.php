<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DULCE MAGIA | Pasteleria</title>
    <link rel="stylesheet" href="pasteleria.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>

    <a href="https://api.whatsapp.com/send?phone=50375873910&text=Hola,%20queria%20hacer%20una%20orden..." target="_blank" class="float">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    <header class="header">

        <div class="menu container">
            </a> <img src="images/logosinfondo.png" id="img" alt=""> <!--Logo de la pasteleria-->
            <input type="checkbox" id="menu">
            <label for="menu">
                <img src="menu.png" alt="menu" class="menu-icono">  
            </label>
            <nav class="navbar">
                <ul>
                    <li><a href="#pasteles">Pasteles</a></li>
                    <li><a href="#servicios">Pan dulces</a></li>
                    <li><a href="#productos">Productos</a></li>
                    <li><a href="#sucursales">Sucursales</a></li>
                    <li><a href="index.php">Mensaje</a></li>
                </ul>
            </nav>
        </div>
        
        <div class="header-content container">
            <h1>Dulce Magia</h1>
            <p>
                Bienvenidos a la pasteleria Dulce Magia
                <br>
                <br>

                Nuestra misión es deleitar a nuestros clientes con productos de 
                <br>
                pastelería de alta calidad, elaborados con ingredientes frescos y naturales.
            </p>
        </div>
    </header>

    <section class="pasteleria">
        
        <img class="pasteleria-img" src="images/nueva2-removebg-preview.png" alt="Imagen de fondo">
        
        <div class="pasteleria-content container">

            <a name="pasteles"></a>
        
            <h2>Pasteles</h2>
            <p class="txt-p">Los pasteles de chocolate son un tipo de postre hecho principalmente con cacao o chocolate. Se caracterizan por su sabor rico y dulce, y su textura puede variar desde esponjosa hasta densa y húmeda, dependiendo de la receta. Estos pasteles a menudo se decoran con glaseados de chocolate, cremas, frutas o nueces, y se sirven en diversas ocasiones, desde celebraciones como cumpleaños y bodas hasta reuniones casuales.</p>
            
            <div class="pasteleria-group">
                
                <div class="pasteleria-1">
                    <img src="images/cake1.png" alt="Imagen1"> 
                    <h3>Pastel Cream</h3>
                    <p>
                        Este pastel está hecho con capas de esponjoso bizcocho de chocolate y relleno de crema de chocolate.
                    </p>
                </div>
                
                <div class="pasteleria-1">
                    <img src="images/cake2.png" alt="Imagen2">
                    <h3>Pastel Casual Chocalate</h3>
                    <p>
                        Un pastel clásico que se elabora con una base de bizcocho de chocolate. Puede tener una textura esponjosa.
                    </p>
                </div>
                
                <div class="pasteleria-1">
                    <img src="images/cake3.png" alt="Imagen3">
                    <h3>Pastel de Fresas</h3>
                    <p>
                        Este pastel combina la riqueza del chocolate con la frescura de las fresas. Suele tener capas de bizcocho de chocolate.
                    </p>
                </div>
            
            </div>
            
            <a href="tienda.php" class="btn-1">Más</a>
        
        </div>
    
    </section>
    
    <a name="servicios"></a>

    <main class="services">
        
        <div class="services-content container">
            <h2>Pan dulces</h2>
            
            <div class="services-group">
                
                <div class="services-1">
                    <img src="images/alfajor.jpg"e alt="Imagen de servicios 1">
                    <h3>Alfajor</h3>
                </div>
                
                <div class="services-1">
                    <img src="images/muffin.jpg" alt="Imagen de servicios 2">
                    <h3>Muffin de banano</h3>
                </div>
                
                <div class="services-1">
                    <img src="images/torta.jpg" alt="Imagen de servicios 3">
                    <h3>Torta de limón</h3>
                </div>
            
            </div>
            <p>
                Nuestros pan dulces son una variedad, desde los más dulces hasta los mas salados, el pan dulce que horneamos esta hecho 100% por nuestros reposteros profesionales, con un gran cuidado de por medio.
            </p>
            <a href="pandulces.php" class="btn-1">Más</a>
        </div>
    </main>

    <section class="general">
        
        <a name="productos"></a>

        <div class="general-1">
            <h2>Pastel de frutas</h2>
            <p>
                Tambien tenemos pasteles de frutas naturales, los cuales pasan por un proceso implementado por nuestro mejor chef de reposteria.
            </p>
            <a href="tienda.php" class="btn-1">Pasteles</a>
        </div>
        
        <div class="general-2"></div>
    </section>

    <section class="general">
        
        <div class="general-3"></div>
        
        <div class="general-1">
            <h2>Biscocho de jaleas</h2>
            <p>
                El biscocho de jalea es un pan dulce excelente, perfecto para una tarde de cáfe, este biscocho tiene su color natural debido a la jalea que se le añade.
            </p>
            <a href="pandulces.php" class="btn-1">Pan dulces</a>
        
        </div>
    
    </section>

    <section class="blog container">
        <a name="sucursales"></a>
        <h2>Sucursales</h2>
        <p>Tenemos diversas sucursales al rededor de Usulutan, lugares como:</p>

        <div class="blog-content">
            <div class="blog-1">
                <img src="images/sucursal1.jpg" alt="imagen de blog 1">
                <h3>Parque central Usulutan</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eos sequi, voluptatem temporibus voluptate tempora libero recusandae consequuntur tenetur enim rerum ratione id cupiditate? Odio consequuntur animi iusto tempora placeat sapiente!</p>
            </div>
            <div class="blog-1">
                <img src="images/nueva.jpg" alt="imagen de blog 2">
                <h3>Plaza mundo</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eos sequi, voluptatem temporibus voluptate tempora libero recusandae consequuntur tenetur enim rerum ratione id cupiditate? Odio consequuntur animi iusto tempora placeat sapiente!</p>
            </div>
            <div class="blog-1">
                <img src="images/galerias.jpg" alt="imagen de blog 3">
                <h3>Galerias</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eos sequi, voluptatem temporibus voluptate tempora libero recusandae consequuntur tenetur enim rerum ratione id cupiditate? Odio consequuntur animi iusto tempora placeat sapiente!</p>
            </div>
        </div>
        <a href="https://maps.app.goo.gl/m1twPr1ULvQnUuz57" target="_blank" class="btn-1">Google maps</a>
    </section>

    <footer class="footer">
        <div class="footer-content container">
            <div class="link">
                <h2>Comprar</h2>
                <ul>
                    <li><a href="#">Postres</a></li>
                    <li><a href="#">Cakes</a></li>
                    <li><a href="#">Bocadillos salados</a></li>
                    <li><a href="#">Pan dulce</a></li>
                    <li><a href="#">Cakes personalizados</a></li>
                </ul>
            </div>
            <div class="link">
                <h2>Información</h2>
                <ul>
                    <li><a href="#">Politicas de uso</a></li>
                    <li><a href="#">Politicas de privacidad</a></li>
                    <li><a href="#">Politicas de devoluciones</a></li>
                    <li><a href="#">Contáctenos</a></li>
                </ul>
            </div>
            <div class="link">
                <h2>Contacto</h2>
                <ul>
                    <li><a href="#">Cl. La Reforma # 225, Col. San Benito, S.S.</a></li>
                    <li><a href="#">+503 2510-4600</a></li>
                    <li><a href="#">dulcemagiapedidos@gmail.com</a></li>
                    <li><a href="#">Lun - Sab 7am/6pm. Dom 8am/4pm</a></li>
                </ul>
            </div>
            </div>
        </div>
            
        <div class="footer-content container">
            <div class="link">
                <h2>Página con fines educativos</h2>
        </div>
        </div>
    </footer>
</body>
</html>