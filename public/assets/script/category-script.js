document.addEventListener('DOMContentLoaded', function() {
    // Filter tags functionality
    const filterTags = document.querySelectorAll('.filter-tag');
    
    filterTags.forEach(tag => {
        tag.addEventListener('click', function() {
            // Remove active class from all tags
            filterTags.forEach(t => t.classList.remove('active'));
            
            // Add active class to clicked tag
            this.classList.add('active');
            
            // Here you would typically filter the products based on the selected tag
            // For demo purposes, we'll just log the selected filter
            console.log('Filter selected:', this.textContent);
        });
    });
    
    // Search functionality
    const searchInput = document.querySelector('.search-filter input');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const categoryTitles = document.querySelectorAll('.category-info h2');
            const productTitles = document.querySelectorAll('.product-card h3');
            
            // Simple search implementation for demo purposes
            // In a real application, you would likely use more sophisticated search
            
            // Search in category titles
            categoryTitles.forEach(title => {
                const categorySection = title.closest('.category-section');
                const titleText = title.textContent.toLowerCase();
                
                if (searchTerm === '' || titleText.includes(searchTerm)) {
                    categorySection.style.display = 'block';
                } else {
                    // Check if any products in this category match before hiding
                    const categoryProducts = categorySection.querySelectorAll('.product-card h3');
                    let hasMatch = false;
                    
                    categoryProducts.forEach(product => {
                        if (product.textContent.toLowerCase().includes(searchTerm)) {
                            hasMatch = true;
                        }
                    });
                    
                    categorySection.style.display = hasMatch ? 'block' : 'none';
                }
            });
            
            // Search in product titles
            productTitles.forEach(title => {
                const productCard = title.closest('.product-card');
                const titleText = title.textContent.toLowerCase();
                
                if (searchTerm === '' || titleText.includes(searchTerm)) {
                    productCard.style.display = 'flex';
                } else {
                    productCard.style.display = 'none';
                }
            });
        });
    }
    
    // Sort functionality
    const sortSelect = document.getElementById('sort');
    
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const sortValue = this.value;
            const productGrids = document.querySelectorAll('.product-grid');
            
            productGrids.forEach(grid => {
                const products = Array.from(grid.querySelectorAll('.product-card'));
                
                // Sort products based on selected option
                products.sort((a, b) => {
                    const titleA = a.querySelector('h3').textContent;
                    const titleB = b.querySelector('h3').textContent;
                    const ratingA = parseFloat(a.querySelector('.rating span').textContent.split(' ')[0]);
                    const ratingB = parseFloat(b.querySelector('.rating span').textContent.split(' ')[0]);
                    
                    switch (sortValue) {
                        case 'az':
                            return titleA.localeCompare(titleB);
                        case 'za':
                            return titleB.localeCompare(titleA);
                        case 'popular':
                            return ratingB - ratingA;
                        case 'newest':
                            // For demo purposes, we'll use a random sort for "newest"
                            return Math.random() - 0.5;
                        default:
                            return 0;
                    }
                });
                
                // Remove all products from the grid
                products.forEach(product => product.remove());
                
                // Add sorted products back to the grid
                products.forEach(product => grid.appendChild(product));
            });
        });
    }
    
    // Product card hover effects
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = 'var(--shadow-lg)';
            this.style.borderColor = 'var(--primary-light)';
        });
        
        // card.addEventListener('mouseleave', function() {
        //     this.style.transform = 'translateY(0)';
        //     this.style.boxShadow = var('--shadow-md');
        //     this.style.borderColor = var('--border-color');
        // });
    });
    
    // Newsletter form submission
    const newsletterForm = document.querySelector('.newsletter-form');
    
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const emailInput = this.querySelector('input[type="email"]');
            const email = emailInput.value;
            
            if (email && isValidEmail(email)) {
                // Show success message
                alert('Thank you for subscribing to our newsletter!');
                emailInput.value = '';
            } else {
                // Show error message
                alert('Please enter a valid email address.');
            }
        });
    }
    
    // Email validation helper function
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    // Animation on scroll for product cards
    const animateOnScroll = () => {
        const elements = document.querySelectorAll('.product-card, .category-section');
        
        elements.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const screenPosition = window.innerHeight / 1.3;
            
            if (elementPosition < screenPosition) {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }
        });
    };
    
    // Set initial styles for animation
    document.querySelectorAll('.product-card, .category-section').forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    });
    
    // Run on load and scroll
    window.addEventListener('load', animateOnScroll);
    window.addEventListener('scroll', animateOnScroll);
});