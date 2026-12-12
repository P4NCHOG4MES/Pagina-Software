const searchInput = document.getElementById('search');

searchInput.addEventListener('focus', () => {
  searchInput.style.backgroundColor = '#f5f5f5';
});

searchInput.addEventListener('blur', () => {
  searchInput.style.backgroundColor = '#fff';
});

const slides = document.querySelectorAll('.slide');
let currentSlide = 0;

function showSlide(index) {
  slides.forEach(slide => slide.classList.remove('active'));
  slides[index].classList.add('active');
}

function nextSlide() {
  currentSlide = (currentSlide + 1) % slides.length;
  showSlide(currentSlide);
}

setInterval(nextSlide, 3000); // Cambiar de imagen cada 3 segundos

showSlide(currentSlide);

// Función para agregar un producto al carrito
function addToCart(productName) {
  const cartList = document.getElementById('cart-list');
  const li = document.createElement('li');
  li.innerHTML = `
      ${productName} <button class="remove-item">Vaciar</button>
  `;
  cartList.appendChild(li);

  // Agregar el evento para vaciar un producto
  const removeButton = li.querySelector('.remove-item');
  removeButton.addEventListener('click', () => {
      cartList.removeChild(li);
  });
}

// Evento para vaciar todo el carrito
document.getElementById('empty-cart').addEventListener('click', () => {
  const cartList = document.getElementById('cart-list');
  cartList.innerHTML = '';
});

// Evento para finalizar la compra (simulado)
document.getElementById('checkout').addEventListener('click', () => {
  alert('Compra finalizada. ¡Gracias por su compra!');
});


window.addEventListener("load", function() {
  document.getElementById("loader").classList.toggle("loader2")
    });
    

