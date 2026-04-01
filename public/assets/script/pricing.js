document.addEventListener('DOMContentLoaded', function() {
    // Pricing toggle functionality
    const billingToggle = document.getElementById('billingToggle');
    const priceElements = document.querySelectorAll('.amount');
    
    if (billingToggle) {
        billingToggle.addEventListener('change', function() {
            priceElements.forEach(element => {
                const monthly = element.getAttribute('data-monthly');
                const annual = element.getAttribute('data-annual');
                
                if (this.checked) {
                    // Annual pricing
                    element.textContent = annual;
                    document.querySelectorAll('.period').forEach(period => {
                        period.textContent = '/month, billed annually';
                    });
                } else {
                    // Monthly pricing
                    element.textContent = monthly;
                    document.querySelectorAll('.period').forEach(period => {
                        period.textContent = '/month';
                    });
                }
            });
        });
    }
    
    // FAQ accordion functionality
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        
        question.addEventListener('click', function() {
            // Close all other items
            faqItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                }
            });
            
            // Toggle current item
            item.classList.toggle('active');
        });
    });
    
    // Testimonial slider functionality
    const testimonialSlides = document.querySelectorAll('.testimonial-slide');
    const navDots = document.querySelectorAll('.nav-dot');
    let currentSlide = 0;
    
    function showSlide(index) {
        // Hide all slides
        testimonialSlides.forEach(slide => {
            slide.style.display = 'none';
        });
        
        // Remove active class from all dots
        navDots.forEach(dot => {
            dot.classList.remove('active');
        });
        
        // Show current slide and activate dot
        testimonialSlides[index].style.display = 'block';
        navDots[index].classList.add('active');
    }
    
    // Initialize slider
    showSlide(currentSlide);
    
    // Add click event to dots
    navDots.forEach((dot, index) => {
        dot.addEventListener('click', function() {
            currentSlide = index;
            showSlide(currentSlide);
        });
    });
    
    // Auto-rotate slides every 5 seconds
    setInterval(function() {
        currentSlide = (currentSlide + 1) % testimonialSlides.length;
        showSlide(currentSlide);
    }, 5000);
    
    // ROI Calculator functionality
    const calculateRoiBtn = document.getElementById('calculateRoi');
    
    if (calculateRoiBtn) {
        calculateRoiBtn.addEventListener('click', function() {
            const companySize = document.getElementById('companySize').value;
            const currentSpend = parseFloat(document.getElementById('currentSpend').value) || 0;
            const saasApps = parseInt(document.getElementById('saasApps').value) || 0;
            const integrationTime = parseInt(document.getElementById('integrationTime').value) || 0;
            
            // Calculate savings based on inputs
            let costSavingsRate = 0;
            switch(companySize) {
                case 'small':
                    costSavingsRate = 0.25; // 25% savings for small companies
                    break;
                case 'medium':
                    costSavingsRate = 0.30; // 30% savings for medium companies
                    break;
                case 'large':
                    costSavingsRate = 0.35; // 35% savings for large companies
                    break;
                case 'enterprise':
                    costSavingsRate = 0.40; // 40% savings for enterprise companies
                    break;
            }
            
            const monthlySavings = currentSpend * costSavingsRate;
            const annualSavings = monthlySavings * 12;
            const timeSaved = integrationTime * saasApps * 0.7; // 70% time savings on integrations
            const productivity = Math.min(30, saasApps * 1.5); // 1.5% productivity increase per app, max 30%
            
            // Calculate ROI
            const annualCost = companySize === 'small' ? 588 : 
                              companySize === 'medium' ? 1188 : 
                              companySize === 'enterprise' ? 2988 : 1188;
            const totalRoi = ((annualSavings - annualCost) / annualCost) * 100;
            
            // Update results
            document.getElementById('monthlySavings').textContent = '$' + monthlySavings.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            document.getElementById('annualSavings').textContent = '$' + annualSavings.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            document.getElementById('timeSaved').textContent = timeSaved.toFixed(0) + ' hours';
            document.getElementById('productivity').textContent = productivity.toFixed(0) + '%';
            document.getElementById('totalRoi').textContent = totalRoi.toFixed(0) + '%';
            
            // Animate the results
            const resultValues = document.querySelectorAll('.result-value');
            resultValues.forEach(value => {
                value.style.animation = 'none';
                setTimeout(() => {
                    value.style.animation = 'pulse 1s';
                }, 10);
            });
        });
    }
    
    // Mobile menu toggle
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    
    if (hamburger) {
        hamburger.addEventListener('click', function() {
            this.classList.toggle('active');
            navLinks.classList.toggle('active');
        });
    }
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            if (this.getAttribute('href') !== '#') {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile menu if open
                    if (hamburger && hamburger.classList.contains('active')) {
                        hamburger.classList.remove('active');
                        navLinks.classList.remove('active');
                    }
                }
            }
        });
    });
});