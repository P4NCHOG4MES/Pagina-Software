let next = document.querySelector('.next');
let prev = document.querySelector('.prev');

function moveToNext() {
    let slide = document.querySelector('.slide');
    let firstItem = slide.querySelector('.item');
    slide.appendChild(firstItem);
}

function moveToPrev() {
    let slide = document.querySelector('.slide');
    let items = Array.from(slide.querySelectorAll('.item'));
    let lastItem = items.pop();
    slide.insertBefore(lastItem, slide.firstChild);
}

next.addEventListener('click', moveToNext);
prev.addEventListener('click', moveToPrev);

// Inicializar la primera vista

