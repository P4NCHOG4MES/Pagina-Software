<?php

    session_start();

    if(!isset($_SESSION['usuario'])){
        echo'
            <script>
                alert("Por favor debes iniciar sesión");
                window.location = "./sesion.php";
            </script>     
        ';
        session_destroy();
        die();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">
    <link rel="stylesheet" type="text/css" href="CSS\servicios.css">
    <title>Nuestros Servicios</title>
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>
    <header>
        <img src="imagenes\logo.jpeg" alt="Logo del Centro Médico">
        <h1>Clínica San Lucas</h1>
        <nav>
            <ul>
                <li><a href="inicio.php">Inicio</a></li>
                <li><a href="nosotros.php">Acerca de Nostros</a></li>
                <li><a href="servicios.php">Nuestros Servicios</a></li>
                <li><a href="contactanos.php">Contáctanos</a></li>
                <li><a href="citas.php">Citas</a></li>
                <li><a href="medicos.php">Médicos</a></li>
                <li class="destacado"><a href="inicio_.php">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>
    <br><br>
    <div class="card-container">
    <div class="card">
        <div class="face front">
            <img src="imagenes\general.avif" alt="">
            <h3>Medicina general</h3>
        </div>
        <div class="face back">
            <h3>Medicina general</h3>
            <p>La medicina general se encarga de atender patologías de todas las áreas de la medicina (pediatría, ginecología, medicina interna y cirugía) presentes en toda la población a cualquier edad. 
               Es el primer contacto con el profesional de salud. Al evaluar al paciente, el médico general decidirá si la enfermedad requiere la evaluación de un especialista, 
               ya que muchas de ellas pueden tratarse en la consulta general.</p>
            <div class="link">
               
            </div>
        </div>
        </div>
    
        <div class="card">
        <div class="face front">
            <img src="imagenes\Pediatria.jpg" alt="">
            <h3>Pediatría</h3>
        </div>
        <div class="face back">
            <h3>Pediatría</h3>
            <p>Somos una de las clínicas que se ha especializado en servicios de pediatría.
            Atendemos a niños y adolescentes con consultas médicas.</p>
            <div class="link">
                
            </div>
        </div>
        </div>

        <div class="card">
        <div class="face front">
            <img src="imagenes\laboratorio.jpg" alt="">
            <h3>Exámen médico</h3>
        </div>
        <div class="face back">
            <h3>Exámen médico</h3>
            <p>Contamos con laboratorio clínico, realizamos todos los exámenes de laboratorio que necesites, para niños y adultos.</p>
            <div class="link">
                
            </div>
        </div>
         </div>

         <div class="card">
        <div class="face front">
            <img src="imagenes\Otorrinolaringologo_.webp" alt="">
            <h3>Otorrinolaringólogo</h3>
        </div>
        <div class="face back">
            <h3>Otorrinolaringólogo</h3>
            <p>Ofrecemos servicios especializados en otorrinolaringología, dedicados al diagnóstico y tratamiento de enfermedades del oído, 
               nariz, garganta, cabeza y cuello. Nuestro equipo de expertos está capacitado para manejar una amplia gama de condiciones, desde infecciones de oído y 
               problemas de audición hasta sinusitis, trastornos del equilibrio, ronquidos, apnea del sueño y enfermedades de la garganta.
            </p>
            <div class="link">
                
            </div>
        </div>
        </div>

        <div class="card">
        <div class="face front">
            <img src="imagenes\ortopeda_.jpg" alt="">
            <h3>Ortopedia</h3>
        </div>
        <div class="face back">
            <h3>Ortopedia</h3>
            <p>La especialidad de ortopedia se enfoca en el diagnóstico, tratamiento y prevención de enfermedades y lesiones del sistema musculoesquelético, 
               que incluye huesos, articulaciones, ligamentos, tendones y músculos. Estamos capacitados para tratar una amplia variedad de condiciones, 
               desde fracturas y lesiones deportivas hasta artritis, deformidades óseas y problemas de columna.
            </p>
            <div class="link">
                
            </div>
        </div>
        </div>

        <div class="card">
        <div class="face front">
            <img src="imagenes\nutricion_.png" alt="">
            <h3>Nutricionista</h3>
        </div>
        <div class="face back">
            <h3>Nutricionista</h3>
            <p>En nuestra clínica, el servicio de nutriología está dedicado a mejorar la salud y el bienestar a través de la alimentación. 
               Ofrecemos asesoramiento personalizado para ayudarte a alcanzar tus objetivos de salud, ya sea que busques perder peso, 
               manejar una condición médica, mejorar tu rendimiento deportivo o simplemente adoptar hábitos alimenticios más saludables.
            </p>
            <div class="link">
                
            </div>
        </div>
        </div>
    </div>
    <br><br>
    <footer>
        <div class="container">
            <p>&copy; 2024 Clínica Médica. Con fines educativos.</p>
        </div>
    </footer>

</body>
</html>