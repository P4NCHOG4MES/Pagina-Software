document.addEventListener('input', function () {
    const expiryDateInput = document.getElementById('expirydate');
    const expiryDateError = document.getElementById('expirydate-error');
    let value = expiryDateInput.value;

    // Asegurarse de que solo se ingresen números y el formato sea MM/AA
    value = value.replace(/\D/g, ''); // Elimina caracteres no numéricos
    if (value.length > 4) {
        value = value.slice(0, 4); // Limita a 4 dígitos
    }

    // Añadir un '/' después de los primeros 2 dígitos
    if (value.length > 2) {
        value = value.slice(0, 2) + '/' + value.slice(2);
    }
    expiryDateInput.value = value;

    // Validar el formato MM/AA
    if (!/^\d{2}\/\d{2}$/.test(value)) {
        expiryDateError.textContent = 'Formato inválido. Usa MM/AA.';
        expiryDateInput.parentElement.classList.add('invalid');
        return;
    }

    // Extraer MM y AA
    const [month, year] = value.split('/').map(num => parseInt(num, 10));

    // Validar que el mes esté entre 01 y 12
    if (month < 1 || month > 12) {
        expiryDateError.textContent = 'Mes inválido';
        expiryDateInput.parentElement.classList.add('invalid');
        return;
    }

    // Validar el año y la relación con el mes
    if (year < 24) {
        expiryDateError.textContent = 'TARJETA VENCIDA';
        expiryDateInput.parentElement.classList.add('invalid');
        return;
    }

    // Validar que el mes < 08 y año = 24
    if (month < 8 && year === 24) {
        expiryDateError.textContent = 'TARJETA VENCIDA';
        expiryDateInput.parentElement.classList.add('invalid');
        return;
    }

    // Validar que el año esté entre 24 y 30
    if (year > 30) {
        expiryDateError.textContent = 'Año inválido';
        expiryDateInput.parentElement.classList.add('invalid');
        return;
    }

    // Validar que los últimos dos dígitos del año estén entre 24 y 30
    if (year < 24 || year > 30) {
        expiryDateError.textContent = 'Año inválido';
        expiryDateInput.parentElement.classList.add('invalid');
        return;
    }

    // Si todo está correcto
    expiryDateError.textContent = ''; // Sin error
    expiryDateInput.parentElement.classList.remove('invalid');
});

document.addEventListener('blur', function (event) {
    if (event.target.tagName === 'INPUT') {
        const input = event.target;
        const formGroup = input.closest('.form-group');
        
        if (input.value.trim() === '') {
            formGroup.classList.add('invalid');
        } else {
            formGroup.classList.remove('invalid');
        }
    }
}, true);

document.addEventListener('input', function () {
    const cvvInput = document.getElementById('cvv');
    const cvvError = document.getElementById('cvv-error');
    let value = cvvInput.value;

    // Eliminar caracteres no numéricos y ajustar longitud
    value = value.replace(/\D/g, '').slice(0, 3); // Permitir solo 3 dígitos

    cvvInput.value = value;

    // Validar que solo contenga 3 dígitos
    if (value.length !== 3) {
        cvvError.textContent = 'CVV debe ser de 3 dígitos.';
        cvvInput.parentElement.classList.add('invalid');
    } else {
        cvvError.textContent = ''; // Sin error
        cvvInput.parentElement.classList.remove('invalid');
    }
});

document.addEventListener('input', function () {
    const cardnumberInput = document.getElementById('cardnumber');
    const cardnumberError = document.getElementById('cardnumber-error');
    let value = cardnumberInput.value;

    // Eliminar todos los caracteres no numéricos
    value = value.replace(/\D/g, '');

    // Formatear el valor en grupos de 4 dígitos
    if (value.length > 16) {
        value = value.slice(0, 16); // Limitar a 16 dígitos
    }
    value = value.replace(/(.{4})/g, '$1 '); // Añadir espacio cada 4 dígitos

    cardnumberInput.value = value.trim(); // Eliminar el espacio final si lo hay

    // Validar que solo contenga 16 dígitos
    if (value.replace(/\D/g, '').length !== 16) {
        cardnumberError.textContent = 'Número de tarjeta debe tener 16 dígitos.';
        cardnumberInput.parentElement.classList.add('invalid');
    } else {
        cardnumberError.textContent = ''; // Sin error
        cardnumberInput.parentElement.classList.remove('invalid');
    }
});
