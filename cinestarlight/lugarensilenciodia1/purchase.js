document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('.inputs input');
    const totalElement = document.querySelector('.total-text');
    const continueBtn = document.getElementById('continue-btn');
    const continueLink = document.getElementById('continue-link');
    const movieTitle = document.querySelector('.head_time h1').textContent;

    inputs.forEach(input => {
        input.addEventListener('input', () => {
            updateTotal();
            toggleContinueButton();
        });
    });

    continueBtn.addEventListener('click', (event) => {
        event.preventDefault();
        storeTicketData();
    });

    function updateTotal() {
        let total = 0;
        inputs.forEach(input => {
            const price = parseFloat(input.getAttribute('data-price'));
            const quantity = parseInt(input.value) || 0;
            total += price * quantity;
        });

        // Añadir cargo por servicio de $0.50 por boleto
        const serviceCharge = 0.50;
        const totalWithServiceCharge = total + (Array.from(inputs).reduce((sum, input) => {
            return sum + (parseInt(input.value) || 0);
        }, 0) * serviceCharge);

        // Actualizar el texto del total
        totalElement.textContent = `Total (IVA incluido): $${totalWithServiceCharge.toFixed(2)}`;
    }

    function toggleContinueButton() {
        const anyInputFilled = Array.from(inputs).some(input => parseInt(input.value) > 0);
        if (anyInputFilled) {
            continueBtn.classList.remove('hide');
            continueBtn.classList.add('show');
        } else {
            continueBtn.classList.remove('show');
            continueBtn.classList.add('hide');
        }
    }

    function storeTicketData() {
        const adultTickets = parseInt(document.getElementById('adult-tickets').value) || 0;
        const childTickets = parseInt(document.getElementById('child-tickets').value) || 0;
        const seniorTickets = parseInt(document.getElementById('senior-tickets').value) || 0;

        const total = parseFloat(totalElement.textContent.split('$')[1]) || 0;

        const ticketData = {
            adultTickets: adultTickets,
            childTickets: childTickets,
            seniorTickets: seniorTickets,
            total: total,
            movieTitle: movieTitle
        };

        localStorage.setItem('ticketData', JSON.stringify(ticketData));

        // Cambiar la URL del enlace aquí
        continueLink.href = "lugarensilencioseats.php"; // Reemplaza con la URL de tu página en Visual Studio
        continueLink.click();
    }
});