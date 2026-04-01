<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - thinkwedid</title>
    <style>
        /* --- Google Font Import --- */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        /* --- Global Resets & Body Styles --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            color: #333;
            line-height: 1.6;
        }

        /* --- Header & Navigation Bar --- */
        .header {
            background-color: #ffffff;
            padding: 1rem 5%;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a202c;
            text-decoration: none;
        }

        .header .nav-links {
            list-style: none;
            display: flex;
            gap: 2rem;
        }

        .header .nav-links a {
            text-decoration: none;
            color: #4a5568;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .header .nav-links a:hover {
            color: #2b6cb0;
        }

        .header .login-button {
            text-decoration: none;
            background-color: #2b6cb0;
            color: #ffffff;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .header .login-button:hover {
            background-color: #2c5282;
        }

        /* --- Main Content Layout --- */
        .policy-container {
            display: flex;
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 5%;
            gap: 4rem;
        }

        /* --- Sticky Sidebar Navigation --- */
        .sidebar {
            flex: 0 0 250px; /* Do not grow, do not shrink, base width 250px */
            position: sticky;
            top: 100px; /* Position relative to the viewport top */
            align-self: flex-start; /* Important for sticky positioning in flexbox */
            height: calc(100vh - 120px);
            overflow-y: auto;
        }

        .sidebar-nav {
            list-style: none;
            border-left: 2px solid #e2e8f0;
        }

        .sidebar-nav li a {
            display: block;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            color: #4a5568;
            font-weight: 500;
            border-left: 2px solid transparent;
            margin-left: -2px; /* Overlap the parent border */
            transition: all 0.3s ease;
        }

        .sidebar-nav li a:hover {
            color: #2b6cb0;
            background-color: #ebf8ff;
        }

        .sidebar-nav li a.active {
            color: #2b6cb0;
            font-weight: 600;
            border-left-color: #2b6cb0;
            background-color: #ebf8ff;
        }

        /* --- Main Content Area --- */
        .content {
            flex: 1; /* Take up the remaining space */
            min-width: 0; /* Prevents flexbox overflow */
        }
        
        .content h1 {
            font-size: 2.5rem;
            color: #1a202c;
            margin-bottom: 0.5rem;
        }

        .last-updated {
            color: #718096;
            margin-bottom: 2.5rem;
            font-size: 0.9rem;
        }

        .content section {
            margin-bottom: 3rem;
            /* scroll-margin-top provides offset for sticky header when jumping to anchors */
            scroll-margin-top: 100px; 
        }

        .content h2 {
            font-size: 1.75rem;
            color: #2d3748;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .content p, .content ul {
            margin-bottom: 1rem;
            color: #4a5568;
        }

        .content ul {
            padding-left: 20px;
        }

        .content li {
            margin-bottom: 0.5rem;
        }
        
        .content strong {
            font-weight: 600;
            color: #2d3748;
        }

        .content a {
            color: #2b6cb0;
            text-decoration: none;
            font-weight: 500;
        }
        
        .content a:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>

    <header class="header">
        <a href="#" class="logo">thinkwedid</a>
        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#">About Us</a></li>
            <li><a href="#">Contact Us</a></li>
        </ul>
        <a href="#" class="login-button">Login</a>
    </header>

    <main class="policy-container">
        <aside class="sidebar">
            <ul class="sidebar-nav">
                <li><a href="#introduction" class="active">1. Introduction</a></li>
                <li><a href="#info-we-collect">2. Information We Collect</a></li>
                <li><a href="#how-we-use-info">3. How We Use Information</a></li>
                <li><a href="#cookies">4. Cookies & Tracking</a></li>
                <li><a href="#data-sharing">5. Data Sharing</a></li>
                <li><a href="#data-security">6. Data Security</a></li>
                <li><a href="#your-rights">7. Your Data Rights</a></li>
                <li><a href="#childrens-privacy">8. Children's Privacy</a></li>
                <li><a href="#policy-changes">9. Changes to This Policy</a></li>
                <li><a href="#contact-us">10. Contact Us</a></li>
            </ul>
        </aside>

        <article class="content">
            <h1>Privacy Policy</h1>
            <p class="last-updated" id="last-updated-date">Last Updated: October 26, 2023</p>

            <section id="introduction">
                <h2>1. Introduction</h2>
                <p>thinkwedid ("we," "our," or "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our website and services (the "Service").</p>
                <p>Please read this privacy policy carefully. If you do not agree with the terms of this privacy policy, please do not access the service.</p>
            </section>

            <section id="info-we-collect">
                <h2>2. Information We Collect</h2>
                <p>We may collect information about you in a variety of ways. The information we may collect via the Service includes:</p>
                <ul>
                    <li><strong>Personal Data:</strong> Personally identifiable information, such as your name, shipping address, email address, and telephone number, that you voluntarily give to us when you register with the Service or when you choose to participate in various activities related to the Service.</li>
                    <li><strong>Usage Data:</strong> Information our servers automatically collect when you access the Service, such as your IP address, your browser type, your operating system, your access times, and the pages you have viewed directly before and after accessing the Service.</li>
                </ul>
            </section>

            <section id="how-we-use-info">
                <h2>3. How We Use Your Information</h2>
                <p>Having accurate information about you permits us to provide you with a smooth, efficient, and customized experience. Specifically, we may use information collected about you via the Service to:</p>
                <ul>
                    <li>Create and manage your account.</li>
                    <li>Email you regarding your account or order.</li>
                    <li>Improve the efficiency and operation of the Service.</li>
                    <li>Monitor and analyze usage and trends to improve your experience with the Service.</li>
                    <li>Notify you of updates to the Service.</li>
                    <li>Prevent fraudulent transactions, monitor against theft, and protect against criminal activity.</li>
                </ul>
            </section>

            <section id="cookies">
                <h2>4. Cookies and Tracking Technologies</h2>
                <p>We may use cookies, web beacons, tracking pixels, and other tracking technologies on the Service to help customize the Service and improve your experience. When you access the Service, your personal information is not collected through the use of tracking technology.</p>
                <p>Most browsers are set to accept cookies by default. You can remove or reject cookies, but be aware that such action could affect the availability and functionality of the Service.</p>
            </section>
            
            <section id="data-sharing">
                <h2>5. Data Sharing and Disclosure</h2>
                <p>We may share information we have collected about you in certain situations. Your information may be disclosed as follows:</p>
                <ul>
                    <li><strong>By Law or to Protect Rights:</strong> If we believe the release of information about you is necessary to respond to legal process, to investigate or remedy potential violations of our policies, or to protect the rights, property, and safety of others.</li>
                    <li><strong>Third-Party Service Providers:</strong> We may share your information with third parties that perform services for us or on our behalf, including data analysis, hosting services, customer service, and marketing assistance.</li>
                    <li><strong>Business Transfers:</strong> We may share or transfer your information in connection with, or during negotiations of, any merger, sale of company assets, financing, or acquisition of all or a portion of our business to another company.</li>
                </ul>
                <p>We do not sell your personal information to third parties.</p>
            </section>

            <section id="data-security">
                <h2>6. Data Security</h2>
                <p>We use administrative, technical, and physical security measures to help protect your personal information. While we have taken reasonable steps to secure the personal information you provide to us, please be aware that despite our efforts, no security measures are perfect or impenetrable, and no method of data transmission can be guaranteed against any interception or other type of misuse.</p>
            </section>
            
            <section id="your-rights">
                <h2>7. Your Data Rights</h2>
                <p>Depending on your location, you may have the following rights regarding your personal information:</p>
                <ul>
                    <li>The right to access – You have the right to request copies of your personal data.</li>
                    <li>The right to rectification – You have the right to request that we correct any information you believe is inaccurate.</li>
                    <li>The right to erasure – You have the right to request that we erase your personal data, under certain conditions.</li>
                    <li>The right to restrict processing – You have the right to request that we restrict the processing of your personal data, under certain conditions.</li>
                </ul>
                <p>To exercise these rights, please contact us using the contact information provided below.</p>
            </section>
            
            <section id="childrens-privacy">
                <h2>8. Children's Privacy</h2>
                <p>Our Service is not intended for use by children under the age of 13. We do not knowingly collect personally identifiable information from children under 13. If we become aware that we have collected personal information from a child under 13, we will take steps to delete such information from our files as soon as possible.</p>
            </section>

            <section id="policy-changes">
                <h2>9. Changes to This Privacy Policy</h2>
                <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last Updated" date. You are advised to review this Privacy Policy periodically for any changes.</p>
            </section>
            
            <section id="contact-us">
                <h2>10. Contact Us</h2>
                <p>If you have questions or comments about this Privacy Policy, please contact us at:</p>
                <p>
                    <strong>thinkwedid</strong><br>
                    Email: <a href="mailto:privacy@thinkwedid.com">privacy@thinkwedid.com</a>
                </p>
            </section>
        </article>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            // Dynamically set the "Last Updated" date to today
            const lastUpdatedElement = document.getElementById('last-updated-date');
            if (lastUpdatedElement) {
                const today = new Date();
                const options = { year: 'numeric', month: 'long', day: 'numeric' };
                lastUpdatedElement.textContent = `Last Updated: ${today.toLocaleDateString('en-US', options)}`;
            }

            // Scrollspy functionality
            const sections = document.querySelectorAll('.content section');
            const navLinks = document.querySelectorAll('.sidebar-nav a');

            const activateLink = (id) => {
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${id}`) {
                        link.classList.add('active');
                    }
                });
            };

            const observer = new IntersectionObserver((entries) => {
                let lastIntersectingEntry = null;
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        lastIntersectingEntry = entry;
                    }
                });
                
                // Only activate the link if we have an intersecting entry
                if (lastIntersectingEntry) {
                     // Check if it's near the top of the viewport
                    if (lastIntersectingEntry.boundingClientRect.top < window.innerHeight / 2) {
                        activateLink(lastIntersectingEntry.target.id);
                    }
                }

            }, { 
                rootMargin: '0px 0px -40% 0px', // Adjust margin to better detect the "current" section
                threshold: 0 
            });

            sections.forEach(section => {
                observer.observe(section);
            });

            // Set the first link as active on initial load
            if (window.scrollY === 0 && sections.length > 0) {
                 activateLink(sections[0].id);
            }
        });
    </script>
</body>
</html>