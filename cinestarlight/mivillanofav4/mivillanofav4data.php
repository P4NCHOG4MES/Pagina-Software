<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirmar compra - Cine Starlight</title>
    <link rel="icon" href="../img/20240812_234431[1].ico">
    <link rel="stylesheet" href="pay.css">
    <style>
        .conf { max-width: 640px; margin: 110px auto 30px; padding: 0 16px; width: 100%; box-sizing: border-box; }
        .conf-card { background: #fff; border-radius: 12px; box-shadow: 0 6px 24px rgba(0,0,0,.14); padding: 24px; box-sizing: border-box; }
        .conf h2 { margin: 0 0 4px; color: #4e237d; text-align: center; }
        .conf .sub { text-align: center; color: #555; margin: 0 0 16px; }
        .conf dl { display: grid; grid-template-columns: max-content 1fr; gap: 8px 16px; margin: 0 0 18px; }
        .conf dt { color: #228b22; font-weight: bold; }
        .conf dd { margin: 0; word-break: break-word; }
        .conf .total { font-size: 20px; color: #4e237d; font-weight: bold; }
        .conf .submit-btn { background: #228b22; color: #fff; border: 0; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; padding: 14px; }
        .conf .btn2 { display: block; text-align: center; margin-top: 10px; padding: 12px; border-radius: 4px; background: #4e237d; color: #fff; text-decoration: none; font-weight: bold; border: 0; width: 100%; cursor: pointer; font-size: 15px; box-sizing: border-box; }
        .conf .msg { text-align: center; min-height: 20px; margin: 12px 0 0; font-size: 14px; }
        .conf .msg.error { color: #b00020; }
        .ok-icono { width: 64px; height: 64px; border-radius: 50%; background: #228b22; color: #fff; font-size: 38px; line-height: 64px; text-align: center; margin: 0 auto 10px; }
        @media print { nav, .no-imprimir { display: none !important; } body { margin: 0; } }
    </style>
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script>
</head>
<body>
    <nav>
        <label class="logo"><a href="../cinestarlight.php">CINE STARLIGHT®</a></label>
        <ul>
            <li><a class="active" href="../cinestarlight.php">PELICULAS</a></li>
            <li><a href="../cartelera.php">CARTELERA</a></li>
            <li><a href="#PREVENTAS">&lrm; &lrm; &lrm; &lrm; &lrm; &lrm;</a></li>
        </ul>
    </nav>

    <main class="conf">
        <section class="conf-card" id="paso1">
            <h2>Confirma tu compra</h2>
            <p class="sub">Revisa los datos y pulsa PAGAR para terminar.</p>
            <dl id="resumen"></dl>
            <button type="button" class="submit-btn" id="submit-btn"><strong>PAGAR</strong></button>
            <p class="msg" id="msg"></p>
        </section>

        <section class="conf-card" id="paso2" hidden>
            <div class="ok-icono">&#10003;</div>
            <h2>&iexcl;Compra confirmada!</h2>
            <p class="sub">Gracias por tu compra. Presenta este boleto en el cine.</p>
            <dl id="boleto"></dl>
            <button type="button" class="btn2 no-imprimir" onclick="window.print()">Imprimir boleto</button>
            <a class="btn2 no-imprimir" href="../cartelera.php">Volver a la cartelera</a>
        </section>
    </main>

<script>
(function () {
    function leer(k, json) { try { var v = localStorage.getItem(k); return json ? JSON.parse(v) : v; } catch (e) { return null; } }
    var ticket = leer('ticketData', true), user = leer('userData', true), hora = leer('selectedTime'), pago = leer('purchaseData', true);
    var resumen = document.getElementById('resumen'), msg = document.getElementById('msg'), btn = document.getElementById('submit-btn');

    function fila(dl, titulo, valor, clase) {
        var dt = document.createElement('dt'), dd = document.createElement('dd');
        dt.textContent = titulo; dd.textContent = valor; if (clase) dd.className = clase;
        dl.appendChild(dt); dl.appendChild(dd);
    }
    if (!ticket) {
        document.getElementById('paso1').innerHTML = '<h2>No hay una compra en curso</h2><p class="sub">Elige una pel&iacute;cula para empezar.</p><a class="btn2" href="../cartelera.php">Ir a la cartelera</a>';
        return;
    }
    var asientos = (ticket.selectedSeats && ticket.selectedSeats.join) ? ticket.selectedSeats.join(', ') : '';
    var nombre = user ? ((user.firstName || '') + ' ' + (user.lastName || '')).trim() : '';
    fila(resumen, 'Pel\u00edcula', ticket.movieTitle || '');
    fila(resumen, 'Funci\u00f3n', hora || '');
    fila(resumen, 'Asientos', asientos);
    if (nombre) fila(resumen, 'Cliente', nombre);
    if (pago && pago.cardholder) fila(resumen, 'Titular', pago.cardholder);
    fila(resumen, 'Total', '$' + (ticket.total != null ? ticket.total : ''), 'total');

    function dos(n) { return String(n).padStart(2, '0'); }
    btn.addEventListener('click', function () {
        var d = new Date();
        var fecha = d.getFullYear() + '-' + dos(d.getMonth() + 1) + '-' + dos(d.getDate()) + ' ' + dos(d.getHours()) + ':' + dos(d.getMinutes()) + ':' + dos(d.getSeconds());
        try { localStorage.setItem('timeData', fecha); } catch (e) { }
        var datos = {
            'Pel\u00edcula': ticket.movieTitle || null,
            ClienteID: user ? user.firstName || null : null,
            Asientos: asientos || null,
            HoraFuncion: hora || null,
            PagoID: pago ? pago.cardholder || null : null,
            PagoTotal: ticket.total != null ? ticket.total : null,
            FechaCompra: fecha
        };
        btn.disabled = true; msg.className = 'msg'; msg.textContent = 'Procesando tu compra...';
        fetch('insertar_final.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(datos) })
            .then(function (r) { return r.text(); })
            .then(function (t) {
                if (/^\s*Datos insertados/i.test(t)) { listo(fecha); }
                else { btn.disabled = false; msg.className = 'msg error'; msg.textContent = 'No se pudo registrar tu compra. Revisa tus datos o int\u00e9ntalo de nuevo.'; }
            })
            .catch(function () { btn.disabled = false; msg.className = 'msg error'; msg.textContent = 'No hay conexi\u00f3n con el servidor. Int\u00e9ntalo de nuevo.'; });
    });

    function listo(fecha) {
        var codigo = 'CS-' + Date.now().toString(36).toUpperCase();
        var b = document.getElementById('boleto');
        fila(b, 'C\u00f3digo', codigo); fila(b, 'Pel\u00edcula', ticket.movieTitle || ''); fila(b, 'Funci\u00f3n', hora || '');
        fila(b, 'Asientos', asientos); if (nombre) fila(b, 'Cliente', nombre);
        fila(b, 'Total pagado', '$' + (ticket.total != null ? ticket.total : ''), 'total'); fila(b, 'Fecha de compra', fecha);
        ['ticketData', 'userData', 'selectedTime', 'purchaseData', 'timeData'].forEach(function (k) { try { localStorage.removeItem(k); } catch (e) { } });
        document.getElementById('paso1').hidden = true; document.getElementById('paso2').hidden = false; window.scrollTo(0, 0);
    }
})();
</script>
</body>
</html>
