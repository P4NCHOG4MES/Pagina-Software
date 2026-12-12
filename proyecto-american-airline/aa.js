/* America Airlines - script compartido */
(function () {
  var DESTINOS = [
    ['San Salvador, El Salvador', 'SAL', 0], ['Tokio, Japón', 'TYO', 1180], ['Seyðisfjörður, Islandia', 'EGS', 980],
    ['Parque Nacional Abisko, Suecia', 'KRN', 1020], ['Niza, Francia', 'NCE', 890], ['Copenhague, Dinamarca', 'CPH', 940],
    ['Nápoles, Italia', 'NAP', 870], ['Venecia, Italia', 'VCE', 890], ['Barcelona, España', 'BCN', 820],
    ['Vancouver, Canadá', 'YVR', 560], ['Islas Griegas, Grecia', 'JTR', 960], ['Londres, Reino Unido', 'LHR', 880],
    ['Roma, Italia', 'FCO', 860], ['Lucerna, Suiza', 'ZRH', 930], ['Chefchaouen, Marruecos', 'TNG', 910],
    ['Ámsterdam, Países Bajos', 'AMS', 870], ['Seúl, Corea del Sur', 'ICN', 1250], ['Islas Canarias, España', 'LPA', 850],
    ['Sevilla, España', 'SVQ', 830], ['Cesarea, Israel', 'TLV', 1010], ['Brasilia, Brasil', 'BSB', 620],
    ['Moscú, Rusia', 'SVO', 1050], ['Vilna, Lituania', 'VNO', 960], ['Fráncfort, Alemania', 'FRA', 880],
    ['Madrid, España', 'MAD', 800], ['Pekín, China', 'PEK', 1280], ['Estados Unidos', 'JFK', 430]
  ];
  var CLASES = { 'Turista': 1, 'Turista Premium': 1.55, 'Ejecutiva': 2.4, 'Primera clase': 3.4 };
  window.AA = { destinos: DESTINOS, clases: CLASES };

  function ready(f) { if (document.readyState !== 'loading') f(); else document.addEventListener('DOMContentLoaded', f); }
  function cookie(n) { var m = document.cookie.match(new RegExp('(?:^|; )' + n + '=([^;]*)')); return m ? decodeURIComponent(m[1]) : ''; }
  window.AA.usuario = function () { return cookie('aa_user'); };

  ready(function () {
    /* menú móvil */
    var b = document.querySelector('.burger'), n = document.querySelector('.nav');
    if (b && n) b.addEventListener('click', function () { var o = n.classList.toggle('open'); b.classList.toggle('open', o); b.setAttribute('aria-expanded', o); });
    /* usuario con sesión */
    var u = cookie('aa_user'), cta = document.getElementById('navUser');
    if (u && cta) {
      var nombre = u.indexOf('@') > 0 ? u.split('@')[0] : u;
      cta.textContent = 'Hola, ' + nombre; cta.setAttribute('href', 'compra.php');
      var s = document.createElement('a'); s.className = 'salir'; s.href = 'login/salir.php'; s.textContent = 'Salir';
      cta.parentNode.insertBefore(s, cta.nextSibling);
    }
    /* aparición al hacer scroll */
    var els = document.querySelectorAll('.aparece');
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('v'); io.unobserve(e.target); } }); }, { threshold: .12 });
      els.forEach(function (e) { io.observe(e); });
    } else els.forEach(function (e) { e.classList.add('v'); });
    /* año */
    var y = document.getElementById('anio'); if (y) y.textContent = new Date().getFullYear();
    /* listas de destinos (datalist y selects) */
    document.querySelectorAll('select[data-destinos]').forEach(function (sel) {
      var ph = sel.getAttribute('data-ph');
      if (ph) { var o = document.createElement('option'); o.value = ''; o.textContent = ph; sel.appendChild(o); }
      DESTINOS.forEach(function (d) { var o = document.createElement('option'); o.value = d[0]; o.textContent = d[0] + ' (' + d[1] + ')'; sel.appendChild(o); });
      var def = sel.getAttribute('data-def'); if (def) sel.value = def;
    });
  });
})();
