document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('session-credentials-form');
    const continueBtn = document.getElementById('continue-btn');

    // Evento de entrada para validación en tiempo real
    form.addEventListener('input', function () {
        validateForm();
    });

    // Evento de desenfoque para validar cuando se hace clic fuera del campo
    form.addEventListener('blur', function (event) {
        if (event.target.tagName === 'INPUT') {
            const formGroup = event.target.closest('.form-group');
            formGroup.classList.add('touched');
            validateField(event.target);
        }
    }, true); // El true permite que el evento se capture en fase de captura

    function validateForm() {
        let isValid = true;

        const fields = {
            'first-name': true,
            'last-name': true,
            'email': validateEmail(),
            'phone': validatePhone(),
            'dui': validateDui()
        };

        for (let field in fields) {
            const input = document.getElementById(field);
            const formGroup = input.closest('.form-group');
            if (fields[field]) {
                formGroup.classList.remove('invalid');
                formGroup.classList.add('valid');
            } else {
                formGroup.classList.remove('valid');
                formGroup.classList.add('invalid');
                isValid = false;
            }
        }

        if (isValid) {
            continueBtn.classList.remove('hide');
            continueBtn.classList.add('show');
        } else {
            continueBtn.classList.remove('show');
            continueBtn.classList.add('hide');
        }
    }

    function validateField(input) {
        const field = input.id;
        const formGroup = input.closest('.form-group');

        if (field === 'email') {
            if (!validateEmail()) {
                formGroup.classList.add('invalid');
            } else {
                formGroup.classList.remove('invalid');
            }
        } else if (field === 'phone') {
            if (!validatePhone()) {
                formGroup.classList.add('invalid');
            } else {
                formGroup.classList.remove('invalid');
            }
        } else if (field === 'dui') {
            if (!validateDui()) {
                formGroup.classList.add('invalid');
            } else {
                formGroup.classList.remove('invalid');
            }
        } else {
            if (input.value.trim() === '') {
                formGroup.classList.add('invalid');
            } else {
                formGroup.classList.remove('invalid');
            }
        }
    }

    function validateEmail() {
        const email = document.getElementById('email').value;
        return email.includes('@');
    }

    function validatePhone() {
        const phone = document.getElementById('phone').value;
        return phone.length >= 8;
    }

    function validateDui() {
        const dui = document.getElementById('dui').value;
        return dui.length >= 9;
    }

    // Mostrar información de boletos y butacas
    const ticketData = JSON.parse(localStorage.getItem('ticketData'));
    if (ticketData) {
        const adultTickets = ticketData.adultTickets || 0;
        const childTickets = ticketData.childTickets || 0;
        const seniorTickets = ticketData.seniorTickets || 0;
        const total = ticketData.total || 0; // Obtener el total

        // Calcular el total de boletos
        const totalTickets = adultTickets + childTickets + seniorTickets;

        // Crear el mensaje de boletos con el formato requerido
        let ticketInfo = '';

        if (adultTickets > 0) {
            ticketInfo += `${adultTickets} TRADICIONAL ADULTO<br>`;
        }
        if (childTickets > 0) {
            ticketInfo += `${childTickets} TRADICIONAL NIÑO<br>`;
        }
        if (seniorTickets > 0) {
            ticketInfo += `${seniorTickets} TRADICIONAL 3RA EDAD<br>`;
        }

        // Mostrar el mensaje en el elemento con id 'ticket-info'
        document.getElementById('ticket-info').innerHTML = ticketInfo;

        // Mostrar el total en el elemento con id 'total-text'
        const totalTextElement = document.querySelector('.total-text');
        totalTextElement.textContent = `Total (IVA incluido): $${total.toFixed(2)}`;

        // Mostrar los asientos seleccionados en el elemento con id 'seats-info'
        const selectedSeats = ticketData.selectedSeats || [];
        const seatsInfoElement = document.getElementById('seats-info');
        seatsInfoElement.innerHTML = selectedSeats.join(' - ');
    }

    continueBtn.addEventListener('click', function (event) {
        event.preventDefault(); // Evita comportamientos no deseados
    
        // Actualizar los datos de localStorage con los nuevos valores
        const newUserData = {
            firstName: document.getElementById('first-name').value,
            lastName: document.getElementById('last-name').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            dui: document.getElementById('dui').value
        };
        localStorage.setItem('userData', JSON.stringify(newUserData));
    
        // Enviar los datos actualizados al servidor
        const userData = JSON.parse(localStorage.getItem('userData'));
    
        if (userData) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'insertar_datos.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
            const params = `Nombre=${encodeURIComponent(userData.firstName)}&Apellido=${encodeURIComponent(userData.lastName)}&Email=${encodeURIComponent(userData.email)}&Teléfono=${encodeURIComponent(userData.phone)}&DUI=${encodeURIComponent(userData.dui)}`;
    
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    console.log('Datos enviados correctamente a la base de datos');
                    window.location.href = 'lugarensilenciopay.php';
                }
            };
    
            xhr.send(params);
        } else {
            console.log('No se encontraron datos en el localStorage.');
        }
    });
});
