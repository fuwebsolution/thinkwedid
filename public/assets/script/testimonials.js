document.addEventListener('DOMContentLoaded', function() {
    // Video Modal Functionality
    const videoThumbnails = document.querySelectorAll('.video-thumbnail');
    const videoModal = document.getElementById('videoModal');
    const videoFrame = document.getElementById('videoFrame');
    const closeModal = document.querySelector('.close-modal');
    
    // Sample video URLs - in a real implementation, these would be actual video URLs
    const videoUrls = {
        'video1': 'https://www.youtube.com/embed/dQw4w9WgXcQ',
        'video2': 'https://www.youtube.com/embed/dQw4w9WgXcQ',
        'video3': 'https://www.youtube.com/embed/dQw4w9WgXcQ'
    };
    
    if (videoThumbnails.length > 0) {
        videoThumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                const videoId = this.getAttribute('data-video-id');
                videoFrame.src = videoUrls[videoId];
                videoModal.style.display = 'flex';
                document.body.style.overflow = 'hidden'; // Prevent scrolling when modal is open
            });
        });
        
        if (closeModal) {
            closeModal.addEventListener('click', function() {
                videoModal.style.display = 'none';
                videoFrame.src = ''; // Stop the video
                document.body.style.overflow = ''; // Re-enable scrolling
            });
        }
        
        // Close modal when clicking outside the content
        window.addEventListener('click', function(event) {
            if (event.target === videoModal) {
                videoModal.style.display = 'none';
                videoFrame.src = '';
                document.body.style.overflow = '';
            }
        });
    }
    
    // Industry Tabs Functionality
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    if (tabButtons.length > 0) {
        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons and panes
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabPanes.forEach(pane => pane.classList.remove('active'));
                
                // Add active class to clicked button
                this.classList.add('active');
                
                // Show corresponding tab pane
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
    }
    
    // Animate stats on scroll
    const statValues = document.querySelectorAll('.stat-value');
    
    function animateStats() {
        statValues.forEach(stat => {
            const value = stat.textContent;
            stat.textContent = '0';
            
            let start = 0;
            const end = parseInt(value.replace(/[^\d.-]/g, ''));
            const duration = 2000;
            const startTime = new Date().getTime();
            
            function updateCount() {
                const currentTime = new Date().getTime();
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                
                let currentValue = Math.floor(progress * end);
                
                if (value.includes('%')) {
                    stat.textContent = currentValue + '%';
                } else if (value.includes('$')) {
                    stat.textContent = '$' + currentValue.toLocaleString();
                } else if (value.includes('/')) {
                    const parts = value.split('/');
                    const decimal = parseFloat(parts[0]);
                    stat.textContent = (progress * decimal).toFixed(1) + '/' + parts[1];
                } else {
                    stat.textContent = currentValue.toLocaleString() + '+';
                }
                
                if (progress < 1) {
                    requestAnimationFrame(updateCount);
                } else {
                    stat.textContent = value;
                }
            }
            
            requestAnimationFrame(updateCount);
        });
    }
    
    // Use Intersection Observer to trigger animation when stats are in view
    if ('IntersectionObserver' in window && statValues.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateStats();
                    observer.disconnect(); // Only animate once
                }
            });
        }, { threshold: 0.1 });
        
        observer.observe(document.querySelector('.testimonial-stats'));
    } else if (statValues.length > 0) {
        // Fallback for browsers that don't support Intersection Observer
        window.addEventListener('load', animateStats);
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