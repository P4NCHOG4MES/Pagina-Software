document.addEventListener('DOMContentLoaded', function() {
    const filterLinks = document.querySelectorAll('.filter');
    const products = document.querySelectorAll('.product');

    filterLinks.forEach(link => {
        link.addEventListener('click', function(event) {
            event.preventDefault();
            const filter = this.getAttribute('data-filter');

            filterLinks.forEach(link => link.classList.remove('active'));
            this.classList.add('active');

            products.forEach(product => {
                if (filter === 'all' || product.classList.contains(filter)) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        });
    });
});
