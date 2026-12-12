<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font/5.15.3/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/style.css">

<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>

<!-- header section starts  -->

<header>

    <input type="checkbox" name="" id="toggler">
    <label for="toggler" class="fas fa-bars"></label>

    <a href="#" class="logo">Hospital San Pedro<span>.</span></a>

    <nav class="navbar">
        <a href="#home">Inicio</a>
        <a href="#about">Sobre nosotros</a>
        <a href="#products">Especialistas</a>
        <a href="formularioFinal/index.php">Contacto</a>
        <a href="formularioregis/index.php">Registro</a>

    </nav>

    <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
        <a href="#" class="fas fa-user"></a>
    </div>

</header>

<!-- header section ends -->

<!-- home section starts  -->

<section class="home" id="home">

    <div class="content">
        <h3>Bienvenidos</h3>
        <span> Cuidamos de ti, como una familia. </span>
        <p></p>
        <a href="#about" class="btn">Ver más</a>
    </div>
    
</section>

<!-- home section ends -->

<!-- about section starts  -->

<section class="about" id="about">

    <h1 class="heading"> </span>Sobre Nosotros </h1>

    <div class="row">

        <div class="video-container">
            <video src="images/video1.mp4" loop autoplay muted></video>
            <h3>Cuidamos de ti</h3>
        </div>

        <div class="content">
            <h3>Nosotros</h3>
            <p>Utilizamos un enfoque estratégico y visionario basado en tres conceptos claves que definimos como visión, aliados estratégicos y valores.

                Nuestros aliados estratégicos son quienes hacen la diferencia mediante el desarrollo del talento profesional, ofreciendo a cada uno de ellos la oportunidad de descubrir, desarrollar y fomentar sus habilidades dentro de la organización, constituyendo así un equipo multidisciplinario y altamente calificado; apoyado con un Staff de médicos especialistas con experiencia, sentido humano y profesionalismo.</p>
            <a href="#" class="btn">Ver más</a>
        </div>

    </div>
   
</section>

<!-- icons section ends -->

<!-- prodcuts section starts  -->

