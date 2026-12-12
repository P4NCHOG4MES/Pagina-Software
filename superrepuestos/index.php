<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Repuestos</title>
    <!--Link To Css-->
    <link rel="stylesheet" href="style.css">
    <!--Box Icons-->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>

    <center>
        <!--box-->
    <div class="box">
     <img src="SUPER LOGO 2.jpg">   
    </div>
</center>
<!--Navbar-->
    <header>
        <!--Nav Container-->
        <div class="nav container">
            <!--Menu Icon-->
        
            <!--Logo-->
            <a href="#" class="logo">Super<span>Repuestos</span></a>
            <!--Navbar List-->
            <ul class="navbar">
                <li> <a href="#home" class="active">Inicio</a></li>
                <li> <a href="#cars">carros</a></li>
                <li> <a href="#about">sobre nosotros</a></li>
                <li> <a href="#parts">Partes</a></li>
                <li> <a href="#blog">Cotizacion</a></li>
            </ul>
            <!--search Icon-->
            <i class='bx bx-search' id="search Icon--"></i>
            <!--search Box-->
            
            
            </div>
        </div>
    </header>
    <!--Home section-->
    <section class="home" id="home">
        <div class="home-text">
            <h1>Por un mundo mas super<br> Tenemos todo lo que tu <span>carro</span> necesita</h1>
            <p>Aprovecha TASA CERO con targetas de credito <br>Los mejores productos al mejor precio todo a un solo clic.</p>
            <!--home Button-->
            <a href="#" class="btn">Descubre ahora</a>
        </div>

    </section>
    <!--cars section-->
    <section class="cars" id="cars">
        <div class="heading">
            <span>All Cars</span>
            <h2>Tenemos para todo tipo de carro</h2>
            <p></p>
        </div>
        <!--Cars container-->
        <div class="cars-container container">
            <!--Box 1-->
            <div class="box">
                <img src="mercedes 2.avif" alt="">
                <h2>Mercedes</h2>
            </div>
            <!--Box 2-->
            <div class="box">
                <img src="bently 2.jpg" alt="">
                <h2>bently</h2>
            </div>

               <!--Box 7-->
        <div class="box">
            <img src="Audi.jpg" alt="">
            <h2>Audi</h2>
        </div>

            <!--Box 3-->
            <div class="box">
                <img src="ford 2.webp" alt="">
                <h2>Ford</h2>
            </div>

            <!--Box 4-->
            <div class="box">
                <img src="bmw 2.webp" alt="">
                <h2>Bmw</h2>
            </div>

            <!--Box 5-->
            <div class="box">
                <img src="lexus 2.jpg" alt="">
                <h2>Lexus</h2>
            </div>

            <!--Box 6-->
            <div class="box">
                <img src="mustang.jpg" alt="">
                <h2>Mustang</h2>
            </div>

            <!--Box 7-->
            <div class="box">
                <img src="JAGUAR 2.jpg" alt="">
                <h2>Jaguar</h2>
            </div>

            <!--Box 8-->
            <div class="box">
                <img src="cadilac 2.avif" alt="">
                <h2>Cadilac</h2>
            </div>
            </div>
        </div>
        </div>
    

    </section>

    <!--About-->
    <section>
        <section class="about container" id="about">
            <div class="about-img">
                <img src="2024-camaro-collector-ed-4v2.avif" alt="">
            </div>
            <div class="about-text">
                <span></span>
                <h2>Los mejores precios <br> Partes de calidad</h2>
                <p></p>
                <!--About Button-->
                <a href="#" class="btn"></a>
            </div>
        </section>
    </section>
    <!--parts section-->
    <section class="parts" id="parts">
        <div class="heading">
            <span>What We Offer</span>
            <h2>Our cars is Always Excellent</h2>
            <p></p>
        </div>
        <!--parts container-->
        <div class="parts-container container">
            <!--Box 1-->

            <div class="box">
                <img src="1.png" alt="">
                <h3>Embrague del ventilador (Fan clutch)</h3>
                <span>$150.00</span>
                <i class='bx bxs-star'>(6 Reviews)</i>
                <a href="#" class="btn"></a>
                <a href="#" class="details"></a>
            </div>

               <!--Box 2-->

               <div class="box">
                <img src="2.png" alt="">
                <h3>Bomba de gasolina</h3>
                <span>$240.00</span>
                <i class='bx bxs-star'>(6 Reviews)</i>
                <a href="#" class="btn"></a>
                <a href="#" class="details"></a>
            </div>

               <!--Box 3-->

               <div class="box">
                <img src="3.png" alt="">
                <h3>Filtro de aceite</h3>
                <span>$130.99</span>
                <i class='bx bxs-star'>(6 Reviews)</i>
                <a href="#" class="btn"></a>
                <a href="#" class="details"></a>
            </div>

               <!--Box 4-->

               <div class="box">
                <img src="4.png" alt="">
                <h3>Regulador de presion (damper)</h3>
                <span>$350.00</span>
                <i class='bx bxs-star'>(6 Reviews)</i>
                <a href="#" class="btn"></a>
                <a href="#" class="details"></a>
            </div>

               <!--Box 5-->

               <div class="box">
                <img src="part5.png" alt="">
                <h3>Alternador</h3>
                <span>$130.99</span>
                <i class='bx bxs-star'>(6 Reviews)</i>
                <a href="#" class="btn"></a>
                <a href="#" class="details"></a>
            </div>

               <!--Box 6-->

               <div class="box">
                <img src="5.png" alt="">
                <h3>filtro de gasolina</h3>
                <span>$80.00</span>
                <i class='bx bxs-star'>(6 Reviews)</i>
                <a href="#" class="btn"></a>
                <a href="#" class="details">View Details</a>
             </div>
       
               <!--Box 7-->
             <div class="box">
                <img src="6.png" alt="">
                <h3>Motor limpia parabrisas</h3>
                <span>$190.00</span>
                <i class='bx bxs-star'>(6 Resenas)</i>
                <a href="#" class="bth"></a>
                <a href="#" class="Details">Ver detalles</a>
            </div>

             <!--Box 8-->
             <div class="box">
                <img src="7.png" alt="">
                <h3>Pastillas de freno</h3>
                <span>$100.99</span>
                <i class='bx bxs-star'>(6 Resenas)</i>
                <a href="#" class="bth"></a>
                <a href="#" class="Details">Ver detalles</a>
            </div>

             <!--Box 9-->
             <div class="box">
                <img src="8.png" alt="">
                <h3>Amortiguadores</h3>
                <span>$200.00</span>
                <i class='bx bxs-star'>(6 Resenas)</i>
                <a href="#" class="bth"></a>
                <a href="#" class="Details">Ver detalles</a>
            </div>

             <!--Box 10-->
             <div class="box">
                <img src="9.png" alt="">
                <h3>Filtro de aire (Audi) </h3>
                <span>$140.00</span>
                <i class='bx bxs-star'>(6 Resenas)</i>
                <a href="#" class="bth"></a>
                <a href="#" class="Details">Ver detalles</a>
            </div>

             <!--Box 11-->
             <div class="box">
                <img src="10.png" alt="">
                <h3>Bujias audi A4</h3>
                <span>$80.00</span>
                <i class='bx bxs-star'>(6 Resenas)</i>
                <a href="#" class="bth"></a>
                <a href="#" class="Details">Ver detalles</a>
            </div>

             <!--Box 12-->
             <div class="box">
                <img src="11.png" alt="">
                <h3>Aceite  (completamente sintetico 
                          5w-40)
                </h3>
                <span>$60.00</span>
                <i class='bx bxs-star'>(6 Resenas)</i>
                <a href="#" class="bth"></a>
                <a href="#" class="Details">Ver detalles</a>
            </div>

             <!--Box 13-->
             <div class="box">
                <img src="12.png" alt="">
                <h3>Bomba refrigerante</h3>
                <span>$180.00</span>
                <i class='bx bxs-star'>(6 Resenas)</i>
                <a href="#" class="bth"></a>
                <a href="#" class="Details">Ver detalles</a>
            </div>

             <!--Box 14-->
             <div class="box">
                <img src="13.png" alt="">
                <h3>Alternador</h3>
                <span>$400.00</span>
                <i class='bx bxs-star'>(6 Resenas)</i>
                <a href="#" class="bth"></a>
                <a href="#" class="Details">Ver detalles</a>
            </div>

             <!--Box 15-->
             <div class="box">
                <img src="14.png" alt="">
                <h3>Bomba de agua Audi A4, Q5</h3>
                <span>$140.00</span>
                <i class='bx bxs-star'>(6 Resenas)</i>
                <a href="#" class="bth"></a>
                <a href="#" class="Details">Ver detalles</a>
            </div>
            </div>
    </section>
    <!--Blog Container-->
    <section class="blog" id="blog">
        <div class="heading">
            <span>Si deseas informacion especialisada de algun productos contactanos</span>
            <h2>SUPER DEALS</h2>
            <p>puedes dejarnos toda tu informacion y los datos del repuesto que necesites, en super repuestos tenemos de todo!</p>
        </div>

    <!--formulario-->
    
        <section>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Formulario de Cotización</title>
            <link rel="stylesheet" href="Formulario estilo.css">
        </head>
        <body>
            <div class="form-container">
                <h2>Haz tu cotización aquí</h2>
                <form action="formulario conexion.php" method="POST">
                    <div class="form-group">
                        <label for="nombre">Nombre:</label>
                        <input type="text" id="nombre" name="nombre" required>
                    </div>
                    <div class="form-group">
                        <label for="telefono">Teléfono:</label>
                        <input type="tel" id="telefono" name="telefono" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="repuesto_necesario">Repuesto necesario:</label>
                        <textarea id="repuesto_necesario" name="repuesto_necesario" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="Año_del_vehiculo">Año del vehículo:</label>
                        <input type="number" id="Año_del_vehiculo" name="Año_del_vehiculo" min="1900" max="2024" required>
                    </div>
                    <div class="form-group">
                        <label for="marca">Marca:</label>
                        <input type="text" id="marca" name="marca" required>
                        <option type="text" placeholder="Nombre completo">
                        <option  value=""></option>
                    </div>
                    <div class="form-group">
                        <button type="submit">Enviar</button>
                    </div>
                </form>
     </section>
        <!--Blog Container-->
        <div class="blog-container container">
            <!--Box 1-->
            <div class="box">
                <img src="FOTO 1.jpg" alt="">
                <span>DICIEMBRE 4 2023</span>
                <h3></h3>
                <p>PRIMER PREMIO DON SALVADOR MORALES AL TECNICO AUTOMOTRIZ DEL ANO 2020.</p>
                <a href="#" class="blog-btn"><i class='bx bx-right-arrow-alt'></i> </a>
            </div>

             <!--Box 2-->
             <div class="box">
                <img src="FOTO 2.jpg" alt="">
                <span>FEBRERO 18 2024</span>
                <h3></h3>
                <p>EL ACEITE PARA EL MOTOR ES EL ELIXIR DE LA ETERNA JIVENTUD .</p>
                <a href="#" class="blog-btn"><i class='bx bx-right-arrow-alt'></i> </a>
            </div>

             <!--Box 3-->
             <div class="box">
                <img src="FOTO 3.jpg" alt="">
                <span>ENERO 21 2022</span>
                <h3></h3>
                <p>10 VIRTUDES QUE HACEN DEL TECNICO AUTOMOTRIZ. UN ALIADO PARA TODA LA VIDA.</p>
                <a href="#" class="blog-btn"><i class='bx bx-right-arrow-alt'></i> </a>
            </div>
        </div>
    </section>
    <!--footer-->
    <section class="footer">
        <div class="footer-container container">
            <div class="footer-box">
                <a href="#" class="logo">Super<span>Repuestos</span></a>
                <div class="social">
                    <a href="#"><i class='bx bxl-facebook'></i></a>
                    <a href="#"><i class='bx bxl-twitter'></i></a>
                    <a href="#"><i class='bx bxl-instagram'></i></a>
                    <a href="#"><i class='bx bxl-youtube'></i></a>
                </div>
            </div>
            <div class="footer-box">
                <h3>Page</h3>
                <a href="#">Home</a>
                <a href="#">Cars</a>
                <a href="#">Parts</a>
                <a href="#">Sales</a>
            </div>

            <div class="footer-box">
                <h3>Legal</h3>
                <a href="#">Privacy</a>
                <a href="#">Refund Policy</a>
                <a href="#">Cookies Policy</a>
            </div>

            <div class="footer-box">
                <h3>Contact</h3>
               <p>El salvador</p>
               <p>Nicaragua</p>
               <p>Costa Rica</p>
               <p>Guatemala</p>
            </div>
        </div>
    </section>

    <!--Copyright-->
    <div class="copyright">
        <p>&#169; Pagina creada con datos de fines educativos</p>
    </div>

    <!--Link To JS-->
    <script src="main.js"></script>
    
</body>
</html>
