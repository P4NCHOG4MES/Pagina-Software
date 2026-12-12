<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="diforno logotip.ico">
    <link rel="stylesheet" href="diforno23.css">
    <script src="./Diforno.js" defer></script>
    <title>Di`forno</title>

    <!--Fuentes para texto-->
    <link rel="preconnect" href="htttps://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>

</head>
<body>
   <!-- Seccion de cabeza-->
   <!--Defino las secciones de la pagina en botones-->
   <header>
    <a href="#" class="logo"><img src="wwww-removebg-preview.png" alt="logo"></a> 
    
    <ul class="navbar">
        <li><a href="#home">Inicio</a></li>
        <li><a href="#about">Acerca de</a></li>
        <li><a href="#menu">Menú</a></li>
        <li><a href="#contact">Contacto</a></li>
    </ul>

            <div class="shopping">
        <div class=" bx bx-menu" id="menu-icon"></div>
   </header>

   <!--Seccion de botones-->
   <section class="home" id="home">
    <div class="home-text">
        <h1><span>Bienvenido</span>  a<br>Di forno</h1>
        <p>
            En Di forno contamos con diferentes tipos de ingredientes para el difente tipo de paladar, pizza al horno de leña.
        </p>

        <a href="index2.php" class="btn">Reservar</a>
    </div>
    <div class="home-img">
        <img src="pizzafoto.png" alt="home">
    </div>
   </section>

   <!--seccion de contenedor-->

   <section class="container">
    <div class="main-text">
        <h2>Ingredientes</h2>
        <p>WOOD-FIRED PIZZA</p>
    </div>

    <!--contenedor para los ingredientes-->
    <div class="container-box"> 
        <div class="c-mainbox"> 
            <div class="container-img">
                <img src="masa pizza.jpg" alt="box1">
            </div>
            <div class="container-text">
                <p>Masa delgada</p>
            </div>
         </div>
         <div class="c-mainbox"> 
            <div class="container-img">
                <img src="tomate.jpg" alt="box2">
            </div>
            <div class="container-text">
                <p>Tomates</p>
            </div>
         </div>  <div class="c-mainbox"> 
            <div class="container-img">
                <img src="queso pizza.jpg" alt="box3">
            </div>
            <div class="container-text">
                <p>Quesos Muenster y Mosarella</p>
            </div>
         </div> 
          <div class="c-mainbox"> 
            <div class="container-img">
                <img src="peperroni.jpg" alt="box4">
            </div>
            <div class="container-text">
                <p>Pepperoni</p>
            </div>
            </div>
            <div class="c-mainbox"> 
            <div class="container-img">
                <img src="jalapeno.jpg" alt="box5">
            </div>
            <div class="container-text">
                <p>Jalapeño</p>
        </div>
    </div>
    <div class="c-mainbox"> 
            <div class="container-img">
                <img src="ajo.jpg" alt="box6">
            </div>
            <div class="container-text">
                <p>Ajo</p>
            </div>
            </div>
            <div class="c-mainbox"> 
            <div class="container-img">
                <img src="champinones.jpg" alt="box7">
            </div>
            <div class="container-text">
                <p>champinones</p>
           </div>
           </div>
   </section>
   
   <!--Boton Acerca de-->
 <section class="about" id="about">
     <div class="about-img">
        <img src="Imagen Acerca de .png" alt="about-img">
          <div class="about-text">
            <h2>Pizza deliciosa <br> Para un buen humor.</h2>
            <p>Nuestras pizzas con el aroma al horno de leña son las mejores de todo Usulután visitanos. <br> Referencia, 3 cuadras al norte de la iglesia el calvario y a la par del nuevo Alfa Gym.
            </p>
            <a href="index2.php" class="btn">Reservar</a>
          </div>
     </div>
   </section>
  
   <!--seccion de menu-->

   <section class="menu" id="menu">
    <div class="main-text">
        <h2>Platillos más populares.</h2>
        <p>Hemos seleccionado para ti, las más exquisitas pizzas del mundo (Puedes pedir a través de pedidos ya).</p>
    </div>
    <div class="menu-content"> 
        <div class="row">
            <img src="margarita.png" alt="main-product1">
            <div class="menu-text"> 
                <div class="menu-left">
                    <h4>Margarita</h4>
                </div>
                <div class="menu-right">
                    <h5>$6.50</h5>
                </div>
             </div>
             <p>Margarita una de nuestras especialidades peperoni, masa clasica y mesclas de quesos.</p> 
         <div class="star">
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>


         </div>
        </div>

        <div class="row">
            <img src="Trattoria.png" alt="main-product2">
            <div class="menu-text"> 
                <div class="menu-left">
                    <h4>Trattoria </h4>
                </div>
                <div class="menu-right">
                    <h5>$6.75</h5>
                </div>
             </div>
             <p>Trattorria una de nuestras especialidades, salsa de queso, masa delgada, mezclas de queso y cubitos de pollo.
             </p> 
         <div class="star">
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>


         </div>
        </div>

        <div class="row">
            <img src="jalapeño.png" alt="main-product3">
            <div class="menu-text"> 
                <div class="menu-left">
                    <h4>Mexicana</h4>
                </div>
                <div class="menu-right">
                    <h5>$6.50</h5>
                </div>
             </div>
             <p>Mexicana pizza con jalapeños y salsa de jalapeños digna de valientes.
             </p> 
         <div class="star">
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>


         </div>
        </div>

        <div class="row">
            <img src="carnosa.png" alt="main-product4">
            <div class="menu-text"> 
                <div class="menu-left">
                    <h4>Carnosa </h4>
                </div>
                <div class="menu-right">
                    <h5>$7.50</h5>
                </div>
             </div>
             <p>Carnosa para los amantes de la carne.
             </p> 
         <div class="star">
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>


         </div>
        </div>

        <div class="row">
            <img src="Captura de pantalla 2023-08-29 093804.png" alt="main-product5">
            <div class="menu-text"> 
                <div class="menu-left">
                    <h4>Cuatro estaciones</h4>
                </div>
                <div class="menu-right">
                    <h5>$8.50</h5>
                </div>
             </div>
             <p>Un poco de todo puedes elegirla a tu gusto.
             </p> 
         <div class="star">
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
         </div>
        </div>

        <div class="row">
            <img src="Captura de pantalla 2023-08-29 094325.png" alt="main-product6">
            <div class="menu-text"> 
                <div class="menu-left">
                    <h4>Bruschetas</h4>
                </div>
                <div class="menu-right">
                    <h5>$4.50</h5>
                </div>
             </div>
             <p>Bruschetas una perfecta entrada.
             </p> 
         <div class="star">
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
         </div>
        </div>

        <div class="row">
            <img src="pasta.png" alt="main-product7">
            <div class="menu-text"> 
                <div class="menu-left">
                    <h4>Fusilli Boloñesa</h4>
                </div>
                <div class="menu-right">
                    <h5>$7.50</h5>
                </div>
             </div>
             <p>Fusilli Boloñesa para los amantes de las pastas.
             </p> 
         <div class="star">
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
            <a href="#"><i class="bx bxs-star"></i></a>
         </div>
        </div>

        
    </div>
   </section>
   <!--Seccion de contacto-->
   
   <section class="contact" id="contact">
    <div class="main-contact">
        <div class="contact-content">
            <h4>Servicios</h4>
            <li><a href="#home">Inicio</a></li>
            <li><a href="#about">Acerca de</a></li>
            <li><a href="#menu">Menú</a></li>
            <li><a href="#contact">Contacto</a></li>
        </div>
        <div class="contact-content">
            <h4>Delivery</h4>
            <li><a href="https://www.pedidosyasv.com.sv/restaurantes/usulutan/Di%20Forno%20Pizzeria-menu?origin=shop_list">Pedidos ya</a></li>
        </div>
        <div class="contact-content">
            <h4>Contacto</h4>
            <li><a href="#about">7062-5059</a></li>
            <p>contactodiforno@gmail.com</p>
        </div>
        <div class="contact-content">
            <h4>Siguenos</h4>
            <li><a href="https://instagram.com/diforno.sv?igshid=MzRlODBiNWFlZA==">Instagram</a></li>
            <li><a href="https://www.facebook.com/difornosv?mibextid=ZbWKwL">Facebook</a></li>
        </div>
    </div>
   </section>

   <div class="last-text">
    <p>Diforno® 2023 (Con fines educativos)</p>
   </div>

   <!--altura de scroll-->
   <a href="#home" class="scroll-top">
    <i class="bx bx-up-arrow-circle"></i>
   </a>

   <!-- no j que es esta vaina-->
   <script src="https://unpkg.com/scrollreveal"></script>
   <link rel="stylesheet" href="Diforno.js">

</body>
</html>