<section class="products" id="products">
    
    <h1 class="heading"> Especialistas <span></span> </h1>

    <div class="box-container">

        <div class="box">
            <span class="discount">⭐️</br>⭐️</span>
            <div class="image">
                <img src="images/Doc1.png" alt="">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="doctores/doctor0.php" class="cart-btn">Ver más</a>
                    <a href="#" class="fas fa-share"></a>
                </div>
            </div>
            <div class="content">
                <h3>Dr.José Jiménez</h3>
                <div class=span><h2></br>Cirujano</span></h2></div>
            </div>
        </div>

        <div class="box">
            <span class="discount">⭐️</br>⭐️</br>⭐️</span>
            <div class="image">
                <img src="images/Doc2.png" alt="">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="doctores/doctor1.php" class="cart-btn">Ver más</a>
                    <a href="#" class="fas fa-share"></a>
                </div>
            </div>
            <div class="content">
                <h3>Dra.Julissa Carranza</h3>
                <div class=span><h2></br>Nefróloga</span></h2></div>
            </div>
        </div>

        <div class="box">
            <span class="discount">⭐️</span>
            <div class="image">
                <img src="images/Doc3.png" alt="">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="doctores/doctor2.php" class="cart-btn">Ver más</a>
                    <a href="#" class="fas fa-share"></a>
                </div>
            </div>
            <div class="content">
                <h3>Dr.Luis González</h3>
                <div class=span><h2></br>Nefrólogo</span></h2></div>
            </div>
        </div>

        <div class="box">
            <span class="discount">⭐️</br>⭐️</span>
            <div class="image">
                <img src="images/Doc4.png" alt="">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="doctores/doctor3.php" class="cart-btn">Ver más</a>
                    <a href="#" class="fas fa-share"></a>
                </div>
            </div>
            <div class="content">
                <h3>Dr.Romeo Pérez</h3>
                <div class=span><h2></br>Anestesista</span></h2></div>
            </div>
        </div>

        <div class="box">
            <span class="discount">⭐️</br>⭐️</span>
            <div class="image">
                <img src="images/Doc5.png" alt="">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="doctores/doctor4.php" class="cart-btn">Ver más</a>
                    <a href="#" class="fas fa-share"></a>
                </div>
            </div>
            <div class="content">
                <h3>Dra.Yanet Cortéz</h3>
                <div class=span><h2></br>Neumóloga</span></h2></div>
            </div>
        </div>

        <div class="box">
            <span class="discount">⭐️</span>
            <div class="image">
                <img src="images/Doc6.png" alt="">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="doctores/doctor5.php" class="cart-btn">Ver más</a>
                    <a href="#" class="fas fa-share"></a>
                </div>
            </div>
            <div class="content">
                <h3>Dra.Rosa Castillo</h3>
                <div class=span><h2></br>Neumólogo</span></h2></div>
            </div>
        </div>

        <div class="box">
            <span class="discount">⭐️</br>⭐️</br>⭐️</span>
            <div class="image">
                <img src="images/Doc7.png" alt="">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="doctores/doctor6.php" class="cart-btn">Ver más</a>
                    <a href="#" class="fas fa-share"></a>
                </div>
            </div>
            <div class="content">
                <h3>Dr.Josué Gumero</h3>
                <div class=span><h2></br>Segmentológo</span></h2></div>
            </div>
        </div>

        <div class="box">
            <span class="discount">⭐️</br>⭐️</br>⭐️</span>
            <div class="image">
                <img src="images/Doc8.png" alt="">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="doctores/doctor7.php" class="cart-btn">Ver más</a>
                    <a href="#" class="fas fa-share"></a>
                </div>
            </div>
            <div class="content">
                <h3>Dr.Andrés Sánchez</h3>
                <div class=span><h2></br>Urólogo</span></h2></div>
            </div>
        </div>

        <div class="box">
            <span class="discount">⭐️</br>⭐️</br>⭐️</span>
            <div class="image">
                <img src="images/Doc9.png" alt="">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="doctores/doctor8.php" class="cart-btn">Ver más</a>
                    <a href="#" class="fas fa-share"></a>
                </div>
            </div>
            <div class="content">
                <h3>Dra.Abigail Berrios</h3>
                <div class=span><h2></br>Psiquiatra</span></h2></div>
            </div>
        </div>

        <div class="box">
            <span class="discount">⭐️</br>⭐️</span>
            <div class="image">
                <img src="images/Doc10.png" alt="">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="doctores/doctor9.php" class="cart-btn">Ver más</a>
                    <a href="#" class="fas fa-share"></a>
                </div>
            </div>
            <div class="content">
                <h3>Dra.Adriana Hernández</h3>
                <div class=span><h2></br>Cardióloga</span></h2></div>
            </div>
        </div>

        <div class="box">
            <span class="discount">⭐️</span>
            <div class="image">
                <img src="images/Doc11.png" alt="">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="doctores/doctor10.php" class="cart-btn">Ver más</a>
                    <a href="#" class="fas fa-share"></a>
                </div>
            </div>
            <div class="content">
                <h3>Dr.Camilo Carvajal</h3>
                <div class=span><h2></br>Anestesista</span></h2></div>
            </div>
        </div>

        <div class="box">
            <span class="discount">⭐️</br>⭐️</span>
            <div class="image">
                <img src="images/Doc12.png" alt="">
                <div class="icons">
                    <a href="#" class="fas fa-heart"></a>
                    <a href="doctores/doctor11.php" class="cart-btn">Ver más</a>
                    <a href="#" class="fas fa-share"></a>
                </div>
            </div>
            <div class="content">
                <h3>Dr.Alejandro Ruiz</h3>
                <div class=span><h2></br>Otorrinolaringólogo</span></h2></div>
            </div>
        </div>

    <div class="box">
        <span class="discount">⭐️</br>⭐️</br>⭐️</span>
        <div class="image">
            <img src="images/Doc13.png" alt="">
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="doctores/doctor12.php" class="cart-btn">Ver más</a>
                <a href="#" class="fas fa-share"></a>
            </div>
        </div>
        <div class="content">
            <h3>Dra.Rut Toledo</h3>
            <div class=span><h2></br>Pediatra</span></h2></div>
        </div>
    </div>

    <div class="box">
        <span class="discount">⭐️</br>⭐️</br>⭐️</span>
        <div class="image">
            <img src="images/Doc14.png" alt="">
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="doctores/doctor13.php" class="cart-btn">Ver más</a>
                <a href="#" class="fas fa-share"></a>
            </div>
        </div>
        <div class="content">
            <h3>Dra.Alejandra Molina</h3>
            <div class=span><h2></br>Pediatra</span></h2></div>
        </div>
    </div>

    <div class="box">
        <span class="discount">⭐️</span>
        <div class="image">
            <img src="images/Doc15.png" alt="">
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="doctores/doctor14.php" class="cart-btn">Ver más</a>
                <a href="#" class="fas fa-share"></a>
            </div>
        </div>
        <div class="content">
            <h3>Dra.Ximena Parra</h3>
            <div class=span><h2></br>Dentista</span></h2></div>
        </div>
    </div>

    <div class="box">
        <span class="discount">⭐️</br>⭐️</span>
        <div class="image">
            <img src="images/Doc16.png" alt="">
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="doctores/doctor15.php" class="cart-btn">Ver más</a>
                <a href="#" class="fas fa-share"></a>
            </div>
        </div>
        <div class="content">
            <h3>Dr.Seabastián Montoya</h3>
            <div class=span><h2></br>Neurólogo</span></h2></div>
        </div>
    </div>

    <div class="box">
        <span class="discount">⭐️</br>⭐️</span>
        <div class="image">
            <img src="images/Doc17.png" alt="">
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="doctores/doctor16.php" class="cart-btn">Ver más</a>
                <a href="#" class="fas fa-share"></a>
            </div>
        </div>
        <div class="content">
            <h3>Dr.Ricardo Álvarez</h3>
            <div class=span><h2></br>Cardiólogo</span></h2></div>
        </div>
    </div>

    <div class="box">
        <span class="discount">⭐️</br>⭐️</br>⭐️</span>
        <div class="image">
            <img src="images/Doc18.png" alt="">
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="doctores/doctor17.php" class="cart-btn">Ver más</a>
                <a href="#" class="fas fa-share"></a>
            </div>
        </div>
        <div class="content">
            <h3>Dr.Jian Li</h3>
            <div class=span><h2></br>Cirujano General</span></h2></div>
        </div>
    </div>
    
