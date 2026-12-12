<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Venta de Vehículos AutoDrive</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>

<header>
    <div class="logo-container">
        <a href="#home"><img src="image.png" class="logo" alt="AutoDrive Logo"></a>
        <h1>Venta de Vehículos AutoDrive</h1>
    </div>
    <nav>
        <a href="#home">Inicio</a>
        <a href="#modelos">Modelos</a>
        <a href="#about">Sobre Nosotros</a>
        <a href="#registro">Cotiza tu auto</a>
        <a href="#contacto">Contacto</a>
    </nav>
</header>

<div class="container">
    <section id="home">
        <h2>¡Bienvenidos a AutoDrive! Nos complace recibirte en nuestra página web.</h2>
        <h3><p>En AutoDrive, nos esforzamos por ofrecerte la mejor experiencia en la compra de vehículos. Aquí encontrarás una amplia gama de automóviles, desde los más modernos y eficientes hasta opciones económicas y de alta calidad.</p></h3>
    </section>
    
    <br><br>
    <section class="carousel">
        <div class="carousel-container">
            <div class="carousel-item"><img src="publicidad.webp" alt="Imagen 1"></div>
            <div class="carousel-item"><img src="Chevrolet_portada.jpg" alt="Imagen 2"></div>
            <div class="carousel-item"><img src="portada3.jpg" alt="Imagen 3"></div>
            <div class="carousel-item"><img src="publidad 5.jpg" alt="Imagen 4"></div>
            <div class="carousel-item"><img src="nissan publi.jpg" alt="Imagen 5"></div>
        </div>
        <button class="carousel-button prev">&lt;</button>
        <button class="carousel-button next">&gt;</button>
    </section>

    <!--Para el menu estilizado-->
    <script src="carrusel.js"></script>
    <br><br><br>
    <section class="highlights">
       <center>
        <h2>EL PLACER DE CONDUCIR CONVERTIDO EN ALEGRÍA DE VIVIR.</h2>
        <div class="highlight-card">
            <img src="Publicidad..jpeg" alt="publicidad">
            <div class="highlight-info">
             <h3>Siente la Diferencia al Conducir un Toyota Corolla</h3>   
             <p>Haz de cada viaje una experiencia memorable. Ven a nuestras concesionarias y prueba el Toyota Corolla hoy mismo.Eficiencia y Rendimiento: Ya sea en la ciudad o en la carretera, el Corolla destaca por su eficiencia y rendimiento. </p>
        </div>
    </center>
        <div class="highlight-card">
            <img src="publicidad bmw part2.webp" alt="Oferta Especial 1">
            <div class="highlight-info">
                <h3>EL BMW NEUE KLASSE ES MUCHO MÁS QUE UN COCHE.</h3>
                <p>Con la Neue Klasse de BMW repensamos la movilidad y la hacemos eléctrica, digital y circular. Descubre más sobre los dos vehículos pioneros de la Neue Klasse de BMW y sobre la nueva era de la movilidad.</p>
            </div>
        </div>
        <div class="highlight-card">
            <img src="publicidad historia.jpg" alt="Oferta Especial 2">
            <div class="highlight-info">
                <h3>EXPERIENCIA Y CALIDAD POR MÁS DE 100 AÑOS</h3>
                <p>Esta es la historia de una familia… El fundador, Bartolomé Poma y Génova, fue un hombre aguerrido, trabajador, aventurero, dispuesto a tomar grandes riesgos para salir adelante y alcanzar sus sueños. Originario de Barcelona, empezó a trabajar a temprana edad, a raíz de la muerte de su padre. Se formó en las incipientes fábricas europeas de vehículos, que representaban la nueva frontera tecnológica a finales del siglo XIX.</p>
            </div>
        </div>
        <div class="highlight-card">
            <img src="picture-talleres.jpg" alt="Oferta Especial 2">
            <div class="highlight-info">
                <h3>¡Mantén siempre la atención en tu auto!</h3>
            <p> Un vehículo bien cuidado no solo te lleva a tu destino, sino que también protege a los que amas. Realiza mantenimientos periódicos, verifica fluidos y asegúrate de que todos los sistemas funcionen correctamente. Recuerda, un auto en óptimas condiciones es sinónimo de seguridad y tranquilidad en cada viaje. ¡No lo dejes al azar y disfruta del camino con confianza!</p>
            </div>
        </div>
    </section>
    
