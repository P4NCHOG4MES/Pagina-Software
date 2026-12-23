<?php
session_start();

// Verificar si existe un mensaje de registro exitoso
if (isset($_SESSION['registro_exitoso']) && $_SESSION['registro_exitoso']) {
    $registro_exitoso = true;
    unset($_SESSION['registro_exitoso']); // Limpiar la variable de sesión
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DEVS PORTAL EDUCATIVO</title>
<link rel="website icon" type="png" href="imgs/logo.png" width="90px" height="0px">
<link rel="stylesheet" href="styles.css">
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>
<header class="main-header">
  <nav class="nav">
    <img src="imgs/logo.png" width="90" height="80">
    <a href="index.php">Inicio</a>
    <a href="contacto.php">Contacto</a>
    <a href="cursos.php">Cursos</a>
    <a href="inicioregistro.php">
      <img src="imgs/user.png" width="40" height="40" alt="Inicia sesión">
    </a>
    <input type="text" placeholder="Buscar" id="search">
    <button onclick="buscar()">Buscar</button>
    <div id="search-results"></div>
  </nav>
</header>
<?php if (!empty($registro_exitoso)) { echo '<div class="mensaje-exito"></div>'; } ?>

<section class="info-container">
    <div class="info-content">
      <img src="imgs/robot.png" width="200px" height="200px" alt="Imagen ilustrativa" class="info-image">
      <h2>Aprende Programación Orientada a Objetos (POO) con HTML, CSS y JS desde lo básico hasta lo avanzado de forma sencilla y con ayudas.</h2>
    </div>
  </section>
  <section class="learn">
    <div class="learn-container">
      <div class="learn-content">
        <h2>Lo que aprenderás</h2>
        <ul>
          <p> - Cómo crear objetos (Abstracción).</p>
          <p> - Diferentes tipos de Constructores y cómo manejar la memoria con los Destructores.</p>
          <p> - Encapsulamiento (public, private, protected).</p>
          <p> - Implementación de Seguridad en el código.</p>
          <p> - Herencia   Simple y Herencia   Múltiple.</p>
          <p> - Sobrecarga.</p>
          <p> - Polimorfismo.</p>
          <p> - HAREMOS 2 PROYECTOS SIMULTANEAMENTE: El control de un simulador de unas olimpiadas y el motor de juego para Pokemon pero bien ordenado.</p>
        </ul>
      </div>
    </div>
    </section>

     <section class="info-container1">
    <div class="info-content1">
      <h2>Descripción</h2>
      <p>En este curso de Programación Orientada a Objetos con HTML, CSS y JS aprenderás de forma básica y muy completa todos los conceptos relacionados con los objetos. Este curso dará un recorrido completo desde las características más básicas hasta las más avanzadas, explicado todo con ejemplos y de forma muy sencilla. De hecho a lo largo del curso desarrollaremos 2 proyectos basados en objetos.</p>
      <p>Aprenderás habilidades fundamentales para la programación orientada a objetos como:</p>
      <ul>
        <li>Abstracción</li>
        <li>Constructores por defecto y específicos</li>
        <li>Encapsulamiento</li>
        <li>Atributos y métodos (get, set y otros)</li>
        <li>Herencia Simple y Múltiple</li>
        <li>Sobrecarga</li>
        <li>Polimorfismo</li>
        <li>Optimización de recursos, e implementación de seguridad en el código</li>
      </ul>
      <p>Además, contarás con material didáctico descargable, consejos desde mi experiencia de +15 años programando, todo el código creado durante el curso disponible para ti y ejercicios resueltos, para que entiendas la lógica detrás de cada paso que daremos. No solo se explicará cómo se hace cada cosa, sino también el porqué.</p>
      <p>El curso está dividido en 3 bloques principales abordados a lo largo de las diferentes secciones:</p>
      <ol>
        <li>Objetos</li>
        <p>En este bloque aprenderás a abstraer cualquier elemento de la vida real para ser representado en código con sus correspondientes atributos y métodos.</p>
        <p>También se enseñará cómo hacer un uso correcto del ámbito de los atributos y métodos con public, private y protected, y se explicará de qué forma se puede crear código para hacer un mejor uso de la memoria del dispositivo donde se ejecute el programa.</p>
        <li>Herencia</li>
        <p>En este bloque aprenderás a hacer herencia entre objetos. Se responderán cuestiones sobre cómo organizar los constructores combinadamente y cómo llevar un buen control de las propiedades heredadas y su forma de uso.</p>
        <p>Además, se explicará qué es la sobrecarga y cómo aprovechar esta alternativa.</p>
        <li>Polimorfismo y Herencia múltiple</li>
        <p>Para este último bloque se reservarán los conceptos más avanzados que se comprenderán a través de ejemplos explicados al detalle.</p>
        <p>Se verán casos de creación de herencia múltiple y los desafíos que esto conlleva. También se aprenderá polimorfismo, algo especialmente importante en la programación orientada a objetos.</p>
      </ol>
      <p>Todos los conceptos se explican en detalle, paso a paso y entendiendo el porqué de cada cosa. Así podrás asentar unas correctas bases sobre estos pilares de la programación desde un principio en tu desarrollo profesional.</p>
      <p>Este curso está dirigido a:</p>
      <ul>
        <li>Estudiantes de programación</li>
        <li>Cualquier persona interesada en aprender a programar</li>
      </ul>
      <p>¡Compra el curso y disfruta de todo lo que te está esperando!</p>
      <p>Nos vemos.</p>
      <p>Att: Miguel y Gerson</p>
    </div>
  </section>

  <section class="survey-container">
    <div class="survey">
      <h2>Saberes previos.</h2>
      <form id="poo-survey">
        <fieldset>
          <legend>Preguntas.</legend>
          <label for="edad">Selecciona tu edad:</label><br>
          <select id="edad" name="edad">
            <option value="15">15</option>
            <option value="16">16</option>
            <option value="17">17</option>
            <option value="18">18 o más.</option>

          </select><br><br>
          <label for="poo">¿Cuál es tu experiencia previa con POO?</label><br>
          <select id="poo" name="poo">
            <option value="beginner">Principiante</option>
            <option value="intermediate">Intermedio</option>
            <option value="advanced">Avanzado</option>
          </select><br><br>

          <label for="html">¿Cuál es tu experiencia previa con HTML?</label><br>
          <select id="html" name="html">
            <option value="beginner">Principiante</option>
            <option value="intermediate">Intermedio</option>
            <option value="advanced">Avanzado</option>
          </select><br><br>

          <label for="css">¿Cuál es tu experiencia previa con CSS?</label><br>
          <select id="css" name="css">
            <option value="beginner">Principiante</option>
            <option value="intermediate">Intermedio</option>
            <option value="advanced">Avanzado</option>
          </select><br><br>

          <label for="javascript">¿Cuál es tu experiencia previa con JavaScript?</label><br>
          <select id="javascript" name="javascript">
            <option value="beginner">Principiante</option>
            <option value="intermediate">Intermedio</option>
            <option value="advanced">Avanzado</option>
          </select><br><br>

          <input type="submit" value="Enviar" class="submit-button">
          <p id="survey-message" role="status"></p>
        </fieldset>
      </form>
    </div>
  </section>

  <footer class="main-footer">
    <div class="social-icons">
      <a href="https://wa.me/50370709234"><img src="imgs/wa.png"  alt="WhatsApp"></a>
      <a href="https://www.facebook.com/tupagina"><img src="imgs/fa.png" alt="Facebook"></a>
      <a href="https://www.instagram.com/tuinstagram"><img src="imgs/ig.png" alt="Instagram"></a>
    </div>
  </footer>

<script src="script.js"></script>
</body>
</html>