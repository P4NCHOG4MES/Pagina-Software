document.addEventListener('DOMContentLoaded', function () {
    // Obtener el objeto ticketData del localStorage y parsearlo
    const ticketData = JSON.parse(localStorage.getItem('ticketData'));

    // Si ticketData existe y contiene los datos necesarios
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

        // Actualizar el texto de la selección de asientos
        const availableSeatsElement = document.getElementById('available-seats');
        availableSeatsElement.innerHTML = `${totalTickets} Tradicionales`;

        // Variable para almacenar los asientos seleccionados
        let selectedSeats = [];

        // Función para manejar la selección de asientos
        function handleSeatClick(event) {
            const seat = event.target;
            if (seat.classList.contains('seat') && !seat.classList.contains('sold') && !seat.classList.contains('disabled')) {
                // Obtener el número de asiento y la letra de fila
                const column = seat.textContent.trim(); // Número de columna
                const rowLabel = seat.parentElement.querySelector('.row-label').textContent.trim(); // Letra de fila

                const seatIdentifier = `${rowLabel}${column}`; // Formato A1, C7, etc.

                // Si el asiento ya está seleccionado, deseleccionarlo
                if (seat.classList.contains('selected')) {
                    seat.classList.remove('selected');
                    selectedSeats = selectedSeats.filter(s => s !== seatIdentifier);
                } else {
                    // Si se ha alcanzado el límite de asientos seleccionados
                    if (selectedSeats.length >= totalTickets) {
                        // Deseleccionar el primer asiento seleccionado
                        const firstSelectedSeat = selectedSeats.shift();
                        const firstSeatElement = Array.from(document.querySelectorAll('.seat')).find(el => el.textContent.trim() === firstSelectedSeat.slice(1) && el.parentElement.querySelector('.row-label').textContent.trim() === firstSelectedSeat.charAt(0));
                        if (firstSeatElement) {
                            firstSeatElement.classList.remove('selected');
                        }
                    }
                    // Seleccionar el nuevo asiento
                    seat.classList.add('selected');
                    selectedSeats.push(seatIdentifier);
                }

                // Mostrar u ocultar el botón de continuar según el número de asientos seleccionados
                const continueBtn = document.getElementById('continue-btn');
                if (selectedSeats.length === totalTickets) {
                    continueBtn.classList.add('show');
                } else {
                    continueBtn.classList.remove('show');
                }
            }
        }

        // Agregar el manejador de eventos a cada asiento
        document.querySelectorAll('.seat').forEach(seat => {
            seat.addEventListener('click', handleSeatClick);
        });

        // Manejador del botón de continuar
        document.getElementById('continue-btn').addEventListener('click', function (event) {
            event.preventDefault(); // Previene el comportamiento por defecto

            // Agregar la información de asientos seleccionados al objeto ticketData
            ticketData.selectedSeats = selectedSeats;
            localStorage.setItem('ticketData', JSON.stringify(ticketData));

            // Redirigir a la nueva página
            window.location.href = 'lugarensilenciouser.php'; // Asegúrate de que el archivo exista en la ruta correcta
        });

        // Inicialmente ocultar el botón de continuar
        document.getElementById('continue-btn').classList.remove('show');
    }
});
