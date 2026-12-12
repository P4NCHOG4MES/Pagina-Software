<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="contact.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title>Freaky Food</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            color: #333;
        }

        header {
    background-color: #ffffff;
    color: #fff;
    padding: 10px 0;
    text-align: center;
    width: 100%;
    z-index: 1000;
  }

  
  nav {
    display: flex;
    justify-content: space-around;
    align-items: center;
    margin-top: 5px; 
  }
  
  nav a {
    color: #000000;
    text-decoration: none;
    transition: all 0.6s ease;
    position: relative;
  }
  
  nav a:hover {
    color: #00aaff;
    transform: scale(1.05);
  }
  
  .container {
    margin-top: 70px; 
    padding: 20px;
  }
  
  #search {
    padding: 5px;
    border: 1px solid #ccc;
    border-radius: 20px;
    transition: background-color 0.3s ease;
  }
  
  #search:focus {
    background-color: #f5f5f5;
  }

        h1 {
            font-size: 36px;
            text-align: center;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
        }

        p.company-info {
            font-size: 16px;
            line-height: 1.5;
            text-align: justify;
        }

        .social-icons {
            text-align: center;
        }

        .social-icons a {
            color: #333;
            margin: 0 10px;
            font-size: 24px;
            text-decoration: none;
        }
    </style>
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>

<body>
    <header class="main-header">
        <nav class="nav">
            <img src="imgs/logo.png" width="60" height="60">
            <a href="index.php">Inicio</a>
            <a href="contacto.php">Sobre Nosotros</a>
            <a href="menu.php">Menú</a>
            <a href="reservaciones.php">
                Reservaciones
            </a>
            <input type="text" placeholder="Buscar" id="search">
        </nav>
    </header>

    <div class="container">
        <h1>Sobre Nosotros - Freaky Food El Salvador</h1>
        <p class="company-info">Bienvenidos a Freaky Food, un rincón gastronómico único en El Salvador donde la creatividad se une con la pasión por la comida para ofrecerte una experiencia culinaria verdaderamente fuera de lo común. En Freaky Food, no solo alimentamos tu cuerpo, sino también tu espíritu aventurero y curioso.</p>
        <p class="company-info">Nuestra Historia: Freaky Food nació de una idea audaz y apasionada de llevar la comida a un nivel completamente nuevo en El Salvador. Fundado por un grupo de amigos amantes de la comida, Freaky Food se ha convertido en un lugar icónico que fusiona lo extraordinario con lo delicioso. Desde nuestro comienzo, hemos trabajado incansablemente para explorar nuevos horizontes culinarios y ofrecer platos únicos que sorprendan y deleiten a nuestros comensales.</p>
        <p class="company-info">Nuestra Filosofía: En Freaky Food, creemos que la comida no debe ser una experiencia monótona, sino una aventura emocionante. Nuestra filosofía se basa en la innovación, la calidad y la pasión. Cada plato que creamos es una obra de arte culinaria que combina ingredientes frescos y locales con técnicas de cocina vanguardistas. Nos esforzamos por romper barreras y desafiar las expectativas tradicionales de la comida, llevándote en un viaje gastronómico que estimulará todos tus sentidos.</p>
        <p class="company-info">Nuestra Propuesta Gastronómica: Nuestro menú es un escaparate de la diversidad culinaria global. Desde platos inspirados en la cocina asiática hasta creaciones latinoamericanas reinventadas, Freaky Food te invita a explorar sabores y combinaciones inusuales. Ya sea que estés buscando un sushi extravagante con un toque salvadoreño o una hamburguesa gourmet que desafíe tus papilas gustativas, encontrarás algo que te sorprenderá en cada visita.</p>
        <p class="company-info">Nuestro Compromiso con la Sostenibilidad: En Freaky Food, también nos preocupamos por el medio ambiente. Estamos comprometidos con prácticas sostenibles en nuestra cocina, desde la elección de ingredientes locales hasta la reducción de residuos. Creemos en preservar la belleza natural de El Salvador y en contribuir positivamente a la comunidad en la que operamos.</p>
        <p class="company-info">Nuestro Equipo: Nuestro talentoso equipo de chefs y amables camareros está dedicado a brindarte la mejor experiencia posible en Freaky Food. Estamos aquí para hacer que cada visita sea inolvidable y para asegurarnos de que te sientas como en casa en nuestro restaurante poco convencional.</p>
        <p class="company-info">Ven y Únete a la Experiencia Freaky: En Freaky Food, te invitamos a expandir tus horizontes culinarios y a sumergirte en un mundo de sabores únicos y emocionantes. Ya sea que vengas a disfrutar de una cena romántica, una celebración especial o simplemente a satisfacer tu curiosidad gastronómica, te prometemos una experiencia que te dejará deseando volver por más.</p>
    </div>

    <div class="social-icons">
        <a href="https://www.facebook.com/TuEmpresa" target="_blank"><i class="fab fa-facebook"></i></a>
        <a href="https://twitter.com/TuEmpresa" target="_blank"><i class="fab fa-twitter"></i></a>
        <a href="https://www.linkedin.com/company/tuempresa" target="_blank"><i class="fab fa-linkedin"></i></a>
        <a href="https://www.instagram.com/TuEmpresa" target="_blank"><i class="fab fa-instagram"></i></a>
    </div>
</body>

</html>
