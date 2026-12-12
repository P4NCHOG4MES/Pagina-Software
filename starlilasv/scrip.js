// Cambiar entre las vistas de registro e inicio de sesión
const signUpButton = document.getElementById('signUp');
const signInButton = document.getElementById('signIn');
const container = document.querySelector('.container');
const paymentContainer = document.getElementById('payment-container');

let isLoggedIn = false;

signUpButton.addEventListener('click', () => {
    container.classList.add('right-panel-active');
});

signInButton.addEventListener('click', () => {
    container.classList.remove('right-panel-active');
});

function register() {
    const name = document.getElementById('signup-name').value;
    const email = document.getElementById('signup-email').value;
    const password = document.getElementById('signup-password').value;

    if (name && email && password) {
        alert('Registrado exitosamente');
        isLoggedIn = true;
        showPaymentForm();
        // Aquí añadirías el código para enviar los datos al servidor
    } else {
        alert('Por favor, completa todos los campos');
    }
}

function login() {
    const email = document.getElementById('login-email').value;
    const password = document.getElementById('login-password').value;

    if (email && password) {
        alert('Inicio de sesión exitoso');
        isLoggedIn = true;
        showPaymentForm();
        // Aquí añadirías el código para verificar los datos con el servidor
    } else {
        alert('Por favor, completa todos los campos');
    }
}

function showPaymentForm() {
    if (isLoggedIn) {
        paymentContainer.style.display = 'block';
    } else {
        alert('Por favor, inicia sesión o regístrate para continuar con el pago');
    }
}

function pay() {
    const cardName = document.getElementById('card-name').value;
    const cardNumber = document.getElementById('card-number').value;
    const cardExpiry = document.getElementById('card-expiry').value;
    const cardCVV = document.getElementById('card-cvv').value;

    if (cardName && cardNumber && cardExpiry && cardCVV) {
        alert('Pago realizado exitosamente');
        // Aquí añadirías el código para procesar el pago
    } else {
        alert('Por favor, completa todos los campos de pago');
    }
}
