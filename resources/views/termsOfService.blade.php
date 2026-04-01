<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service - thinkwedid</title>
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
        .tos-container {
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

    <main class="tos-container">
        <aside class="sidebar">
            <ul class="sidebar-nav">
                <li><a href="#introduction" class="active">1. Introduction</a></li>
                <li><a href="#user-accounts">2. User Accounts</a></li>
                <li><a href="#intellectual-property">3. Intellectual Property</a></li>
                <li><a href="#user-conduct">4. User Conduct</a></li>
                <li><a href="#termination">5. Termination</a></li>
                <li><a href="#disclaimers">6. Disclaimers</a></li>
                <li><a href="#liability">7. Limitation of Liability</a></li>
                <li><a href="#changes">8. Changes to Terms</a></li>
                <li><a href="#governing-law">9. Governing Law</a></li>
                <li><a href="#contact">10. Contact Us</a></li>
            </ul>
        </aside>

        <article class="content">
            <h1>Terms of Service</h1>
            <p class="last-updated" id="last-updated-date">Last Updated: October 26, 2023</p>

            <section id="introduction">
                <h2>1. Introduction</h2>
                <p>Welcome to thinkwedid! These Terms of Service ("Terms") govern your use of our website and services (collectively, the "Service"). By accessing or using our Service, you agree to be bound by these Terms.</p>
                <p>If you do not agree to these Terms, you may not use the Service. We reserve the right to modify these terms at any time, so please review them frequently.</p>
            </section>

            <section id="user-accounts">
                <h2>2. User Accounts</h2>
                <p>To access certain features of the Service, you may be required to create an account. You are responsible for safeguarding your account credentials and for all activities that occur under your account. You must notify us immediately of any unauthorized use of your account.</p>
                <p>You agree to provide accurate, current, and complete information during the registration process and to update such information to keep it accurate, current, and complete.</p>
            </section>

            <section id="intellectual-property">
                <h2>3. Intellectual Property</h2>
                <p>The Service and its original content, features, and functionality are and will remain the exclusive property of thinkwedid and its licensors. The Service is protected by copyright, trademark, and other laws of both the United States and foreign countries.</p>
                <p>Our trademarks and trade dress may not be used in connection with any product or service without the prior written consent of thinkwedid.</p>
            </section>
            
            <section id="user-conduct">
                <h2>4. User Conduct</h2>
                <p>You agree not to use the Service for any purpose that is illegal or prohibited by these Terms. You agree not to:</p>
                <ul>
                    <li>Use the Service in any way that could damage, disable, overburden, or impair the Service.</li>
                    <li>Attempt to gain unauthorized access to any part of the Service, other accounts, or computer systems.</li>
                    <li>Upload or transmit viruses, worms, or any other malicious code.</li>
                    <li>Engage in any form of harassment, hate speech, or threatening behavior.</li>
                    <li>Use any automated system, including "robots," "spiders," or "offline readers," to access the Service.</li>
                </ul>
            </section>

            <section id="termination">
                <h2>5. Termination</h2>
                <p>We may terminate or suspend your account and bar access to the Service immediately, without prior notice or liability, for any reason whatsoever, including without limitation if you breach the Terms.</p>
                <p>If you wish to terminate your account, you may simply discontinue using the Service. All provisions of the Terms which by their nature should survive termination shall survive termination, including, without limitation, ownership provisions, warranty disclaimers, indemnity, and limitations of liability.</p>
            </section>
            
            <section id="disclaimers">
                <h2>6. Disclaimers</h2>
                <p>The Service is provided on an "AS IS" and "AS AVAILABLE" basis. The Service is provided without warranties of any kind, whether express or implied, including, but not limited to, implied warranties of merchantability, fitness for a particular purpose, non-infringement, or course of performance.</p>
                <p>thinkwedid does not warrant that the service will function uninterrupted, secure, or available at any particular time or location.</p>
            </section>

            <section id="liability">
                <h2>7. Limitation of Liability</h2>
                <p>In no event shall thinkwedid, nor its directors, employees, partners, agents, suppliers, or affiliates, be liable for any indirect, incidental, special, consequential or punitive damages, including without limitation, loss of profits, data, use, goodwill, or other intangible losses, resulting from your access to or use of or inability to access or use the Service.</p>
            </section>

            <section id="changes">
                <h2>8. Changes to Terms</h2>
                <p>We reserve the right, at our sole discretion, to modify or replace these Terms at any time. If a revision is material, we will provide at least 30 days' notice prior to any new terms taking effect. What constitutes a material change will be determined at our sole discretion.</p>
                <p>By continuing to access or use our Service after any revisions become effective, you agree to be bound by the revised terms.</p>
            </section>
            
            <section id="governing-law">
                <h2>9. Governing Law</h2>
                <p>These Terms shall be governed and construed in accordance with the laws of the State of California, United States, without regard to its conflict of law provisions.</p>
            </section>

            <section id="contact">
                <h2>10. Contact Us</h2>
                <p>If you have any questions about these Terms, please contact us at <a href="mailto:support@thinkwedid.com">support@thinkwedid.com</a>.</p>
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
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Check if the section is reasonably in view
                        if (entry.boundingClientRect.top < window.innerHeight / 2) {
                            activateLink(entry.target.id);
                        }
                    }
                });
            }, { 
                rootMargin: '0px 0px -50% 0px', // Trigger when section is in the top half of the screen
                threshold: 0 
            });

            sections.forEach(section => {
                observer.observe(section);
            });

            // Set the first link as active on initial load
            if (sections.length > 0) {
                 activateLink(sections[0].id);
            }
        });
    </script>
</body>
</html>