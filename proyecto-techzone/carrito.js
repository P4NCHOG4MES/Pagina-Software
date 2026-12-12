document.addEventListener('DOMContentLoaded', function() {
    const cleanButton = document.getElementById('cleanButton');
    const colourSelect = document.getElementById('colour');

    cleanButton.addEventListener('click', function() {
        colourSelect.selectedIndex = 0;    // Restablece la selección del color
    });
});
let cartItems = 0;
const cartNotification = document.getElementById("cart-notification");
const clearCartButton = document.getElementById("btn-clear-cart");

const addToCartButton = document.querySelector(".btn-add-to-cart");
addToCartButton.addEventListener("click", () => {
  cartItems++;
  updateCartNotification();
  showNotification();
});

clearCartButton.addEventListener("click", () => {
  cartItems = 0;
  updateCartNotification();
  clearNotification();
});

function updateCartNotification() {
  cartNotification.textContent = cartItems;
}

function showNotification() {
  const notification = document.createElement("div");
  notification.className = "notification";
  notification.textContent = "Producto agregado al carrito";
  document.body.appendChild(notification);
  setTimeout(() => {
    notification.remove();
  }, 3000);
}

function clearNotification() {
  const notification = document.querySelector(".notification");
  if (notification) {
    notification.remove();
  }
}
// carrito.js
document.addEventListener("DOMContentLoaded", () => {
  const containerProducts = document.getElementById("container-products");
  const cartTotal = document.getElementById("cart-total");
  const btnClearCart = document.getElementById("btn-clear-cart");
  let cart = [];

  // Función para mostrar los productos en el carrito
  function renderCart() {
    containerProducts.innerHTML = "";

    cart.forEach((product) => {
      const productElement = document.createElement("div");
      productElement.classList.add("product");
      productElement.innerHTML = `
        <img src="${product.image}" alt="${product.name}">
        <h2>${product.name}</h2>
        <p class="price">$${product.price}</p>
      `;
      containerProducts.appendChild(productElement);
    });

    updateTotal();
  }

  // Función para actualizar el total del carrito
  function updateTotal() {
    const total = cart.reduce((acc, product) => acc + product.price, 0);
    cartTotal.textContent = `$${total.toFixed(2)}`;
  }

  // Agregar productos al carrito
  const products = [
    { name: "TECLADO GAMER MECANICO", price: 38, image: "imgs/product8.jpg" },
    { name: "TECLADO GAMER CABLEADO", price: 45, image: "imgs/product2.jpg" },
    { name: "MOUSE GAMER MEETIONG3325", price: 65, image: "imgs/product9.jpg" },
    { name: "ROG PHONE 6D ULTIMATE GAMER", price: 700, image: "imgs/product10.jpg" }
  ];

  products.forEach((product) => {
    const btnAddToCart = document.createElement("button");
    btnAddToCart.textContent = "Añadir al carrito";
    btnAddToCart.addEventListener("click", () => {
      cart.push(product);
      renderCart();
    });

    const productElement = document.createElement("div");
    productElement.classList.add("product");
    productElement.innerHTML = `
      <img src="${product.image}" alt="${product.name}">
      <h2>${product.name}</h2>
      <p class="price">$${product.price}</p>
    `;
    productElement.appendChild(btnAddToCart);
    containerProducts.appendChild(productElement);
  });

  // Vaciar carrito
  btnClearCart.addEventListener("click", () => {
    cart = [];
    renderCart();
  });

  // Inicializar carrito
  renderCart();
});
