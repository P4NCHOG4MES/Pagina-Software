let loadMoreBtn = document.querySelector('#load-more');
let currentIrem = 8;

loadMoreBtn.onclick = () => {
    let boxes =[...document.querySelectorAll('.box-container .box')];
    for(var i = currentIrem; i < currentIrem + 4; i++) {
        boxes[i].style.display = 'inline-block';
    }
    currentIrem += 4;
    if(currentIrem >= boxes.length) {
        loadMoreBtn.style.display = 'none'
    }
}
    
//carrito 
const carrito = document.getElementById('carrito');
const elementos1 = document.getElementById('lista-1');
const lista = document.querySelector('#lista-carrito tbody');
const vaciarCarritoBtn = document.getElementById('Vaciar-carrito');

cargaEventListeners();

function cargaEventListeners() {
    elementos1.addEventListener('click', comprarelemento);
    carrito.addEventListener('click', eliminarelemento);
    vaciarCarritoBtn.addEventListener('click', vaciarcarrito);
}

function comprarelemento(e) {
    e.preventdefault();
    if(e.target.classlist.contains('agregar-carrito')) {
        const elemento = e.target.parentElement.parentElement;
        leerDatosElementos(elemento);
    }
}


function leerDatosElementos(elemento) {
    const infoElemento = {
        Imagen: elemento.querySelector('img').src,
        titulo: elemento.querySelector('h3').textcontent,
        precio: elemento.querySelector('precio').textcontent,
        id: elemento.querySelector('a').getAttribute('data-id')
    }
    insertarCarrito(infoElemento);
}

function insertarCarrito(elemento) {
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>
            <img src="${elemento.Imagen}" width=100 height=150px >
        </td>
        <td>
            ${elemento.titulo}
        </td>
        <td>
            ${elemento.precio}
        </td>
        <td>
            <a herf="#" class="borrar" data-id="${elemento.id}">x</a>
        </td>
    `;
    lista,appendChild(row);
}

function eliminarelemento(e) {
    e.preventdefault();
    let elemento,
        elementId;

    if(e.target.classlist.contains('borrar')) {
        e.target.parentElement.parentElement.remove();
        elemento = e.targetpar.parentElement.parentElement;
        elementId = elemento.querySelector('a').getAttribute('data-id');
    }

}

function vaciarcarrito() {
    while(lista.firstChild) {
        lista.removeChild(lista.firstChild);
    }
    return false;
}