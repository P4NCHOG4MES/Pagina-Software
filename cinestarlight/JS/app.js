document.addEventListener('DOMContentLoaded', function() {
    const datePoints = document.querySelectorAll('.date_type .date_point');
    const timeButtons = document.querySelectorAll('.movie-schedule .time-btn');
    const buyButton = document.getElementById('buy-button');
    
    // Recuperar los datos almacenados en localStorage
    const storedData = JSON.parse(localStorage.getItem('selectedDateData'));
    const selectedTime = localStorage.getItem('selectedTime');
    
    // Marcar el texto correspondiente en .date_type si existe en localStorage
    if (storedData) {
        datePoints.forEach(point => {
            const day = point.previousElementSibling ? point.previousElementSibling.textContent.trim() : '';
            if (point.textContent.trim() === storedData.date && day === storedData.day) {
                point.classList.add('h6_active');
            }
        });
    }
    
    // Marcar el texto correspondiente en .movie-schedule si existe en localStorage
    if (selectedTime) {
        timeButtons.forEach(button => {
            if (button.textContent.trim() === selectedTime) {
                button.classList.add('selected');
                buyButton.classList.remove('hide'); // Asegurarse de que no esté oculto
                buyButton.classList.add('show'); // Mostrar botón comprar con animación
            }
        });
    }

    // Añadir eventos de clic a .date_point
    datePoints.forEach(point => {
        point.addEventListener('click', function() {
            if (point.classList.contains('h6_active')) {
                point.classList.remove('h6_active');
                localStorage.removeItem('selectedDateData');
            } else {
                datePoints.forEach(p => p.classList.remove('h6_active'));
                point.classList.add('h6_active');
                const selectedDay = point.previousElementSibling ? point.previousElementSibling.textContent.trim() : '';
                localStorage.setItem('selectedDateData', JSON.stringify({
                    date: point.textContent.trim(),
                    day: selectedDay,
                    month: "AGO. 2024"
                }));
            }
        });
    });
    
    // Añadir eventos de clic a .time-btn
    timeButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (button.classList.contains('selected')) {
                button.classList.remove('selected');
                localStorage.removeItem('selectedTime');
                buyButton.classList.add('hide'); // Ocultar botón comprar con animación
                buyButton.classList.remove('show'); // Asegurarse de que no esté visible
            } else {
                timeButtons.forEach(btn => btn.classList.remove('selected'));
                button.classList.add('selected');
                localStorage.setItem('selectedTime', button.textContent.trim());
                buyButton.classList.remove('hide'); // Asegurarse de que no esté oculto
                buyButton.classList.add('show'); // Mostrar botón comprar con animación
            }
        });
    });
});
