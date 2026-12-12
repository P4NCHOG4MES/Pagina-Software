/* Carrito de RadioShack (se guarda en el navegador; no necesita base de datos). */
(function () {
  var KEY = 'rs_carrito';
  function leer() { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } }
  function guardar(c) { try { localStorage.setItem(KEY, JSON.stringify(c)); } catch (e) { } badge(); }
  function cantidad() { var n = 0, c = leer(); for (var i = 0; i < c.length; i++) n += c[i].qty; return n; }
  function total() { var t = 0, c = leer(); for (var i = 0; i < c.length; i++) t += c[i].precio * c[i].qty; return Math.round(t * 100) / 100; }
  function dinero(n) { return '$' + (Math.round(n * 100) / 100).toFixed(2); }
  function badge() {
    var els = document.querySelectorAll('.rs-count'), n = cantidad();
    for (var i = 0; i < els.length; i++) els[i].textContent = n;
  }
  function agregar(p) {
    var c = leer(), i;
    for (i = 0; i < c.length; i++) if (c[i].id === p.id) { c[i].qty += 1; guardar(c); return; }
    c.push({ id: p.id, nombre: p.nombre, precio: p.precio, img: p.img, qty: 1 }); guardar(c);
  }
  function cambiar(id, delta) {
    var c = leer();
    for (var i = 0; i < c.length; i++) if (c[i].id === id) { c[i].qty += delta; if (c[i].qty < 1) c.splice(i, 1); break; }
    guardar(c);
  }
  function quitar(id) { guardar(leer().filter(function (x) { return x.id !== id; })); }
  function vaciar() { guardar([]); }
  function aviso(txt) {
    var d = document.createElement('div');
    d.className = 'rs-aviso'; d.textContent = txt; document.body.appendChild(d);
    setTimeout(function () { d.classList.add('rs-aviso-fuera'); }, 1400);
    setTimeout(function () { if (d.parentNode) d.parentNode.removeChild(d); }, 1900);
  }
  window.RS = { leer: leer, agregar: agregar, cambiar: cambiar, quitar: quitar, vaciar: vaciar, total: total, cantidad: cantidad, dinero: dinero };
  document.addEventListener('click', function (e) {
    var b = e.target.closest ? e.target.closest('.rs-add') : null;
    if (!b) return;
    e.preventDefault();
    agregar({ id: b.getAttribute('data-id'), nombre: b.getAttribute('data-nombre'), precio: parseFloat(b.getAttribute('data-precio')), img: b.getAttribute('data-img') });
    aviso('Agregado al carrito: ' + b.getAttribute('data-nombre').slice(0, 40));
  });
  document.addEventListener('DOMContentLoaded', badge);
})();
