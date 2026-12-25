
document.addEventListener('DOMContentLoaded', function () {

    console.log('Skandha Visions website loaded');

});
document.addEventListener('DOMContentLoaded', function () {

    const sortingSections = document.querySelectorAll(
        '.skandha-shop-products .storefront-sorting'
    );

    // Keep the first sorting section at the top
    // Remove duplicate sorting sections below
    sortingSections.forEach(function (section, index) {
        if (index > 0) {
            section.remove();
        }
    });

});
