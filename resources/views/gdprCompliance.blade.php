<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Protection & GDPR Compliance - thinkwedid</title>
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

        .content p, .content ul, .content .disclaimer {
            margin-bottom: 1rem;
            color: #4a5568;
        }
        
        .disclaimer {
            background-color: #fff9e6;
            border-left: 4px solid #f6b93b;
            padding: 1rem;
            font-size: 0.9rem;
            border-radius: 4px;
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
                <li><a href="#commitment" class="active">1. Our Commitment</a></li>
                <li><a href="#compliance-pdpa">2. Compliance with Pakistan's PDPA</a></li>
                <li><a href="#data-subject-rights-pk">3. Your Rights Under PDPA</a></li>
                <li><a href="#compliance-gdpr">4. Compliance with EU GDPR</a></li>
                <li><a href="#data-transfers">5. International Data Transfers</a></li>
                <li><a href="#dpo">6. Data Protection Officer</a></li>
                <li><a href="#contact-us">7. Contact Us</a></li>
            </ul>
        </aside>

        <article class="content">
            <h1>Data Protection & GDPR Compliance</h1>
            <p class="last-updated" id="last-updated-date">Last Updated: October 26, 2023</p>

            <section id="commitment">
                <h2>1. Our Commitment to Data Protection</h2>
                <p>thinkwedid ("we," "our," or "us") is a company based in Pakistan and is dedicated to protecting the personal data of our users. We are committed to processing data in accordance with our legal obligations.</p>
                <p>Our primary compliance framework is Pakistan's <strong>Personal Data Protection Act (PDPA)</strong>. We also recognize the principles of the European Union's <strong>General Data Protection Regulation (GDPR)</strong> and apply them where applicable to individuals residing in the EU whose data we may process.</p>
                <div class="disclaimer">
                    <strong>Disclaimer:</strong> This page provides an overview of our data protection practices and is not a substitute for legal advice. It outlines our compliance approach with both Pakistani and EU regulations.
                </div>
            </section>

            <section id="compliance-pdpa">
                <h2>2. Compliance with Pakistan's Personal Data Protection Act (PDPA)</h2>
                <p>As a Pakistani entity, our data processing activities are governed by the Personal Data Protection Act (PDPA). We adhere to its core principles:</p>
                <ul>
                    <li><strong>Lawful and Transparent Processing:</strong> We process personal data lawfully, fairly, and transparently. We ensure you are informed about how your data is used.</li>
                    <li><strong>Purpose Limitation:</strong> We collect personal data for specified, explicit, and legitimate purposes and do not process it in a manner that is incompatible with those purposes.</li>
                    <li><strong>Data Minimization:</strong> We only collect personal data that is adequate, relevant, and limited to what is necessary for the purpose for which it is processed.</li>
                    <li><strong>Accuracy:</strong> We take reasonable steps to ensure that personal data is accurate and, where necessary, kept up to date.</li>
                    <li><strong>Storage Limitation:</strong> We keep personal data in a form which permits identification of data subjects for no longer than is necessary.</li>
                    <li><strong>Integrity and Confidentiality:</strong> We process personal data securely by using appropriate technical and organizational measures.</li>
                </ul>
            </section>
            
            <section id="data-subject-rights-pk">
                <h2>3. Your Rights as a Data Subject Under PDPA</h2>
                <p>Under Pakistan's PDPA, you (the "data subject") have several rights concerning your personal data. These include:</p>
                <ul>
                    <li><strong>Right to Access:</strong> You have the right to obtain a copy of your personal data that we hold.</li>
                    <li><strong>Right to Rectification:</strong> You have the right to request the correction of inaccurate or incomplete personal data.</li>
                    <li><strong>Right to Erasure (Right to be Forgotten):</strong> You have the right to request the deletion or removal of your personal data where there is no compelling reason for its continued processing.</li>
                    <li><strong>Right to Restrict Processing:</strong> You have the right to block or suppress the processing of your personal data in certain circumstances.</li>
                    <li><strong>Right to Data Portability:</strong> You have the right to obtain and reuse your personal data for your own purposes across different services.</li>
                    <li><strong>Right to Object:</strong> You have the right to object to the processing of your personal data in certain circumstances.</li>
                </ul>
                <p>To exercise any of these rights, please contact our Data Protection Officer.</p>
            </section>

            <section id="compliance-gdpr">
                <h2>4. Compliance with EU General Data Protection Regulation (GDPR)</h2>
                <p>While our primary obligations are under the PDPA, we are committed to protecting the data of all our users. If we offer goods or services to, or monitor the behavior of, individuals located in the European Union, we will comply with the GDPR. </p>
                <p>The rights granted under GDPR are broadly similar to those under the PDPA, including rights of access, rectification, erasure, and portability. If you are an EU resident and believe your GDPR rights are applicable, please contact us, and we will handle your request in accordance with GDPR requirements.</p>
            </section>

            <section id="data-transfers">
                <h2>5. International Data Transfers</h2>
                <p>Your personal data may be processed and stored on servers located outside of Pakistan or the European Economic Area (EEA). This may occur if our service providers are based in other countries.</p>
                <p>When we transfer personal data internationally, we will ensure that appropriate safeguards are in place to protect the data in accordance with the requirements of the PDPA and, where applicable, GDPR. This includes using standard contractual clauses or ensuring the recipient country has an adequate level of data protection.</p>
            </section>

            <section id="dpo">
                <h2>6. Data Protection Officer</h2>
                <p>In compliance with the PDPA, we have appointed a Data Protection Officer (DPO) who is responsible for overseeing our data protection strategy and implementation to ensure compliance with applicable laws.</p>
                <p>Our DPO can be contacted directly with any questions or requests regarding your personal data:</p>
                <p><strong>Email:</strong> <a href="mailto:dpo@thinkwedid.com">dpo@thinkwedid.com</a></p>
            </section>
            
            <section id="contact-us">
                <h2>7. Contact Us</h2>
                <p>If you have any general questions about our data protection policies or this compliance statement, please feel free to contact us at:</p>
                <p><strong>thinkwedid</strong><br>
                   Email: <a href="mailto:support@thinkwedid.com">support@thinkwedid.com</a>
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