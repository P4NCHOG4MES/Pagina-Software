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

