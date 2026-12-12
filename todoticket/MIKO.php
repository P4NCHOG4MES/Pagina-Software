<!DOCTYPE html>
<html lang="en">
    <head>
        <title></title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="miko.css" rel="stylesheet">
        <meta http-equiv="X-UA-Compatible"
        content="IE-edge"/>

    <script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>
    <body>
    <section class="container">
    <div class="wrapper">
        <div class="login-wrapper">
            <div class="login-header">Compra de boleto</div>
            <div class="login-form">
                <br>
                <H1>YOUNG MIKO</H1>
                <form action="ConexionCompra.php" method="POST">
    <div class="input-wrapper">
        <input type="number" id="ticketQuantity" class="input-field" name="ticketQuantity" required>
        <label for="ticketQuantity" class="label">Cantidad de Boletos</label>
    </div><br>
    <div class="input-wrapper">
        <select id="ticketType" class="select-field" nam="ticketType" required>
            <option value="" disabled selected></option>
            <option value="100">ULTRA PLATINUM $100</option>
            <option value="50">V.I.P. $50</option>
        </select>
        <label for="ticketType" class="label">Tipo de Boleto</label>
    </div><br>
    <div class="input-wrapper">
        <input type="text" id="totalPrice" class="input-field" readonly>
        <label for="totalPrice" class="label"></label>
    </div><br>
    <br>
    <div class="input-wrapper">
        <input type="text" id="purchaseDate" class="input-field" readonly>
        <label for="purchaseDate" class="label">Fecha y Hora de Concierto
        8:30-11:59PM<br>14 SEPT</label>
    </div>
    <br><br><br>
    <div class="input-wrapper">
        <select id="paymentMethod" class="select-field" required>
            <option value="" disabled selected></option>
            <option value="Credit Card">Tarjeta de Crédito</option>
        </select>
        <label for="paymentMethod" class="label">Método de Pago</label>
    </div><br>
    <div class="input-wrapper">
        <input type="email" id="email" class="input-field" required>
        <label for="email" class="label">Correo Electrónico</label>
    </div>

    <br>
    <div class="input-wrapper">
    <input type="submit"
    class="input-login"
    value="Pagar">
    </div>
                
    </div>
</div>
        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const selectField = document.getElementById("concert");
    const selectLabel = document.querySelector("label[for='concert']");

    selectField.addEventListener("change", function() {
        if (selectField.value) {
            selectLabel.style.display = "none";
        } else {
            selectLabel.style.display = "block";
        }
    });
});

<!-- Incluir el JavaScript antes del cierre de la etiqueta body -->

document.addEventListener("DOMContentLoaded", function() {
    const ticketQuantity = document.getElementById("ticketQuantity");
    const ticketType = document.getElementById("ticketType");
    const totalPrice = document.getElementById("totalPrice");
    const totalPriceLabel = document.querySelector("label[for='totalPrice']");

    function calculateTotal() {
        const quantity = parseInt(ticketQuantity.value);
        const price = parseInt(ticketType.value);

        if (!isNaN(quantity) && !isNaN(price)) {
                    totalPrice.value = `Total a pagar $${(quantity * price).toFixed(2)}`;
                    totalPriceLabel.style.display = "none";
                } else {
                    totalPrice.value = "$0.00";
                    totalPriceLabel.style.display = "block";
                }
            }
            
            ticketQuantity.addEventListener("input", calculateTotal);
            ticketType.addEventListener("change", calculateTotal);

            const form = document.querySelector(".login-form");
            const purchaseDate = document.getElementById("purchaseDate");
            const paymentMethod = document.getElementById("paymentMethod");
            const email = document.getElementById("email");

            form.addEventListener("submit", function(event) {
                event.preventDefault();
                
                const currentDateTime = new Date().toLocaleString();
                purchaseDate.value = currentDateTime;

                if (email.value && paymentMethod.value) {
                    const confirmationCode = Math.random().toString(36).substr(2, 8).toUpperCase();
                    const purchaseDetails = {
                        concert: selectField.value,
                        quantity: ticketQuantity.value,
                        ticketType: ticketType.options[ticketType.selectedIndex].text,
                        seat: document.getElementById("seat").value,
                        totalPrice: totalPrice.value,
                        purchaseDate: currentDateTime,
                        paymentMethod: paymentMethod.value,
                        email: email.value,
                        confirmationCode: confirmationCode
                    };

                    // Muestra un mensaje de confirmación en una nueva ventana
                    showConfirmationWindow(purchaseDetails);

                    // Enviar correo electrónico con detalles de la compra
                    sendEmail(email.value, purchaseDetails);
                } else {
                    alert("Por favor, completa todos los campos requeridos.");
                }
            });

            function showConfirmationWindow(details) {
                const confirmationWindow = window.open("", "Confirmation", "width=600,height=400");
                confirmationWindow.document.write(`
                        <h1>Compra Realizada</h1>
                        <p><strong>Concierto:</strong> ${details.concert}</p>
                        <p><strong>Cantidad de Boletos:</strong> ${details.quantity}</p>
                        <p><strong>Tipo de Boleto:</strong> ${details.ticketType}</p>
                        <p><strong>Asiento:</strong> ${details.seat}</p>
                        <p><strong>Total a Pagar:</strong> ${details.totalPrice}</p>
                        <p><strong>Fecha y Hora de Compra:</strong> ${details.purchaseDate}</p>
                        <p><strong>Método de Pago:</strong> ${details.paymentMethod}</p>
                        <p><strong>Código de Confirmación:</strong> ${details.confirmationCode}</p>
                `);
            }

            function sendEmail(email, details) {
                const subject = 'Confirmación de Compra de Boletos';
                const body = `
                    Gracias por su compra.
                    
                    Detalles de la compra:
                    - Concierto: ${details.concert}
                    - Cantidad de Boletos: ${details.quantity}
                    - Tipo de Boleto: ${details.ticketType}
                    - Asiento: ${details.seat}
                    - Total a Pagar: ${details.totalPrice}
                    - Fecha y Hora de Compra: ${details.purchaseDate}
                    - Método de Pago: ${details.paymentMethod}
                    - Código de Confirmación: ${details.confirmationCode}
                    
                    Por favor, guarde este correo para futuras referencias.
                `;
                
                // Aquí puedes usar una API de envío de correos electrónicos (por ejemplo, EmailJS, SendGrid, etc.)
                console.log(`Enviar correo a: ${email}`);
                console.log(`Asunto: ${subject}`);
                console.log(`Cuerpo del correo: ${body}`);
            }

});
</script>

<script>
    function processPayment() {
        // Obtiene el valor seleccionado del método de pago
        var paymentMethod = document.getElementById('paymentMethod').value;

        // Corrobora si se ha seleccionado un método de pago
        if (!paymentMethod) {
            alert('Por favor, seleccione un método de pago.');
            return;
        }

        // Simula el procesamiento del pago
        alert('Procesando el pago con el método: ' + paymentMethod);

        // Aquí puedes añadir la lógica para realizar el pago real,
        // como enviar los datos a un servidor, interactuar con una API de pago, etc.
    }
</script>

    </body>
</html>