</section>

<!-- prodcuts section ends -->

<!-- review section starts  -->

<section class="review" id="review">

<h1 class="heading"> Unidades Médicas Especializadas <span></span> </h1>

<div class="box-container">

    <div class="box">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
        </div>
        <p>Esta unidad es la encargada de proporcionar todas las terapias sustitutivas o de reemplazo renal, que abarcan los tratamientos de soporte de la vida para la insuficiencia renal.</p>
        <div class="user">
            <img src="images/hemodialisis.png" alt="">
            <div class="user-info">
                <h3>Unidad de Hemodiálisis</h3>
            </div>
        </div>
        <span class="fas fa-quote-right"></span>
    </br></br></br> <a href="#about" class="btn">Ver más</a>
    </div>

    <div class="box">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
        </div>
        <p>El equipo de profesionales que conforman la Unidad de Arritmias cuenta con una alta especialización en el diagnóstico y tratamiento de todo el espectro de las arritmias cardíacas y sus complicaciones.</p>
        <div class="user">
            <img src="images/Cardio.png" alt="">
            <div class="user-info">
                <h3>Unidad de Cateterismo Cardíaco y Arritmias</h3>
            </div>
        </div>
        <span class="fas fa-quote-right"></span>
        <a href="#about" class="btn">Ver más</a>
    </div>

    <div class="box">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
        </div>
        <p>Nuestro objetivo restablecer y/o mejorar las funciones pulmonares respiratorias y diagnóstico de enfermedades pulmonares, mejorando la calidad de vida de los pacientes.</p>
        <div class="user">
            <img src="images/pulmon.png" alt="">
            <div class="user-info">
                <h3>Unidad de Terapia Respiratoria</h3>
            </div>
        </div>
        <span class="fas fa-quote-right"></span>
    </br></br></br> <a href="#about" class="btn">Ver más</a>
    </div>

</div>
    
</section>

<!-- review section ends -->

<!-- contact section starts  -->

<section class="contact" id="contact">

    <h1 class="heading"></span> Contáctanos </h1>

    <div class="row">

        <form action="formularioFinal/index.php">
            <input type="text" placeholder="Déjanos tu nombre" class="box">
            <input type="email" placeholder="Déjanos un correo para contactarte" class="box">
            <input type="number" placeholder="Déjanos tu número" class="box">
            <textarea name="" class="box" placeholder="Déjanos un mensaje" id="" cols="30" rows="10"></textarea>
            <form action= "formularioregis/index.php" type="submit" value="Envía tu mensaje" class="btn" >
           
        </form>

        <div class="image">
            <img src="images/Fondito.png"  alt="">
        </div>

    </div>

</section>

<!-- contact section ends -->

<!-- footer section starts  -->

<section class="footer">

    <div class="box-container">

        <div class="box">
            <h3>Enlaces rapidos</h3>
            <a href="#">Inicio</a>
            <a href="#">Sobre Nosotros</a>
            <a href="#">Especialistas</a>
            <a href="#">contact</a>
            <a href="#">Registrate</a>

        </div>

        <div class="box">
            <h3>Ubicaciones</h3>
            <a href="#">El Salvador</a>
            
        </div>

        <div class="box">
            <h3>Informacion de Contacto</h3>
            <a href="#">+503 7879-4632</a>
            <a href="#">sanpedro@gmail.com</a>
            <a href="#">Usulután, El Salvador - +503</a>
            <img src="images/payment.png" alt="">
        </div>

    </div>

    <div class="credit"> © 2022 Hospital San Pedro <span>  </span> | Proyecto con fines educativos. </div>

</section>

<!-- footer section ends -->


















    
</body>
</html>