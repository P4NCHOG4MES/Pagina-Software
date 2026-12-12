<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BARBERIA</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  
    <link rel="stylesheet" href="css/style.css">

<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>


<header>

    <section class="flex">

        <input type="checkbox" name="" id="toggler">
        <label for="toggler" class="fas fa-bars"></label>

        <a href="#" class="logo"><span>BARBERIA</span></a>

        <nav class="navbar">
            <a href="#home">Inicio</a>
            <a href="#about">Sobre nosotros</a>
            <a href="#products">Estilistas</a>
            <a href="#review">Reseña</a>
            <a href="login.php">Agenda tu cita</a>
        </nav>


    </section>

</header>



<div class="home-container">

    <section class="home" id="home">

        <div class="content">
            <h3>THE BEST SHAVE</h3>
            <span>Lo mejor en nosotros</span>
            <p>¡BIENVENIDOS! A LA PAGINA OFICIAL DE LA BARBERIA THE BEST SHAVE, AQUI PUEDES SABER SOBRE NOSOTROS Y CONSEGUIR TUS PRODUCTOS FAVORITOS.</p>
            
        </div>
        
    </section>

</div>


<section class="about" id="about">

    <h1 class="heading"> <span> SOBRE NOSOTROS </span> </h1>

    <div class="row">

        <div class="video-container">
            <video src="images/video2.mp4" loop autoplay muted></video>
            
        </div>

        <div class="content">
            <h3>¿QUIENES SOMOS?</h3>
            <p>THE BEST SHAVE, somos una barbería nacida en El Salvador(Usulután), situada en 1 calle oriente edificio #3 barrio el Calvario, Usulután, .</p>
            <p>Su premisa es la de transmitir a sus clientes la pasión que sienten por su trabajo. Perpetuar la historia de las barberias en cada corte y la esencia del cuidado al cliente que siempre ha caracterizado al barbero.</p>
            <p>Movidos por las sonrisas de sus clientes al salir de THE BEST SHAVE, este intrépido y joven equipo de barberia no deja de reinventarse y crecer.</p>
            <p>Anímate a probar esta experiencia: trato exquisito, profesionalidad, buen gusto y productos de primera calidad. ¡Te aseguramos que no te dejará impasible!</p>
            
        </div>

    </div>

</section>



<div class="icons-container">

    <section class="box-container">
    
        <div class="box">
            <img src="images/icon-2.png" alt="">
            <div class="info">
                <h3>Devoluciones</h3>
                <span>Garantia en tus productos</span>
            </div>
        </div>
    
        <div class="box">
            <img src="images/icon-3.png" alt="">
            <div class="info">
                <h3>Oferta y regalos</h3>
                <span>Obten puntos en cada visita</span>
            </div>
        </div>
    
        <div class="box">
            <img src="images/icon-4.png" alt="">
            <div class="info">
                <h3>Pagos con tarjeta</h3>
                <span>Aceptamos tarjeta de credito y devito</span>
            </div>
        </div>
       
    </section>

</div>

<section class="products" id="products">

    <h1 class="heading"><span>Nuestros Estilistas</span></h1>

    <div class="box-container">

        <div class="box">
            <span class="discount"></span>
            <div class="image">
                <img src="images/estilista1.jpg" alt="">
                
            </div>
            <div class="content">
                <h3>William Hernandez</h3>
                <div class="price"><span>Me caracterizó por hacer bien mi trabajo con dedicación y puntualidad soy una persona seria y Amable. </span> </div>
            </div>
        </div>

        <div class="box">
            <span class="discount"></span>
            <div class="image">
                <img src="images/estilista2.jpg" alt="">
                
            </div>
            <div class="content">
                <h3>Michael Rodriguez</h3>
                <div class="price"><span>Me Caracterizó por ser gentil y amable con los clientes.</span> </div>
            </div>
        </div>

        <div class="box">
            <span class="discount"></span>
            <div class="image">
                <img src="images/estilista3.jpg" alt="">
                
            </div>
            <div class="content">
                <h3>Arturo Juarez</h3>
                <div class="price"><span>Me caracterizó por ser una persona eficaz a la hora de mi trabajo me gusta que los clientes vayan satisfecho con mi trabajo.</span> </div>
            </div>
        </div>

        <div class="box">
            <span class="discount"></span>
            <div class="image">
                <img src="images/estilista 4.jpg" alt="">
                
            </div>
            <div class="content">
                <h3>Carlos Herrera</h3>
                <div class="price"><span>Me caracterizó por ser una persona que le gusta el orden a la hora de trabajar soy una persona seria en mi ámbito de trabajo.</span> </div>
            </div>
        </div>

        <div class="box">
            <span class="discount"></span>
            <div class="image">
                <img src="images/estilista5.jpg" alt="">
                
            </div>
            <div class="content">
                <h3>Nicolas Galitzne</h3>
                <div class="price"><span>Me caracterizó por ser una persona alegre y muy buena en mi trabajo soy uno de los poco con mayor experiencia por lo años que llevo trabajando.</span> </div>
            </div>
        </div>

        <div class="box">
            <span class="discount"></span>
            <div class="image">
                <img src="images/estilista6.jpg" alt="">
                
            </div>
            <div class="content">
                <h3>Oscar Quinteros</h3>
                <div class="price"><span>Me caracterizó por ser la persona con mayor destreza en el apartado de cortes de barba y cejas. Soy hábil con las navajas.</span> </div>
            </div>
        </div>

    </div>

</section>


<section class="review" id="review">

<h1 class="heading">  <span> Reseña De Nuestros Clientes</span> </h1>

<div class="box-container">

    <div class="box">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
        </div>
        <p>Carlos Hernández: En mi opinión the best shave es la mejor barbería por la cálidad de persona y herramientas de trabajo que tiene, nos brindan la mejor atención posible y complacen nuestros gustos, como cliente estoy satisfecho por el buen trabajo que hacen.</p>
        <div class="user">
            <img src="images/pic-1.png" alt="">
            <div class="user-info">
                <h3>Carlos Hernandez</h3>
                <span>Cliente Feliz</span>
            </div>
        </div>
        <span class="fas fa-quote-right"></span>
    </div>

    <div class="box">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
        </div>
        <p>Julia Posada: Como madre estoy muy satisfecha con el trabajo que han brindado a mi hijo los chicos de The best shave, es una excelente peluquería y barbería la recomiendo a todas la personas específicamente a los clientes exigentes que tienen miedo de que arruinen su pelo.</p>
        <div class="user">
        <div class="user">
            <img src="images/pic-2.png" alt="">
            <div class="user-info">
                <h3>Julia posada</h3>
                <span>Cliente feliz</span>
            </div>
        </div>
        <span class="fas fa-quote-right"></span>
    </div>

    

</div>
    
</section>







<section class="footer">

    <div class="box-container">
 
        <div class="box">
            <h3>Redes sociales
            <a href="#">Instagram</a>
            <a href="#">Facebook</a>
            <a href="#">whatsapp</a>
        </div>

        <div class="box">
            <h3>Metodo de pago</h3>
            <img src="images/payment.png" alt="">
        </div>
        
        


    </div>



    <div class="credit"> Creado por <span> Lorena y José </span> | Fines educativos</div>

</section>



















    
</body>
</html>