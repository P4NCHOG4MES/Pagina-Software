<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pedidos.css">
    <title>Pedidos</title>
<script>/*dsw-escala*/(function () { var BASE = 1920, MIN = 0.3, d = document.documentElement, tocados = [], t0; function W() { var i = window.innerWidth || d.clientWidth, s = window.screen && window.screen.width; return (s && 'ontouchstart' in window && i > s) ? s : i; } function ancho() { var b = document.body; return Math.max(d.scrollWidth, b ? b.scrollWidth : 0); } function recortado(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p), o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().width <= w + 1) return true; } return false; } function carrusel(e, cs) { if (cs.transform && cs.transform !== 'none') return true; if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && e.children.length >= 3) return true; if (cs.whiteSpace === 'nowrap' && e.children.length >= 3) return true; return false; } function fueraDeFlujo(e, w) { for (var p = e.parentElement; p && p !== document.body && p !== d; p = p.parentElement) { var s = getComputedStyle(p); if (s.position === 'absolute' || s.position === 'fixed') return true; var o = s.overflowX; if ((o === 'hidden' || o === 'auto' || o === 'scroll' || o === 'clip') && p.getBoundingClientRect().right <= w + 2) return true; } return false; } function anchoReal(w) { var els = document.body.getElementsByTagName('*'), m = 0, i, e, r, cs; for (i = 0; i < els.length; i++) { e = els[i]; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed' || cs.position === 'absolute') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0 || r.right > w * 6 || r.right <= m) continue; if (fueraDeFlujo(e, w)) continue; m = r.right; } return m; } function deshacer() { for (var i = tocados.length - 1; i >= 0; i--) { tocados[i][0].style.cssText = tocados[i][1]; } tocados = []; d.style.zoom = ''; } function tocar(e, css) { tocados.push([e, e.style.cssText]); e.style.cssText += ';' + css; } function grande(w) { d.style.zoom = String(+(w / BASE).toFixed(4)); var els = document.body.getElementsByTagName('*'); for (var i = 0; i < els.length; i++) { if (Math.abs(parseFloat(getComputedStyle(els[i]).width) - w) < 3) tocar(els[i], 'max-width:100%'); } } function pequena(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r, lista = []; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK' || t === 'META') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden') continue; if (t === 'IMG' || t === 'VIDEO' || t === 'IFRAME' || t === 'CANVAS' || t === 'svg') { if (e.getBoundingClientRect().width > w) tocar(e, 'max-width:100%' + ((t === 'IMG' || t === 'VIDEO') ? ';height:auto' : '')); continue; } if ((cs.display === 'flex' || cs.display === 'inline-flex') && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.scrollWidth > e.clientWidth + 2 && (((t === 'UL' || t === 'OL' || t === 'NAV' || t === 'HEADER')) || (cs.overflowX === 'visible' && !recortado(e, w)))) { tocar(e, 'flex-wrap:wrap'); for (var k = 0; k < e.children.length; k++) tocar(e.children[k], 'min-width:0'); } if (cs.position === 'fixed' && (t === 'NAV' || t === 'HEADER') && e.scrollHeight > e.clientHeight + 4 && parseFloat(cs.top) <= 0) { tocar(e, 'position:sticky;top:0;height:auto;min-height:0'); } if ((cs.display === 'flex') && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && w <= 820 && t !== 'UL' && t !== 'NAV') { var hijos = [], sum = 0, cw = e.getBoundingClientRect().width, grandes = 0, q; for (var h = 0; h < e.children.length; h++) { q = e.children[h]; if (q.tagName === 'SCRIPT' || q.tagName === 'STYLE') continue; var qr = q.getBoundingClientRect(); if (qr.width <= 0) continue; hijos.push(qr.width); sum += qr.width; if ((q.textContent || '').trim().length >= 40 || q.querySelector('img,video,canvas,iframe')) grandes++; } if (hijos.length >= 2 && hijos.length <= 4 && cw <= w + 5 && sum >= cw * 0.8 && grandes === hijos.length && Math.max.apply(null, hijos) <= cw * 0.7) { tocar(e, 'flex-direction:column;align-items:stretch'); for (h = 0; h < e.children.length; h++) tocar(e.children[h], 'width:100%;max-width:100%;box-sizing:border-box;flex:none;margin-left:0;margin-right:0'); } } if (t === 'ASIDE' && (cs.position === 'sticky' || cs.position === 'fixed') && w <= 820 && e.getBoundingClientRect().width < w * 0.6) { tocar(e, 'position:static;height:auto;width:100%;max-width:100%'); } if (cs.display === 'grid' && cs.gridTemplateAreas !== 'none' && w <= 600 && cs.gridTemplateColumns.split(' ').length === 2) { tocar(e, 'grid-template-columns:100%;grid-template-areas:none'); for (var g = 0; g < e.children.length; g++) tocar(e.children[g], 'grid-area:auto'); } else if (cs.display === 'grid' && cs.gridTemplateAreas === 'none') { var cols = cs.gridTemplateColumns.split(' ').length; if (cols >= 3 && w <= 820) tocar(e, 'grid-template-columns:repeat(auto-fit,minmax(min(100%,' + (w <= 480 ? 150 : 220) + 'px),1fr))'); else if (cols === 2 && w <= 480) tocar(e, 'grid-template-columns:100%'); } } els = document.body.getElementsByTagName('*'); for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; r = e.getBoundingClientRect(); if (r.right > w + 1 && r.width > 0) lista.push(e); } for (i = 0; i < lista.length; i++) { e = lista[i]; t = e.tagName; cs = getComputedStyle(e); if (cs.position === 'fixed' || cs.display === 'none' || cs.visibility === 'hidden') continue; if (recortado(e, w) && carrusel(e, cs)) continue; if (cs.display === 'flex' && cs.flexWrap === 'nowrap' && (cs.flexDirection === 'row' || cs.flexDirection === 'row-reverse') && e.children.length >= 2 && t !== 'UL') tocar(e, 'flex-wrap:wrap'); if (t === 'TABLE') tocar(e, 'display:block;overflow-x:auto;max-width:100%'); else tocar(e, 'max-width:100%;box-sizing:border-box'); } textos(w); if (ancho() > w + 6) { forzar(w); forzar(w); } var a = ancho(); if (a > w + 6) { var real = anchoReal(w); if (real <= w + 6) { tocar(d, 'overflow-x:hidden'); tocar(document.body, 'overflow-x:hidden'); } else d.style.zoom = String(+Math.max(MIN, w / real).toFixed(4)); } } function textos(w) { var els = document.body.getElementsByTagName('*'), i, j, e, t, cs, r, n, tiene, fs, disp, avail, need, ratio; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'svg' || t === 'IMG' || t === 'SELECT' || t === 'TEXTAREA' || t === 'INPUT') continue; tiene = false; for (j = 0; j < e.childNodes.length; j++) { n = e.childNodes[j]; if (n.nodeType === 3 && n.nodeValue.replace(/\s+/g, '').length > 1) { tiene = true; break; } } if (!tiene) continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.height <= 0) continue; disp = cs.display; var sobra = (disp === 'inline' || disp === 'contents') ? (r.right > w + 1) : (e.scrollWidth > e.clientWidth + 2 || r.right > w + 1); if (!sobra || recortado(e, w + 99999)) continue; avail = (disp === 'inline') ? (w - Math.max(r.left, 0) - 8) : Math.min(e.clientWidth || r.width, w - Math.max(r.left, 0) - 4); need = (disp === 'inline') ? r.width : Math.max(e.scrollWidth, r.width); if (avail < 40 || need <= avail) continue; ratio = avail / need; fs = parseFloat(cs.fontSize); if (ratio >= 0.55 && fs * ratio * 0.97 >= 11) tocar(e, 'font-size:' + (fs * ratio * 0.97).toFixed(1) + 'px;overflow-wrap:anywhere'); else tocar(e, 'overflow-wrap:anywhere;word-break:break-word'); } } function forzar(w) { var els = document.body.getElementsByTagName('*'), i, e, t, cs, r; for (i = 0; i < els.length; i++) { e = els[i]; t = e.tagName; if (t === 'SCRIPT' || t === 'STYLE' || t === 'BR' || t === 'LINK') continue; cs = getComputedStyle(e); if (cs.display === 'none' || cs.visibility === 'hidden' || cs.position === 'fixed') continue; r = e.getBoundingClientRect(); if (r.width <= 0 || r.right <= w + 2) continue; var css = 'max-width:100%;box-sizing:border-box;min-width:0'; if (t === 'IMG' || t === 'VIDEO') css += ';height:auto'; if (t === 'PRE') css += ';white-space:pre-wrap'; if (cs.display === 'flex' || cs.display === 'inline-flex') css += ';flex-wrap:wrap'; tocar(e, css); } } function ajustar() { try { if (!document.body) return; deshacer(); var w = W(); if (w > BASE) grande(w); else if (w <= 1100) pequena(w); } catch (x) {} } function pronto() { clearTimeout(t0); t0 = setTimeout(ajustar, 120); } if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ajustar); else ajustar(); window.addEventListener('load', function () { ajustar(); setTimeout(ajustar, 700); }); window.addEventListener('resize', pronto); window.addEventListener('orientationchange', pronto); })();</script></head>

<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php" target="_blank">Inicio</a></li>
                <li><a href="menu.php" target="_blank">Menú</a></li>
                <li><a href="contacto.php" target="_blank">Contacto</a></li>
                <li><a href="pedidos.php" target="_blank">Pedidos</a></li>
                <li><a href="sobrenosotros.php" target="_blank">Sobre Nosotros</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1>Envíanos Tus Pedidos</h1>
        <form action="Pedido.php" method="POST">
            <label for="DUI">DUI:</label>
            <input type="text" id="DUI" name="DUI" required>

            <label for="name">Nombre_Cliente:</label>
            <input type="text" id="name" name="Nombre_Cliente" required>

            <label for="sur-name">Apellidos:</label>
            <input type="text" id="sur-name" name="Apellidos" required>

            <label for="phone">Teléfono:</label>
            <input type="number" id="phone" name="phone" required> 

            <label for="direction">Dirección:</label>
            <input type="text" id="direction" name="Dirección" required>

            <label for="product">Nombre_Producto:</label>
            <select id="product" name="Nombre_Producto" required>
                <option value="">Seleccionar Producto</option>
                <option value="Panini de Pollo-2.50">Panini de Pollo - $2.50</option>
                <option value="Sándwich de jamón-3.50">Sándwich de jamón - $3.50</option>
                <option value="Baguette-1.50">Baguette - $1.50</option>
                <option value="Pañuelos-1.00">Pañuelos - $1.00</option>
                <option value="Tartaleta de Frutas-1.00">Tartaleta de Frutas - $1.00</option>
                <option value="Galletas de Mantequilla con Chocolate-2.50">Galletas de Mantequilla con Chocolate - $2.50</option>
                <option value="Galletas De Mantequilla-1.50">Galletas De Mantequilla - $1.50</option>
                <option value="Bagels-1.25">Bagels - $1.25</option>
                <option value="Brownies De Chocolate-1.75">Brownies De Chocolate - $1.75</option>
                <option value="Donas De Chocolate-1.50">Donas De Chocolate - $1.50</option>
                <option value="Té Verde-1.50">Té Verde - $1.50</option>
                <option value="Té Negro-2.00">Té Negro - $2.00</option>
                <option value="Taza De Leche-0.75">Taza De Leche - $0.75</option>
                <option value="Chocolate Caliente-1.50">Chocolate Caliente - $1.50</option>
                <option value="Iced Coffee-2.75">Iced Coffee - $2.75</option>
                <option value="Café Con Leche De Coco-2.50">Café Con Leche De Coco - $2.50</option>
                <option value="Café Vienés-3.00">Café Vienés - $3.00</option>
                <option value="Affogato-3.50">Affogato - $3.50</option>
                <option value="Frappé-2.50">Frappé - $2.50</option>
                <option value="Cold Brew-3.50">Cold Brew - $3.50</option>
                <option value="Flat White-3.50">Flat White - $3.50</option>
                <option value="Café Con Leche-1.00">Café Con Leche - $1.00</option>
                <option value="Café Ristretto-3.50">Café Ristretto - $3.50</option>
                <option value="Café Macchiato-2.50">Café Macchiato - $2.50</option>
                <option value="Café Moca-2.00">Café Moca - $2.00</option>
                <option value="Café Latte-3.50">Café Latte - $3.50</option>
                <option value="Café Capuchino-2.75">Café Capuchino - $2.75</option>
                <option value="Café Americano-3.50">Café Americano - $3.50</option>
                <option value="Café Expreso-1.50">Café Expreso - $1.50</option>
            </select>

            <label for="quantity">Cantidad:</label>
            <input type="number" id="quantity" name="Cantidad_Pedida" required min="1">

            <button type="button" id="add-product">Estimar Factura</button>

            <div class="product-list" id="product-list"></div>

            <label for="total_pay">Total_Pagar:</label>
            <input type="text" id="total_pay" name="Total_Pagar" readonly>

            <button type="submit">Confirmar Pedido</button>
        </form>
    </div>

    <script>
        const addProductButton = document.getElementById('add-product');
        const productList = document.getElementById('product-list');
        const totalPayInput = document.getElementById('total_pay');
        let totalPay = 0;

        function updateTotalPay() {
            totalPayInput.value = totalPay.toFixed(2);
        }

        function addProduct() {
            const productSelect = document.getElementById('product');
            const productValue = productSelect.value;

            if (!productValue) {
                alert('Por favor, selecciona un producto.');
                return;
            }

            const [productName, productPrice] = productValue.split('-');
            const productPriceNum = parseFloat(productPrice) || 0;
            const productQuantity = parseInt(document.getElementById('quantity').value) || 0;

            if (productName && productPriceNum > 0 && productQuantity > 0) {
                const productTotal = productPriceNum * productQuantity;
                totalPay += productTotal;

                const productItem = document.createElement('div');
                productItem.classList.add('product-item');
                productItem.innerHTML = `
                    <span>${productName} - ${productQuantity} x $${productPriceNum.toFixed(2)}</span>
                    <span>Total: $${productTotal.toFixed(2)}</span>
                `;
                productList.appendChild(productItem);

                updateTotalPay();

                // Clear the form fields
                document.getElementById('product').value = '';
                document.getElementById('quantity').value = '';
            } else {
                alert('Por favor, completa todos los campos correctamente.');
            }
        }

        addProductButton.addEventListener('click', addProduct);
    </script>
</body>
</html>