<br><br><br>
    <center><h2>NUESTROS ALIADOS DURANTE EL TIEMPO</h2></center>

    <section id="modelos">
       <h2>Modelos TOYOTA</h2>
        <div class="card">
            <a href="modelos de toyota.php"><img src="logo toyota.png" alt="Logo Toyota"></a>
        </div>
    </section>

    <section id="modelos">
       <h2>Modelos CHEVROLET</h2>
        <div class="card">
            <a href="modelos chevrolet.php"><img src="chevrolet logo.png" alt="Logo Chevrolet"></a>
        </div>
    </section>
    <section id="modelos">
        <h2>Modelos Nissan</h2>
         <div class="card">
             <a href="modelos nissan.php"><img src="logo nisssan.webp" alt="Logo Nissan"></a>
         </div>
     </section>
     <section id="modelos">
        <h2>Modelos Hyundai</h2>
         <div class="card">
             <a href="modelos hyundai.php"><img src="hyundai logo.webp" alt="Logo Hyundai"></a>
         </div>
     </section>
 <!--Para centrar todo el parrafo de bienvenidos y abajo y poner las imagenes para darle estilo-->
    <section id="about">
        <center>

<br><br><br><br><br>

<h2>Sobre Nosotros</h2>
        <img src="Sobre Nosotros (2).png" alt="Sobre Nosotros">
        <h3><p>AutoDrive es un concesionario de vehículos comprometido con ofrecer la mejor experiencia de compra a nuestros clientes. Desde nuestra fundación, hemos trabajado incansablemente para brindar una amplia selección de vehículos de alta calidad, acompañada de un servicio al cliente excepcional. Nuestro objetivo es convertirnos en la opción preferida de los consumidores para la compra y mantenimiento de vehículos.</p></h3>
       
        <h3>Misión</h3>
        <img src="Mision.png" alt="Misión">
     <h3><p>Nuestra misión es proporcionar a nuestros clientes vehículos de alta calidad y un servicio excepcional, garantizando una experiencia de compra fácil, segura y satisfactoria. Nos esforzamos por ser líderes en el mercado, innovando constantemente y adaptándonos a las necesidades cambiantes de nuestros clientes.</p></h3>
      
        <h3>Visión</h3>
        <img src="Vision.png" alt="Vision">
     <h3><p>Ser el concesionario de vehículos más confiable y reconocido a nivel nacional, destacándonos por nuestra integridad, transparencia y compromiso con la satisfacción del cliente. Aspiramos a crecer y expandirnos, ofreciendo siempre las mejores opciones y servicios en el mundo automotriz.</p></h3>
      
        <h3>Nuestros Valores</h3>
        <img src="Valores.png" alt="Valores">
        
     <h3><li>Integridad: Operamos con honestidad y transparencia en todas nuestras interacciones.</li></h3>
     <h3><li>Calidad: Ofrecemos productos y servicios de la más alta calidad.</li></h3>
        <h3> <li>Innovación: Nos adaptamos y evolucionamos para satisfacer las necesidades de nuestros clientes.</li></h3>
        <h3><li>Compromiso: Nos dedicamos a exceder las expectativas de nuestros clientes en cada oportunidad.</li></h3>
        <h3><li>Servicio al Cliente: Ponemos a nuestros clientes en el centro de todo lo que hacemos, garantizando su satisfacción.</li></h3>
       
        <h3>Nuestra Historia</h3>
        <img src="Historia.png" alt="Historia">
        <h3><p>AutoDrive fue fundada en 1919 con la visión de crear un concesionario de vehículos que se destacara por su compromiso con la calidad y el servicio al cliente. A lo largo de los años, hemos crecido y expandido nuestras operaciones, adaptándonos a las tendencias del mercado y a las necesidades de nuestros clientes. Con un equipo dedicado y apasionado, AutoDrive ha logrado establecerse como líder en la industria automotriz, ofreciendo una amplia gama de vehículos y servicios de primera clase.</p></h3>
        </center>
    </section>
    <br><br><br><br><br>
    <section id="registro">
        <h2>Cotiza tu auto</h2>
        <form action="Registro.php" method="POST">
            <div>
                <label for="name">Nombre_Completo:</label>
                <input type="text" id="Nombre_Completo" name="Nombre_Completo" required>
            </div>
            <div>
                <label for="name">Dui:</label>
                <input type="text" id="Dui" name="Dui" required>
            </div>
            <div>
                <label for="email">Email:</label>
                <input type="email" id="Email" name="Email" required>
            </div>
            <div>
                <label for="phone">Teléfono:</label>
                <input type="tel" id="Teléfono" name="Teléfono" required>
            </div>
            <div>
                <label for="Marca">Marca:</label>
                <select id="Marca" name="Marca" required>
                    <option value="Toyota">Toyota</option>
                    <option value="Chevrolet">Chevrolet</option>
                    <option value="Nissan">Nissan</option> 
                    <option value="Hyundai">Hyundai</option> 
                </select>
            </div>
            <div>
                <label for="Modelo_de_Interés">Modelo de Interés:</label>
                <select id="Modelo_de_Interés" name="Modelo_de_Interés" required>
                    <option value="TOYOTA RUSH">TOYOTA RUSH</option>
                    <option value="TOYOTA RAV4">TOYOTA RAV4</option>
                    <option value="4Runner Limited">4Runner Limited</option>
                    <option value="Hilux 2.8 L">Hilux 2.8 L</option>
                    <option value="Land Cruiser Prado">Land Cruiser Prado</option>
                    <option value="Yaris Cross">Yaris Cross</option>
                    <option value="Toyota Agya">Toyota Agya</option>
                    <option value="Yaris Sedán">Yaris Sedán</option>
                    <option value="Corolla">Corolla</option>
                    <option value="Lite Ace">Lite Ace</option>
                    <option value="DYNA">DYNA</option>
                    <option value="HIACE">HIACE</option>
                    <option value="Toyota Hilux CS">Toyota Hilux CS</option>
                    <option value="Toyota Hilux Doble Cabina 2.4L">Toyota Hilux Doble Cabina 2.4L</option>
                    <option value="Chevrolet Blazer">Chevrolet Blazer</option>
                    <option value="Chevrolet Groove">Chevrolet Groove</option>
                    <option value="Chevrolet Tracker">Chevrolet Tracker</option>
                    <option value="Chevrolet Suburban">Chevrolet Suburban</option>
                    <option value="Chevrolet Tahoe">Chevrolet Tahoe</option>
                    <option value="Chevrolet Captiva">Chevrolet Captiva</option>
                    <option value="Chevrolet Traverse">Chevrolet Traverse</option>
                    <option value="Chevrolet N400 Microbus">Chevrolet N400 Microbus</option>
                    <option value="Chevrolet N400 Panel">Chevrolet N400 Panel</option>
                    <option value="Chevrolet Corvette">Chevrolet Corvette</option>
                    <option value="Chevrolet Camaro">Chevrolet Camaro</option>
                    <option value="Chevrolet Silverado RST">Chevrolet Silverado RST</option>
                    <option value="Chevrolet Colorado">Chevrolet Colorado</option>
                    <option value="Qashqai">Qashqai</option>
                    <option value="Pathfinder">Pathfinder</option>
                    <option value="X-Trail">X-Trail</option>
                    <option value="Nueva Patrol 2024">Nueva Patrol 2024</option>
                    <option value="Nuevo Sentra 2024">Nuevo Sentra 2024 </option>
                    <option value="Versa">Versa</option>
                    <option value="Nuevo Nissan Versa 2024">Nuevo Nissan Versa 2024</option>
                    <option value="Nuevo Frontier 2024">Nuevo Frontier 2024</option>
                    <option value="Nuevo Frontier C/S">Nuevo Frontier C/S 2024</option>
                    <option value="Urvan">Urvan</option>
                    <option value="Nueva Santa Cruz 2024">Nueva Santa Cruz 2024</option>
                    <option value="Grandi10">Grandi10</option>
                    <option value="Venue">Venue</option>
                    <option value="Creta">Creta</option>
                    <option value="Nueva KONA Gasolina">Nueva KONA Gasolina</option>
                    <option value="Nueva Stargazer">Nueva Stargazer</option>
                    <option value="Creta Grand">Creta Grand</option>
                    <option value="Tucson">Tucson</option>
                    <option value="Santa Fe">Santa Fe</option>
                    <option value="Nueva Santa Fe 2024">Nueva Santa Fe 2024</option>
                    <option value="Palisade">Palisade</option>
                    <option value="Nueva KONA Hibrida 2024">Nueva KONA Hibrida 2024</option>
                    <option value="Nueva Tucson Hibrida 2024">Nueva Tucson Hibrida 2024</option>
                    <option value="Staria">Staria</option>
                    <option value="H100">H100</option>
                    <option value="County">County</option>
                </select>
            </div>
            <div>
                <label for="Mensaje">Mensaje:</label>
                <textarea id="Mensaje" name="Mensaje" rows="4" required></textarea>
            </div>
            <button type="submit">Enviar</button>
        </form>
    </section>
    
    <section id="contacto">
        <h2>Contacto</h2>
        <p>Dirección: Barrio La Merced, Usulután, El Salvador</p>
        <p>Teléfono: (503) 456-7890</p>
        <p>Email: contacto@AutoDrive.com</p>
        <div class="social-icons">
            <a href="https://www.facebook.com/pages/Excel-Automotriz/140141782750621" target="_blank"><img src="facebook.png" alt="facebook"></a>
            <a href="https://www.instagram.com/excelautomotriz.ca/" target="_blank"><img src="Instagram.png" alt="Instagram"></a>
            <a href="https://x.com/ExcelAutoSV" target="_blank"><img src="X.png" alt="X"></a>
        </div>

        <br><br><br><br><br><br>

        <footer class="footer">
            <p>&copy; 2024 Página con fines educativos. Todos los derechos reservados.</p>
        </footer>
    