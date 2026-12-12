document.addEventListener('DOMContentLoaded', function () {
    const prevButton = document.querySelector('.carousel-button.prev');
    const nextButton = document.querySelector('.carousel-button.next');
    const container = document.querySelector('.carousel-container');
    let index = 0;

    function updateSlide() {
        const width = container.querySelector('.carousel-item').offsetWidth;
        container.style.transform = `translateX(${-index * width}px)`;
    }

    nextButton.addEventListener('click', function () {
        index = (index + 1) % container.children.length;
        updateSlide();
    });

    prevButton.addEventListener('click', function () {
        index = (index - 1 + container.children.length) % container.children.length;
        updateSlide();
    });

    setInterval(function () {
        nextButton.click();
    }, 5000);
});
