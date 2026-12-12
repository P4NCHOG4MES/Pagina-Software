// Expandir producto al pasar el cursor sobre él
const products = document.querySelectorAll('.product');
products.forEach(product => {
  product.addEventListener('mouseover', () => {
    product.style.transform = 'scale(1.05)';
  });

  product.addEventListener('mouseout', () => {
    product.style.transform = 'scale(1)';
  });
});

window.addEventListener("load", function() {
  document.getElementById("loader").classList.toggle("loader2")
    });
