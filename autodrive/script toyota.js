document.querySelectorAll('.filter').forEach(button => {
    button.addEventListener('click', event => {
        event.preventDefault();
        const filter = button.getAttribute('data-filter');
        document.querySelectorAll('.product').forEach(product => {
            if (filter === 'all' || product.classList.contains(filter)) {
                product.style.display = 'block';
            } else {
                product.style.display = 'none';
            }
        });
    });
});
