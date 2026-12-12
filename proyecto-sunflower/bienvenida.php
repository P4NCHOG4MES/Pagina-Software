<?php

    session_start();

    if(isset($_SESSION['usuario'])){
        echo '
            <script>
                alert("Por favor debes iniciar sesión");
                window.location = "index.php";
            </script>
        ';
        session_destroy();
        die();
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto sunflower</title>
    <script src="https://kit.fontawesome.com/ef6e1a1d65.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="css/custom.css">

<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>
    <header>
        <a href="#" class="logo">
        <span>Sun</span>flower</a>

        <input type="creckbox" id="menu-bar">
        <label for="menu-bar" class="fa fa-bars"></label>
        <nav class="navbar">
            <a href="#inicio">Inicio</a>
            <a href="#detalles">Detalles</a>
            <a href="#acerca_de">Acerca de</a>
            <a href="#opiniones">Opiniones</a>
            <a href="#precios">Precios</a>
            <a href="#contactos">Contactos</a>
        </nav>
    </header>
    <section class="inicio" id="inicio">
        <div class="content">
            <h3>Proyecto <span>Sunflower</span></h3>
            <p>
                ¡Hola gamer, ¿Estas listo para los mejores servicios de juegos en la nube?, pues ven y suscríbete a nuestro excelente servicio de juegos en linea Sunflower!
            </p>
            <a href="#detalles" class="btn">MÁS DETALLES</a>
        </div>
        <div class="image">
            <img src="img/mamario.png" alt="">

        </div>


    </section>

    <section class="detalles" id="detalles">
        <h1 class="heading">Más detalles</h1>
        <div class="caja-contenedor">
            <div class="caja">
                <img src="img/inter.png" alt="">
                <h3>Conexión mundial </h3>
                <p>Sumérgete en alguna de las grandes aventuras que estan en el catálogo en linea del proyecto sunflower, diviértete al máximo. </p>

                <a href="" class="btn">VER MÁS</a>
            </div>
            <div class="caja">
                <img src="img/mando.png" alt="">
                <h3> Juega en linea</h3>
                <p>Diviértete sin la necesidad de descargar nada, solo entra, elige y diviértete en nuestra plataforma de gaming en linea. </p>

                <a href="" class="btn">VER MÁS</a>
            </div>
            <div class="caja">
                <img src="img/arjanejaija.png" alt="">
                <h3>Al mejor precio</h3>
                <p>Con solo una suscripción estás al alcance de una gran cantidad de grandes títulos de renombre para que la diversión nunca termine. </p>

                <a href="" class="btn">VER MÁS</a>
            </div>
        </div>

    </section>


    <section class="acerca_de" id="acerca_de">
        <h1 class="heading"> Consigue ya tu membresía</h1>
        <div class="columna">
            <div class="image">
                <img src="img/jucuaran.png" alt="">
            </div>
            <div class="content">
                <h3>¿Por qué usar la membresía Sunflower?</h3>
                <p>Esta membresía te da muchos beneficios y ayudas a la hora de utilizar tus videojuegos favoritos, ayuda a recortar la lista de espera para entrar a nuestros servidores entre ótros beneficios. </p>

                <p>
                </p>

                <div class="buttons">
                    <a href="#precios" class="btn"><i class="fa-solid fa-gamepad"></i> Compra ya </a>
                </div>
            </div>
        </div>
    </section>

    <div class="suscribete">

        <h3>SUSCRÍBETE PARA MÁS NOVEDADES</h3>
        <p>No te pierdas todos los nuevos productos y ofertas que te tenemos solo a ti, tu casa gamer Sunflower.</p>
        <form action="config/suscripciones.php" method="POST" class="suscripcion">

            <input type="email" placeholder="Ingresa tu email" name="corrio" >
            <input type="submit" value="Suscríbete">
        </form>

    </div>

    <section class="opiniones" id="opiniones">

        <h1 class="heading">Opiniones de clientes</h1>
        <div class="caja-contenedor">
            <div class="caja">
                <i class="fa-solid fa-atom"></i>
                <div class="user">
                    <img src="img/marquito paaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa.jpg" alt="" width="400rem">
                    <h3>Marco Antonio Solis</h3>
                <div class="stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div> 
                    <div class="comentarios">
                        Una plataforma muy comoda para personas que van empezando en este mundillo del gaming
                    </div>

                </div>

            </div>
            
            <div class="caja">
                <i class="fa-solid fa-atom"></i>
                <div class="user">
                    <img src="img/luiz fonsiiiiii.jpg" alt="" width="400rem">
                    <h3>Luis Fonsi</h3>
                <div class="stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div> 
                    <div class="comentarios">
                        Tiene unos muy buenos tiempos de carga, ademas de que no exige mucho inter para cargar los juegos
                    </div>

                </div>

            </div>

            <div class="caja">
                <i class="fa-solid fa-atom"></i>
                <div class="user">
                    <img src="img/dark bader.jpg" alt="" width="400rem">
                    <h3>Dark Bader</h3>
                <div class="stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div> 
                    <div class="comentarios">
                        Esta tecnologia es tan moderna que parece de otra galaxia, tiene que ser del lado oscuro
                    </div>

                </div>

            </div>
        </div>
    </section>


    <section class="precios" id="precios">

        <h1 class="heading">Planes de precios</h1>
        <div class="caja-contenedor">
            <div class="caja">
                <h3 class="titulo">Económico</h3>
                <div class="tipos">$25 <span>/Con factura</span></div>
                <ul>
                    <li><i class="fas fa-check"></i> Sin tiempo de espera para jugar</li>
                    <li><i class="fas fa-check"></i> Sin tiempo límite para jugar</li>
                    <li><i class="fas fa-times"></i> Descuento en tu proximo pago</li>
                    <li><i class="fas fa-times"></i> Catálogo de juegos completo</li>
                </ul>
                <a href="#" class="btn">¡¡Compra ya!!</a>
            </div>

            <div class="caja">
                <h3 class="titulo">Adaptable</h3>
                <div class="tipos">$40 <span>/Con factura</span></div>
                <ul>
                    <li><i class="fas fa-check"></i> Sin tiempo de espera para jugar</li>
                    <li><i class="fas fa-check"></i> Sin tiempo límite para jugar</li>
                    <li><i class="fas fa-check"></i> Descuento en tu proximo pago</li>
                    <li><i class="fas fa-times"></i> Catálogo de juegos completo</li>
                </ul>
                <a href="#" class="btn">¡¡Compra ya!!</a>
            </div>

            <div class="caja">
                <h3 class="titulo">Gamer</h3>
                <div class="tipos">$50 <span>/Con factura</span></div>
                <ul>
                    <li><i class="fas fa-check"></i> Sin tiempo de espera para jugar</li>
                    <li><i class="fas fa-check"></i> Sin tiempo límite para jugar</li>
                    <li><i class="fas fa-check"></i> Descuento en tu proximo pago</li>
                    <li><i class="fas fa-check"></i> Catálogo de juegos completo</li>
                </ul>
                <a href="#" class="btn">¡¡Compra ya!!</a>
            </div>






        </div>
    </section>

    <section class="contactos" id="contactos">
    <div class="image">
        <img src="img/hero.jpg" alt="">
    </div>

    <form action="config/comentarios.php" method="POST" class="comentario">
        <h1 class="heading">Contactos</h1>
        <div class="inputcaja">
            <input type="text" required name="nombrecito">
            <label for="">Nombre</label>
        </div>
        <div class="inputcaja">
            <input type="email" required name="gmailcito">
            <label for="">Email</label>
        </div>
        <div class="inputcaja">
            <input type="number" required name="telefono">
            <label for="">Teléfono</label>
        </div>
        <div class="inputcaja">
            <textarea required name="mensaje" id="" cols="30" rows="10"></textarea>
            <label for="">Mensaje</label>
        </div>

        <input type="submit" class="btn" value="ENVIAR">
    </form>

    </section>

    <div class="footer">
        <div class="caja-contenedor">
            <div class="caja">
                <h3>Misión<br></h3>
                <p>-Somos una empresa desarrolladora  con aspiraciones a revolucionar el ámbito web </p>

                <h3>Visión <br></h3>
                <p>-Llegar a ser una compañía desarrolladora más conocidas en el territorio nacional e internacional </p>

                <div class="caja"></div>
                <h3>Búscanos en</h3>
                <a href="">Facebook</a>
                <a href="https://instagram.com/sunflower_gamin?igshid=YmMyMTA2M2Y=">Instagram</a>
                <a href="https://www.pinterest.com/sunflower_gaminxd/?invite_code=d83a0e430bde444eab6204ff7f718b61&sender=836191993221820657">Pinterest</a>
                <a href="#">Twitter</a>
            </div>


            <div class="caja">
                <h3>Más información</h3>

                <div class="info">
                    <i class="fas fa-phone"></i>
                    <p>+503 7198 9199 <br> +503 6195 3333 </p>
                </div>

                <div class="info">
                    <i class="fas fa-envelope"></i>
                    <p>sunflower@gmail.com <br> gamingsunflower@gmail.com </p>
                </div>

                <div class="info">
                    <i class="fas fa-map-marked-alt"></i>
                    <p>Ahuachapán , Ahuachapán <br> 01001</p>
                </div>

            </div>
        </div>

        <h1 class="creditos">
            Esta página esta hecha con fines educativos <br> &copy copyright @2022 sunflower 
        </h1>
    </div>
   

</body>
</html>