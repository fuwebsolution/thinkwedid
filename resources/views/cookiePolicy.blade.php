<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie Policy - thinkwedid</title>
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
                <li><a href="#what-are-cookies" class="active">1. What Are Cookies?</a></li>
                <li><a href="#how-we-use-cookies">2. How We Use Cookies</a></li>
                <li><a href="#types-of-cookies">3. Types of Cookies We Use</a></li>
                <li><a href="#your-choices">4. Your Choices</a></li>
                <li><a href="#third-party-cookies">5. Third-Party Cookies</a></li>
                <li><a href="#policy-changes">6. Changes to This Policy</a></li>
                <li><a href="#contact-us">7. Contact Us</a></li>
            </ul>
        </aside>

        <article class="content">
            <h1>Cookie Policy</h1>
            <p class="last-updated" id="last-updated-date">Last Updated: October 26, 2023</p>

            <section id="what-are-cookies">
                <h2>1. What Are Cookies?</h2>
                <p>Cookies are small text files that are placed on your computer or mobile device by websites that you visit. They are widely used in order to make websites work, or work more efficiently, as well as to provide information to the owners of the site.</p>
                <p>Cookies do not typically contain any information that personally identifies a user, but personal information that we store about you may be linked to the information stored in and obtained from cookies.</p>
            </section>

            <section id="how-we-use-cookies">
                <h2>2. How We Use Cookies</h2>
                <p>We use cookies for a number of different purposes. Some cookies are necessary for technical reasons in order for our Service to operate, and we refer to these as "essential" or "strictly necessary" cookies. Other cookies enable us to track and target the interests of our users to enhance the experience on our Service. We use cookies to:</p>
                <ul>
                    <li>Understand and save user's preferences for future visits.</li>
                    <li>Keep track of advertisements.</li>
                    <li>Compile aggregate data about site traffic and site interactions in order to offer better site experiences and tools in the future.</li>
                    <li>Authenticate users and prevent fraudulent use of user accounts.</li>
                </ul>
            </section>

            <section id="types-of-cookies">
                <h2>3. Types of Cookies We Use</h2>
                <p>The specific types of first and third-party cookies served through our Service and the purposes they perform are described below:</p>
                <ul>
                    <li><strong>Strictly Necessary Cookies:</strong> These cookies are essential for you to browse the website and use its features, such as accessing secure areas of the site. Without these cookies, services like shopping baskets and e-billing cannot be provided.</li>
                    <li><strong>Performance Cookies:</strong> These cookies collect information about how you use our website, e.g., which pages you visit most often. This data may be used to help optimize our website and make it easier for you to navigate.</li>
                    <li><strong>Functionality Cookies:</strong> These cookies allow our website to remember choices you make while browsing. For instance, we may store your geographic location in a cookie to ensure we show you the website localized for your area.</li>
                    <li><strong>Targeting Cookies:</strong> These cookies are used to deliver advertisements more relevant to you and your interests. They are also used to limit the number of times you see an advertisement as well as help measure the effectiveness of the advertising campaign.</li>
                </ul>
            </section>

            <section id="your-choices">
                <h2>4. Your Choices Regarding Cookies</h2>
                <p>You have the right to decide whether to accept or reject cookies. You can exercise your cookie rights by setting your preferences in your web browser.</p>
                <p>Most web browsers allow some control of most cookies through the browser settings. To find out more about cookies, including how to see what cookies have been set, visit <a href="https://www.aboutcookies.org" target="_blank" rel="noopener noreferrer">www.aboutcookies.org</a> or <a href="https://www.allaboutcookies.org" target="_blank" rel="noopener noreferrer">www.allaboutcookies.org</a>.</p>
                <p>Please note that if you choose to reject cookies, you may still use our website though your access to some functionality and areas of our website may be restricted.</p>
            </section>
            
            <section id="third-party-cookies">
                <h2>5. Third-Party Cookies</h2>
                <p>In addition to our own cookies, we may also use various third-parties cookies to report usage statistics of the Service, deliver advertisements on and through the Service, and so on.</p>
                <p>These third parties, such as Google Analytics, may use cookies to collect information about your online activities over time and across different websites. We do not control these third-party cookies, and their use is governed by the privacy policies of the third parties using them.</p>
            </section>

            <section id="policy-changes">
                <h2>6. Changes to This Cookie Policy</h2>
                <p>We may update this Cookie Policy from time to time in order to reflect, for example, changes to the cookies we use or for other operational, legal or regulatory reasons. Please therefore re-visit this Cookie Policy regularly to stay informed about our use of cookies and related technologies.</p>
                <p>The date at the top of this Cookie Policy indicates when it was last updated.</p>
            </section>
            
            <section id="contact-us">
                <h2>7. Contact Us</h2>
                <p>If you have any questions about our use of cookies or other technologies, please email us at <a href="mailto:cookies@thinkwedid.com">cookies@thinkwedid.com</a>.</p>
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