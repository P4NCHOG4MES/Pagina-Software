<?php include("cabecera.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprar - Tinker cars</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .compra { max-width: 1000px; margin: 0 auto; padding: 8rem 1.2rem 3rem; }
        .compra .cols { display: grid; grid-template-columns: 1fr 1.2fr; gap: 2rem; align-items: start; }
        @media (max-width: 800px) { .compra .cols { grid-template-columns: 1fr; } }
        .compra .tarjeta { background: #fff; border-radius: .8rem; box-shadow: 0 .4rem 1.6rem rgba(0,0,0,.15); padding: 1.6rem; }
        .compra .auto img { width: 100%; max-height: 260px; object-fit: cover; border-radius: .6rem; background: #eee; }
        .compra .auto h2 { font-size: 2.2rem; margin: 1rem 0 .3rem; color: #222; }
        .compra .auto .precio { font-size: 2.4rem; color: #0ea5e9; font-weight: bold; }
        .compra .auto a { font-size: 1.5rem; }
        .compra label { display: block; font-size: 1.5rem; font-weight: bold; margin: 1.1rem 0 .4rem; color: #333; }
        .compra input, .compra select, .compra textarea { width: 100%; box-sizing: border-box; padding: 1rem; font-size: 1.6rem; border: .1rem solid #ccc; border-radius: .5rem; font-family: inherit; }
        .compra textarea { min-height: 90px; resize: vertical; }
        .compra .error { color: #b00020; font-size: 1.4rem; min-height: 2rem; margin: .8rem 0 0; }
        .compra .nota { font-size: 1.3rem; color: #666; margin-top: 1.2rem; }
        .compra .ok { text-align: center; }
        .compra .ok .check { width: 6rem; height: 6rem; border-radius: 50%; background: #16a34a; color: #fff; font-size: 3.6rem; line-height: 6rem; margin: 0 auto 1rem; }
        .compra dl { display: grid; grid-template-columns: max-content 1fr; gap: .6rem 1.4rem; text-align: left; font-size: 1.5rem; margin: 1.4rem 0; }
        .compra dt { font-weight: bold; color: #0ea5e9; } .compra dd { margin: 0; word-break: break-word; }
        .compra .acciones { display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; }
        @media print { header, .acciones { display: none !important; } .compra { padding-top: 1rem; } }
    </style>
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script>
</head>
<body>
<section class="compra">
    <h1 class="heading"> <span>Comprar un auto</span> </h1>
    <div class="cols">
        <div class="tarjeta auto" id="auto">
            <img id="foto" src="" alt="">
            <h2 id="nombre"></h2>
            <div class="precio" id="precio"></div>
            <p><a id="detalle" href="productos.php">Ver detalles del auto</a></p>
        </div>
        <div class="tarjeta" id="panel">
            <form id="form" novalidate>
                <label for="auto-sel">Auto</label>
                <select id="auto-sel"></select>
                <label for="nom">Nombre completo</label><input id="nom" type="text" autocomplete="name">
                <label for="cor">Correo electr&oacute;nico</label><input id="cor" type="email" autocomplete="email">
                <label for="tel">Tel&eacute;fono</label><input id="tel" type="tel" autocomplete="tel">
                <label for="ciu">Ciudad o direcci&oacute;n</label><input id="ciu" type="text" autocomplete="street-address">
                <label for="tipo">&iquest;Qu&eacute; quieres hacer?</label>
                <select id="tipo"><option value="">Selecciona</option><option>Comprarlo al contado</option><option>Solicitar financiamiento</option><option>Agendar una prueba de manejo</option></select>
                <label for="msg">Mensaje (opcional)</label><textarea id="msg"></textarea>
                <p class="error" id="error"></p>
                <button class="btn" type="submit">Enviar solicitud</button>
                <p class="nota">P&aacute;gina estudiantil de demostraci&oacute;n: no se realiza ning&uacute;n cobro ni se piden datos de tarjeta.</p>
            </form>
        </div>
    </div>
</section>
<script>
(function () {
  var AUTOS = {1:{n:"BMW Serie 4 2016",p:"$20,000",i:"images/imagen3.jpeg"},2:{n:"Mazda MX-5 Miata 2016",p:"$20,000",i:"images/foto 4.avif"},3:{n:"2009 Pontiac Solsticio",p:"$36,685",i:"images/foto 5.avif"},4:{n:"Porsche Caimán 2007",p:"$1,468,000",i:"images/foto1.avif"},5:{n:"Ferrari F8 Spider 2022",p:"$539,995",i:"images/foto8.jpg"},6:{n:"2014 Porsche 911 Targa 4S",p:"$107,880",i:"images/foto 9.jpg"},7:{n:"BMW Z4 M40i 2020",p:"$47,995",i:"images/foto 10.jpg"},8:{n:"Mercedes-Benz SL 43 AM",p:"$116,085",i:"images/foto 13.jpg"},9:{n:"BMW ALPINA B8 xDrive Gran Coupé",p:"$153,895",i:"images/foto 12.jpg"},10:{n:"2017 Subaru BRZ",p:"$26,315",i:"images/foto 7.avif"}};
  var sel = document.getElementById('auto-sel'), actual = 1;
  Object.keys(AUTOS).forEach(function (k) { var o = document.createElement('option'); o.value = k; o.textContent = AUTOS[k].n + ' - ' + AUTOS[k].p; sel.appendChild(o); });
  function mostrar(k) {
    if (!AUTOS[k]) k = 1; actual = k; sel.value = k;
    var a = AUTOS[k], f = document.getElementById('foto');
    f.src = encodeURI(a.i); f.alt = a.n; f.onerror = function () { f.style.visibility = 'hidden'; }; f.style.visibility = 'visible';
    document.getElementById('nombre').textContent = a.n; document.getElementById('precio').textContent = a.p;
    document.getElementById('detalle').href = k + '.php';
  }
  var q = new URLSearchParams(location.search).get('auto');
  mostrar(AUTOS[q] ? q : 1);
  sel.addEventListener('change', function () { mostrar(sel.value); });
  document.getElementById('form').addEventListener('submit', function (e) {
    e.preventDefault();
    var v = function (id) { return document.getElementById(id).value.trim(); }, err = document.getElementById('error');
    if (!v('nom') || !v('cor') || !v('tel') || !v('ciu') || !v('tipo')) { err.textContent = 'Completa todos los campos obligatorios.'; return; }
    if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v('cor'))) { err.textContent = 'Escribe un correo v\u00e1lido.'; return; }
    var a = AUTOS[actual], codigo = 'TC-' + Date.now().toString(36).toUpperCase();
    var filas = [['C\u00f3digo', codigo], ['Auto', a.n], ['Precio', a.p], ['Nombre', v('nom')], ['Correo', v('cor')], ['Tel\u00e9fono', v('tel')], ['Ciudad o direcci\u00f3n', v('ciu')], ['Solicitud', v('tipo')]];
    if (v('msg')) filas.push(['Mensaje', v('msg')]);
    var dl = document.createElement('dl');
    filas.forEach(function (r) { var dt = document.createElement('dt'), dd = document.createElement('dd'); dt.textContent = r[0]; dd.textContent = r[1]; dl.appendChild(dt); dl.appendChild(dd); });
    var p = document.getElementById('panel'); p.innerHTML = '<div class="ok"><div class="check">&#10003;</div><h2>&iexcl;Solicitud enviada!</h2><p>Gracias por tu inter&eacute;s. Un asesor te contactar&aacute; pronto.</p></div>';
    p.appendChild(dl);
    var ac = document.createElement('div'); ac.className = 'acciones';
    ac.innerHTML = '<button class="btn" type="button" onclick="window.print()">Imprimir</button><a class="btn" href="productos.php">Ver m&aacute;s autos</a>';
    p.appendChild(ac);
    try { var l = JSON.parse(localStorage.getItem('tinker_solicitudes') || '[]'); l.push({ codigo: codigo, auto: a.n, fecha: new Date().toISOString() }); localStorage.setItem('tinker_solicitudes', JSON.stringify(l)); } catch (x) { }
    window.scrollTo(0, 0);
  });
})();
</script>
</body>
</html>
