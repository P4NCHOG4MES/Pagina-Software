// SWIPER JS (SECCION DE TESTIMONIOS)
const swiper = new Swiper('.swiper', {
    scrollbar: {
el: '.swiper-scrollbar',
    draggable: true,
    },
});


const menuBtn = document.querySelector('#menu-btn');
const closeBtn = document.querySelector('#close-btn');
const menu = document.querySelector('nav .container ul');

//MOSTRAR MENU
menuBtn.addEventListener('click', () => {
    menu.style.display = 'block';
    menuBtn.style.display = 'none';
    closeBtn.style.display = 'inline-block';
})

//OCULTAR MENU
closeBtn.addEventListener('click', () => {
    menu.style.display = 'none';
    menuBtn.style.display = 'inline-block';
    closeBtn.style.display = 'none';
})

const navItems = menu.querySelectorAll('li');

const changeActiveItem = () => {
    navItems.forEach(item => {
        const link = item.querySelector('a');
        link.classList.remove('active');
    })
}

//Añadir clase active al item seleccionado
navItems.forEach(item =>{
    const link = item.querySelector('a');
    link.addEventListener('click', () => {
        changeActiveItem();
        link.classList.add('active');
    })
})



// LEER MAS SOBRE
const readMoreBtn = document.querySelector('.read-more');
const readMoreContent =  document.querySelector('.read-more-content');

readMoreBtn.addEventListener('click', () => {
    readMoreContent.classList.toggle('show-content');
    if(readMoreContent.classList.contains('show-content')){
        readMoreBtn.textContent = "Mostrar menos";
    } else {
        readMoreBtn.textContent = "Mostrar más";
    }
})


// MOSTRAR /OCULTAR ITEMS DE HABILIADADES
const skillItems = document.querySelectorAll('section.skills .skill');

skillItems.forEach(skill => {
    skill.querySelector('.head').addEventListener('click', () => {
        skill.querySelector('.items').classList.toggle('show-items');
    })
})


