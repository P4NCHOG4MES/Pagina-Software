document.addEventListener('DOMContentLoaded', function () {
    const filters = document.querySelectorAll('.filter');
    const products = document.querySelectorAll('.product');

    filters.forEach(filter => {
        filter.addEventListener('click', function (e) {
            e.preventDefault();

            const filterValue = this.getAttribute('data-filter');

            products.forEach(product => {
                if (filterValue === 'all' || product.classList.contains(filterValue)) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });

            filters.forEach(filter => {
                filter.classList.remove('active');
            });
            this.classList.add('active');
        });
    });
});
