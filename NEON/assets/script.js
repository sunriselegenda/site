
document.addEventListener('DOMContentLoaded', () => {

    const buttons = document.querySelectorAll('.category-card');
    const products = document.querySelectorAll('.product-card');

    buttons.forEach(button => {

        button.addEventListener('click', () => {

            const selectedCategory = button.dataset.category;

            
            buttons.forEach(btn => {
                btn.classList.remove('active');
            });

            button.classList.add('active');


            products.forEach(product => {

                const productCategory = product.dataset.category;

                if (
                    selectedCategory === 'all' ||
                    productCategory === selectedCategory
                ) {
                    product.style.display = '';
                } else {
                    product.style.display = 'none';
                }

            });

        });

    });

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    products.forEach(product => {
        product.style.opacity = '0';
        product.style.transform = 'translateY(20px)';
        product.style.transition = 'opacity .4s, transform .4s';
        observer.observe(product);
    });

});
