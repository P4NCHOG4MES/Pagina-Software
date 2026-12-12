window.addEventListener('scroll', () => {
    const section = document.querySelector('.learn');
    const sectionPosition = section.getBoundingClientRect().top;
  
    const screenHeight = window.innerHeight;
  
    if (sectionPosition < screenHeight / 1.5) {
      section.classList.add('active');
    }
  });
  
  function buscar() {
    var busqueda = document.getElementById("search").value;
    var contenido = document.body.innerHTML;

    var expresion = new RegExp(busqueda, "gi");
    var resaltado = contenido.replace(expresion, match => `<span class="highlight">${match}</span>`);
    document.body.innerHTML = resaltado;

    var elementoResaltado = document.querySelector('.highlight');
    if (elementoResaltado) {
      elementoResaltado.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }