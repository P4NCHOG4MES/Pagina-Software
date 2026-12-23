function mostrarSeccion() {
  const section = document.querySelector('.learn');
  if (section && section.getBoundingClientRect().top < window.innerHeight / 1.5) {
    section.classList.add('active');
  }
}

window.addEventListener('scroll', mostrarSeccion);
window.addEventListener('resize', mostrarSeccion);
window.addEventListener('load', mostrarSeccion);
mostrarSeccion();

function quitarResaltado() {
  document.querySelectorAll('.highlight').forEach(marca => {
    const padre = marca.parentNode;
    marca.replaceWith(document.createTextNode(marca.textContent));
    padre.normalize();
  });
}

function buscar() {
  const busqueda = document.getElementById('search').value.trim();
  const resultados = document.getElementById('search-results');
  quitarResaltado();
  resultados.textContent = '';
  if (!busqueda) return;

  const expresion = new RegExp(busqueda.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'gi');
  const recorrido = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
    acceptNode: nodo => nodo.parentElement.closest('script, style, select, header')
      ? NodeFilter.FILTER_REJECT
      : NodeFilter.FILTER_ACCEPT
  });
  const nodos = [];
  while (recorrido.nextNode()) nodos.push(recorrido.currentNode);

  nodos.forEach(nodo => {
    const texto = nodo.textContent;
    const coincidencias = [...texto.matchAll(expresion)];
    if (!coincidencias.length) return;
    const fragmento = document.createDocumentFragment();
    let inicio = 0;
    coincidencias.forEach(coincidencia => {
      const marca = document.createElement('span');
      marca.className = 'highlight';
      marca.textContent = coincidencia[0];
      fragmento.append(texto.slice(inicio, coincidencia.index), marca);
      inicio = coincidencia.index + coincidencia[0].length;
    });
    fragmento.append(texto.slice(inicio));
    nodo.replaceWith(fragmento);
  });

  const primero = document.querySelector('.highlight');
  if (primero) {
    const seccion = primero.closest('.learn');
    if (seccion) seccion.classList.add('active');
    primero.scrollIntoView({ behavior: 'smooth', block: 'center' });
  } else {
    resultados.textContent = 'Sin resultados';
  }
}

const campoBusqueda = document.getElementById('search');
if (campoBusqueda) {
  campoBusqueda.addEventListener('keydown', evento => {
    if (evento.key === 'Enter') buscar();
  });
}

const encuesta = document.getElementById('poo-survey');
if (encuesta) {
  encuesta.addEventListener('submit', evento => {
    evento.preventDefault();
    document.getElementById('survey-message').textContent = '¡Gracias por responder!';
  });
}
