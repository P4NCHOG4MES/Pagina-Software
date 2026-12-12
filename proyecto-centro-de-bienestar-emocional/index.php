<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centro de Bienestar Emocional</title>
    <link rel="stylesheet" href="estilos.css">
    <link href='https://unpkg.com/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
<body>
    
    <header class="header" id="inicio">
        <img class="hamburguer" src="img/klipartz.com (1).png" alt="">
        <nav class="menu-navegacion">
                <a href="#inicio">Inicio</a>
                <a href="#servicio">Servicio</a>
                <a href="#galeria">Especialistas</a>
                <a href="#expertos">Nuestra Especialidad</a>
                <a href="reservaciones.php">Contacto</a>
        </nav>
        <div class="contenedor head">
            <h1 class="titulo">Centro de Bienestar Emocional</h1>
            <p class="copy">El Camino hacia la Plenitud Emocional.            </p>
            
        </div>


        
    </header>
    <main>
        <section class="services contenedor" id="servicio">
            <h2 class="subtitulo">Nuestros servicios</h2>
            <div class="contenedor-servicio">
                <img src="https://static.vecteezy.com/system/resources/previews/006/019/738/original/woman-talking-to-psychotherapist-and-crying-male-psychologist-sits-in-a-chair-and-listens-to-the-client-s-problems-and-expresses-support-flat-illustration-vector.jpg" alt="">
                <div class="checklist-servicio">
                    <div class="service">
                        <h3 class="n-service"><span class="number">1</span>Psicoterapia o Consejería</h3>
                        <p> Esto implica sesiones individuales o grupales con terapeutas o consejeros capacitados para abordar problemas emocionales, mentales o de comportamiento.</p>
                    </div>
                    <div class="service">
                        <h3 class="n-service"><span class="number">2</span>Tratamiento de Trastornos del Estado de Ánimo</h3>
                        <p> Se abordan condiciones como la depresión mayor, el trastorno bipolar y otros trastornos relacionados con el estado de ánimo.</p>
                    </div>
                    <div class="service">
                        <h3 class="n-service"><span class="number">3</span>Tratamiento de Trastornos de Ansiedad</h3>
                        <p> Se enfoca en tratar condiciones como el trastorno de ansiedad generalizada, trastornos de pánico, fobias, trastorno obsesivo-compulsivo, etc.</p>
                    </div>
                    <div class="service">
                        <h3 class="n-service"><span class="number">4</span>Tratamiento de Trastornos de la Alimentación:</h3>
                        <p> Se centra en trastornos como la anorexia nerviosa, la bulimia nerviosa y la alimentación compulsiva.</p>
                    </div>
                    <div class="service">
                        <h3 class="n-service"><span class="number">5</span>Intervención en Crisis y Apoyo de Emergencia</h3>
                        <p>Ofrecer ayuda inmediata en situaciones de crisis y facilitar la derivación a otros recursos de emergencia si es necesario.</p>
                    </div>

                    <a href="reservaciones.php" class="boton-inicio">¡Haz tu consulta!</a>

                </div>
            </div>
        </section>
        <section class="gallery" id="galeria">
            <div class="contenedor">
                <h2 class="subtitulo">Especialistas</h2>
                <div class="contenedor-galeria">
                    <img src="https://phantom-telva.unidadeditorial.es/43edb0382146c7243606be0af69e2619/crop/0x49/2044x1199/resize/828/f/jpg/assets/multimedia/imagenes/2020/12/17/16082121368290.jpg" class="img-galeria" alt="Hola">
                    <img src="https://www.psicoactiva.com/wp-content/uploads/blog/2017/12/ursula-perona.jpg" class="img-galeria" alt="">
                    <img src="https://www.psicologoslastablas.com/wp-content/uploads/2018/07/quienes-somos1-650x433.jpg" class="img-galeria" alt="">
                    <img src="https://media.istockphoto.com/id/890317248/es/foto/hombre-entusiasta-feliz-demostrando-su-estado-de-%C3%A1nimo.jpg?s=612x612&w=0&k=20&c=jr8Px06o0Y434aiB7yfCjLphNwoTdNaEzv3aqNItwUM=" class="img-galeria" alt="">
                    <img src="https://img.freepik.com/fotos-premium/foto-perfil-joven-caucasico-sonriente-que-mira-camara-siente-optimista-captura-cabeza-retrato-cerca-hombre-milenario-feliz-que-muestra-dientes-blancos-sanos-inquilino-o-inquilino-satisfecho-servicio_774935-1453.jpg?w=360" class="img-galeria" alt="">
                    <img src="https://media.istockphoto.com/id/1178618686/es/foto/retrato-de-joven.jpg?s=612x612&w=0&k=20&c=Vvo_WuxZ8DzybJgrEwR86cDEW4FEMfzKIyNrtqwkFGY=" class="img-galeria" alt="">
                </div>
            </div>
        </section>
        <div class="imagen-light">
            <img src="img/close.svg" alt="" class="close">
            <img src="" alt="" class="agregar-imagen">
        </div>
        <section class="contenedor" id="expertos">
            <h2 class="subtitulo">Nuestra Especialidad</h2>
            <section class="experts">
                <div class="cont-expert">
                    <img src="https://img.freepik.com/vector-premium/hombre-hablando-ilustracion-vector-plano-psicologo-aislado-sobre-fondo_181313-1393.jpg?w=2000" alt="">
                    <h3 class="n-expert">Psicología de la Salud</h3>
                </div>
                <div class="cont-expert">
                    <img src="https://img.freepik.com/vector-premium/nino-enojado-que-tiene-sesion-psicologia-ilustracion-vectorial-plana-mama-desesperada-sentada-sofa-nino-hijo-hablando-psicologo-psicoterapia-familiar-ayuda-concepto-salud-mental_74855-24310.jpg" alt="">
                    <h3 class="n-expert"></h3>
                    <h3 class="n-expert"></h3>
                    <h3 class="n-expert"></h3>
                    <h3 class="n-expert"></h3>

                    <h3 class="n-expert">Terapia de Pareja y Familia</h3>
                </div>
                <div class="cont-expert">
                    <img src="https://img.freepik.com/vector-gratis/ilustracion-concepto-abstracto-equipo-deportivo-escolar-club-ninos-escuela-deportes-equipo-competitivos-ninos-actividad-extraescolar-torneo-local-ejercicio-atletico_335657-3498.jpg?w=2000" alt="">
                    <h3 class="n-expert">Psicología Deportiva</h3>
                </div>
            </section>
        </section>
    </main>

    <footer id="footer">
        <div class="contenedor footer-content">
                <div class="contact-us">
                    <p>© 2023 Centro de Bienestar Emocional | Proyecto con fines educativos.</p>
                    
                </div>
                <div class="social-media">
                    <a href="https://www.youtube.com/redirect?event=channel_description&redir_token=QUFFLUhqblZ6dE41aVFWRXQ5ZHRwNkdlYVM3akx0Wm1yQXxBQ3Jtc0ttdkpjUFUyM2xzTEstUURQdXpiV2ZkblBuU3NrNW1CTmJKUnpxckhmd3pPY0xjdEZONWhOZUZzUkhXaEdiQ0xzMVhKeTFTX19LMThkdTFIYlJzY3RrYzJucDM1SXEwbXdHcVZRaWFwalJTbDJwT3JlSQ&q=https%3A%2F%2Fwww.facebook.com%2Fmariaelenabadillopsicologia%2F" class="social-media-icon">
                        <i class='bx bxl-facebook'></i>
                    </a>
                    <a href="https://www.youtube.com/@MariaElenaBadillo/about" class="social-media-icon">
                        <i class='bx bxl-youtube' ></i>
                    </a>
                    <a href="https://www.youtube.com/redirect?event=channel_description&redir_token=QUFFLUhqbEJvZ05yTEdZZzhmYkNXQlJPazBmWS1maGFMUXxBQ3Jtc0trSzVsem5NZlRtV1BvdWxSTFppVXU1OG9naXdnNEQtZk5WYXlIMENqMmdRRkQzS2JtSkF4WVg2a3NFV0RMZEZBQV9BbEhiMGF3bDJGbERIaFlwRGtURWVFY2RQdFByUmd6aFRDQ2wzWW56NXZ0ejlIZw&q=https%3A%2F%2Fwww.instagram.com%2Fmaria.elena.badillo%2F" class="social-media-icon">
                        <i class='bx bxl-instagram' ></i>
                        
                    </a>
                    
                </div>
                

                
        </div>
        <div class="line"></div>
    </footer>
    <script src="js/menu.js"></script>
    <script src="js/lightbox.js"></script>
</body>
</html>