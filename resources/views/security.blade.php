<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security - thinkwedid</title>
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
                <li><a href="#commitment" class="active">1. Security Commitment</a></li>
                <li><a href="#data-encryption">2. Data Encryption</a></li>
                <li><a href="#infrastructure">3. Infrastructure Security</a></li>
                <li><a href="#app-security">4. Application Security</a></li>
                <li><a href="#account-security">5. Your Account Security</a></li>
                <li><a href="#compliance">6. Compliance & Audits</a></li>
                <li><a href="#disclosure">7. Responsible Disclosure</a></li>
            </ul>
        </aside>

        <article class="content">
            <h1>Security at thinkwedid</h1>
            <p class="last-updated" id="last-updated-date">Last Updated: October 26, 2023</p>

            <section id="commitment">
                <h2>1. Our Commitment to Security</h2>
                <p>At thinkwedid, the security of your data is our highest priority. We understand that trust is earned, and we are committed to implementing and maintaining robust security measures to protect the information you entrust to us. Our security program is designed to protect the confidentiality, integrity, and availability of our systems and your data.</p>
            </section>

            <section id="data-encryption">
                <h2>2. Data Encryption</h2>
                <p>We employ strong encryption protocols to protect your data both when it is stored on our servers and when it is being transmitted over the internet.</p>
                <ul>
                    <li><strong>Encryption in Transit:</strong> All data transferred between you and our servers is encrypted using industry-standard Transport Layer Security (TLS 1.2 or higher). This protects your information from being intercepted by unauthorized parties.</li>
                    <li><strong>Encryption at Rest:</strong> Your data, including database files and backups, is encrypted on our servers using the AES-256 standard, one of the strongest block ciphers available.</li>
                </ul>
            </section>
            
            <section id="infrastructure">
                <h2>3. Infrastructure Security</h2>
                <p>Our service is hosted on leading cloud infrastructure providers that offer state-of-the-art physical and environmental security. Our infrastructure security practices include:</p>
                <ul>
                    <li><strong>Network Security:</strong> We use firewalls and network access controls to protect against unauthorized access to our production network.</li>
                    <li><strong>System Monitoring:</strong> We continuously monitor our systems for security threats and vulnerabilities and maintain a logging system to detect and investigate potential security incidents.</li>
                    <li><strong>Access Control:</strong> Access to our production environment is strictly limited to a small number of authorized personnel based on the principle of least privilege.</li>
                </ul>
            </section>

            <section id="app-security">
                <h2>4. Application Security</h2>
                <p>We build security into our software development lifecycle to ensure our applications are robust and resilient against modern threats.</p>
                <ul>
                    <li><strong>Secure Coding:</strong> Our developers follow secure coding best practices, including those recommended by the OWASP Top 10, to prevent common web application vulnerabilities.</li>
                    <li><strong>Vulnerability Scanning:</strong> We perform regular automated and manual security scans of our applications to identify and remediate potential vulnerabilities.</li>
                    <li><strong>Third-Party Audits:</strong> We periodically engage independent third-party security firms to conduct penetration tests of our applications and infrastructure.</li>
                </ul>
            </section>

            <section id="account-security">
                <h2>5. Your Account Security</h2>
                <p>While we take extensive measures to secure our systems, you also play a vital role in protecting your account. We encourage all users to:</p>
                <ul>
                    <li><strong>Use a Strong Password:</strong> Create a long, complex, and unique password for your thinkwedid account.</li>
                    <li><strong>Enable Two-Factor Authentication (2FA):</strong> We strongly recommend enabling 2FA for an additional layer of security on your account.</li>
                    <li><strong>Beware of Phishing:</strong> Be cautious of emails or messages asking for your login credentials. We will never ask for your password.</li>
                </ul>
            </section>

            <section id="compliance">
                <h2>6. Compliance & Audits</h2>
                <p>thinkwedid is committed to adhering to industry-standard frameworks and regulations. We conduct regular internal security audits and risk assessments to ensure our controls are effective and up-to-date. Our policies and procedures are designed to align with standards like ISO 27001 and to comply with data protection regulations such as the GDPR and PDPA.</p>
            </section>
            
            <section id="disclosure">
                <h2>7. Responsible Disclosure</h2>
                <p>We value the work of independent security researchers and believe that responsible disclosure is crucial to the security of our services. If you believe you have discovered a security vulnerability in our platform, we encourage you to let us know right away.</p>
                <p>Please share the details of any suspected vulnerability with us by emailing <a href="mailto:security@thinkwedid.com">security@thinkwedid.com</a>. We are committed to working with you to understand and resolve the issue in a timely manner. We ask that you do not publicly disclose the issue until it has been addressed.</p>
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
                
                if (lastIntersectingEntry) {
                    if (lastIntersectingEntry.boundingClientRect.top < window.innerHeight / 2) {
                        activateLink(lastIntersectingEntry.target.id);
                    }
                }

            }, { 
                rootMargin: '0px 0px -40% 0px',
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