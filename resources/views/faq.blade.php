@extends('layouts.app')
@section('title', 'FAQ - thinkwedid SaaS Platform')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/style/faq.css') }}">
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Frequently Asked Questions</h1>
            <p>Find answers to common questions about thinkwedid</p>
        </div>
        <div class="shape-divider">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- FAQ Search -->
    <section class="faq-search">
        <div class="container">
            <div class="search-container">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="faqSearch" placeholder="Search for answers...">
                    <button class="search-clear" id="clearSearch">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="search-tags">
                    <span class="search-tag">Getting Started</span>
                    <span class="search-tag">Pricing</span>
                    <span class="search-tag">Integration</span>
                    <span class="search-tag">Security</span>
                    <span class="search-tag">Billing</span>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Categories -->
    <section class="faq-categories">
        <div class="container">
            <div class="categories-grid">
                <a href="#general" class="category-card active">
                    <div class="category-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h3>General</h3>
                    <p>Basic information about thinkwedid</p>
                </a>
                <a href="#features" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Features</h3>
                    <p>Learn about our platform capabilities</p>
                </a>
                <a href="#pricing" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <h3>Pricing</h3>
                    <p>Subscription plans and billing</p>
                </a>
                <a href="#technical" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3>Technical</h3>
                    <p>Integration and implementation</p>
                </a>
                <a href="#security" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Security</h3>
                    <p>Data protection and compliance</p>
                </a>
                <a href="#account" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3>Account</h3>
                    <p>Managing your account</p>
                </a>
            </div>
        </div>
    </section>

    <!-- FAQ Content -->
    <section class="faq-content">
        <div class="container">
            <!-- General FAQs -->
            <div class="faq-section" id="general">
                <div class="section-header">
                    <h2>General Questions</h2>
                    <p>Basic information about thinkwedid</p>
                </div>
                
                <div class="faq-accordion">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What is thinkwedid?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>thinkwedid is a comprehensive SaaS management platform that helps businesses discover, optimize, and manage their software ecosystem. Our platform provides visibility into your SaaS stack, helps eliminate redundant tools, optimizes spending, ensures security compliance, and streamlines the integration between different applications.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How does thinkwedid work?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>thinkwedid works by connecting to your existing systems (like SSO, financial systems, and cloud services) to automatically discover all SaaS applications in use across your organization. Our AI-powered platform then analyzes your usage patterns, identifies optimization opportunities, and provides recommendations for cost savings, security improvements, and workflow enhancements. You can manage all your SaaS applications from a single dashboard, including renewals, user access, and integrations.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Who is thinkwedid for?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>thinkwedid is designed for businesses of all sizes that use multiple SaaS applications. Our platform is particularly valuable for:</p>
                            <ul>
                                <li>IT leaders looking to gain visibility and control over their SaaS ecosystem</li>
                                <li>Finance teams aiming to optimize software spending</li>
                                <li>Security professionals ensuring compliance across all applications</li>
                                <li>Operations managers streamlining workflows and integrations</li>
                                <li>Startups building their tech stack efficiently</li>
                                <li>Enterprise organizations managing hundreds of SaaS applications</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How long does it take to set up thinkwedid?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Most customers can set up thinkwedid and start seeing value within hours. The basic setup takes just minutes – simply create an account and connect your identity provider (like Okta, Google Workspace, or Microsoft 365). For a complete implementation with all integrations, most organizations are fully operational within 1-2 weeks. Our dedicated customer success team will guide you through the entire process.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Is thinkwedid available internationally?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, thinkwedid is available worldwide. Our platform supports multiple languages and currencies, making it suitable for global organizations. We have data centers in North America, Europe, and Asia-Pacific regions to ensure compliance with local data residency requirements.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Features FAQs -->
            <div class="faq-section" id="features">
                <div class="section-header">
                    <h2>Features</h2>
                    <p>Learn about our platform capabilities</p>
                </div>
                
                <div class="faq-accordion">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What are the key features of thinkwedid?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>thinkwedid offers a comprehensive set of features for SaaS management:</p>
                            <ul>
                                <li><strong>Discovery:</strong> Automatically identify all SaaS applications in use across your organization</li>
                                <li><strong>Spend Optimization:</strong> Track and analyze software spending, identify redundancies, and negotiate better contracts</li>
                                <li><strong>Security & Compliance:</strong> Ensure all applications meet your security standards and compliance requirements</li>
                                <li><strong>User Management:</strong> Centralize user access controls and automate onboarding/offboarding processes</li>
                                <li><strong>Integration Hub:</strong> Connect your SaaS applications with one-click integrations</li>
                                <li><strong>AI Recommendations:</strong> Receive personalized suggestions for optimizing your SaaS ecosystem</li>
                                <li><strong>Renewal Management:</strong> Track contract renewals and avoid unexpected expenses</li>
                                <li><strong>Utilization Analytics:</strong> Measure application usage to identify underutilized software</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How does the AI recommendation engine work?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Our AI recommendation engine analyzes your organization's SaaS usage patterns, spending, and requirements to provide personalized suggestions. It leverages data from thousands of companies to identify trends and best practices. The AI continuously learns from your feedback and actions to improve its recommendations over time.</p>
                            <p>The recommendation engine can suggest:</p>
                            <ul>
                                <li>Alternative applications that better meet your needs</li>
                                <li>Opportunities to consolidate redundant tools</li>
                                <li>Optimal pricing plans based on your usage</li>
                                <li>Security enhancements for your SaaS ecosystem</li>
                                <li>Integration opportunities to improve workflows</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Can thinkwedid integrate with my existing systems?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, thinkwedid is designed to integrate seamlessly with your existing systems. We offer pre-built integrations with:</p>
                            <ul>
                                <li><strong>Identity Providers:</strong> Okta, Google Workspace, Microsoft 365, OneLogin, etc.</li>
                                <li><strong>Financial Systems:</strong> QuickBooks, Xero, NetSuite, Expensify, etc.</li>
                                <li><strong>HRIS Systems:</strong> Workday, BambooHR, ADP, etc.</li>
                                <li><strong>Security Tools:</strong> CrowdStrike, SentinelOne, Carbon Black, etc.</li>
                                <li><strong>Collaboration Tools:</strong> Slack, Microsoft Teams, etc.</li>
                            </ul>
                            <p>We also offer an API for custom integrations with your internal systems.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How does thinkwedid help with SaaS discovery?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>thinkwedid uses multiple methods to discover all SaaS applications in your organization:</p>
                            <ul>
                                <li><strong>SSO Integration:</strong> Connects with your identity provider to identify authenticated applications</li>
                                <li><strong>Financial Analysis:</strong> Scans expense reports and financial systems to find SaaS subscriptions</li>
                                <li><strong>Browser Extension:</strong> Optional extension that detects web applications used by employees</li>
                                <li><strong>Network Scanning:</strong> Identifies SaaS applications through network traffic analysis</li>
                                <li><strong>API Connections:</strong> Direct integrations with popular SaaS providers</li>
                            </ul>
                            <p>This multi-layered approach ensures we capture both IT-approved applications and shadow IT.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Does thinkwedid offer a marketplace for SaaS applications?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, thinkwedid includes a curated marketplace of vetted SaaS applications across various categories. Through our marketplace, you can:</p>
                            <ul>
                                <li>Discover new applications that meet your specific needs</li>
                                <li>Compare features, pricing, and security ratings</li>
                                <li>Read reviews from other customers</li>
                                <li>Access exclusive discounts negotiated by thinkwedid</li>
                                <li>Deploy applications with one-click provisioning</li>
                            </ul>
                            <p>Our marketplace includes both popular applications and specialized tools for specific industries and use cases.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pricing FAQs -->
            <div class="faq-section" id="pricing">
                <div class="section-header">
                    <h2>Pricing</h2>
                    <p>Subscription plans and billing</p>
                </div>
                
                <div class="faq-accordion">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How much does thinkwedid cost?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>thinkwedid offers several pricing tiers to accommodate businesses of all sizes:</p>
                            <ul>
                                <li><strong>Starter:</strong> $49/month for up to 50 users and 25 applications</li>
                                <li><strong>Professional:</strong> $99/month for up to 100 users and 50 applications</li>
                                <li><strong>Business:</strong> $199/month for up to 250 users and 100 applications</li>
                                <li><strong>Enterprise:</strong> Custom pricing for unlimited users and applications</li>
                            </ul>
                            <p>All plans include our core features, with additional capabilities available in higher tiers. We offer annual billing with a 20% discount. For detailed pricing information, please visit our <a href="pricing.html">pricing page</a>.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Do you offer a free trial?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, we offer a 14-day free trial of thinkwedid with full access to all features. No credit card is required to start your trial. During the trial period, you'll have access to our customer success team to help you get the most out of the platform.</p>
                            <p>We also offer a free forever plan with limited features for very small teams (up to 10 users and 5 applications).</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Can I change my plan later?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, you can upgrade or downgrade your plan at any time through your account settings. When upgrading, the new pricing takes effect immediately, and you'll be charged a prorated amount for the remainder of your billing cycle. When downgrading, the new pricing takes effect at the start of your next billing cycle.</p>
                            <p>If you're on an annual plan and need to upgrade mid-year, we'll apply the annual discount to your new plan and only charge the difference. If you need to downgrade from an annual plan, the changes will take effect at your renewal date.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What payment methods do you accept?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>We accept all major credit cards (Visa, Mastercard, American Express, Discover) and PayPal for online payments. For Enterprise customers, we also offer invoicing with net-30 payment terms. We can accommodate ACH transfers and wire payments for annual contracts.</p>
                            <p>All payments are processed securely through our PCI-compliant payment processor. We never store your full credit card details on our servers.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Do you offer discounts for nonprofits or educational institutions?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, we offer special pricing for qualified nonprofit organizations and educational institutions. Eligible organizations can receive:</p>
                            <ul>
                                <li>Nonprofits: 30% discount on any plan</li>
                                <li>Educational institutions: 40% discount on any plan</li>
                                <li>Startups (less than 2 years old): 25% discount for the first year</li>
                            </ul>
                            <p>To apply for special pricing, please contact our sales team with documentation of your organization's status.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Technical FAQs -->
            <div class="faq-section" id="technical">
                <div class="section-header">
                    <h2>Technical</h2>
                    <p>Integration and implementation</p>
                </div>
                
                <div class="faq-accordion">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What technical requirements are needed to use thinkwedid?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>thinkwedid is a cloud-based solution that works in any modern web browser. There are no specific hardware requirements or software to install on your servers. For the best experience, we recommend:</p>
                            <ul>
                                <li>A modern web browser (Chrome, Firefox, Safari, Edge)</li>
                                <li>Internet connection with at least 1 Mbps bandwidth</li>
                                <li>SSO provider (optional but recommended for full functionality)</li>
                                <li>Admin access to your financial systems (for spend analysis)</li>
                            </ul>
                            <p>Our optional browser extension is available for Chrome, Firefox, and Edge.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How do I integrate thinkwedid with my SSO provider?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Integrating thinkwedid with your SSO provider is straightforward:</p>
                            <ol>
                                <li>In your thinkwedid dashboard, go to Settings > Integrations > SSO</li>
                                <li>Select your SSO provider from the list (Okta, Google, Microsoft, etc.)</li>
                                <li>Follow the step-by-step instructions specific to your provider</li>
                                <li>Copy the provided callback URL to your SSO configuration</li>
                                <li>Enter the required credentials from your SSO provider</li>
                                <li>Test the connection and enable the integration</li>
                            </ol>
                            <p>Once connected, thinkwedid will automatically discover applications authenticated through your SSO and enable single sign-on for thinkwedid itself. Our support team is available to assist with any integration challenges.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Can thinkwedid be deployed on-premises?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>thinkwedid is primarily offered as a cloud-based SaaS solution. However, for Enterprise customers with specific regulatory or compliance requirements, we do offer a private cloud deployment option. This provides a dedicated instance of thinkwedid in an isolated environment.</p>
                            <p>We do not currently offer a fully on-premises deployment option. If you have specific deployment requirements, please contact our sales team to discuss possible solutions.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Does thinkwedid have an API?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, thinkwedid offers a comprehensive RESTful API that allows you to:</p>
                            <ul>
                                <li>Retrieve data about your SaaS applications and usage</li>
                                <li>Automate user provisioning and deprovisioning</li>
                                <li>Integrate thinkwedid with your internal systems</li>
                                <li>Build custom dashboards and reports</li>
                                <li>Trigger workflows based on events in thinkwedid</li>
                            </ul>
                            <p>Our API is well-documented with interactive examples and SDKs for popular programming languages (JavaScript, Python, Ruby, Java, etc.). You can access the API documentation in your thinkwedid dashboard under Developer Resources.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How does thinkwedid handle data migration from other systems?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>If you're currently using another SaaS management tool or have data in spreadsheets, we offer several options for migrating to thinkwedid:</p>
                            <ul>
                                <li><strong>Automated Import:</strong> Direct migration from compatible systems</li>
                                <li><strong>CSV Import:</strong> Upload structured data from spreadsheets</li>
                                <li><strong>API Migration:</strong> Custom data transfer using our API</li>
                                <li><strong>Managed Migration:</strong> Our team handles the entire process for you</li>
                            </ul>
                            <p>For Enterprise customers, we provide a dedicated migration specialist to ensure a smooth transition. We also offer data validation tools to verify the accuracy of migrated information.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Security FAQs -->
            <div class="faq-section" id="security">
                <div class="section-header">
                    <h2>Security</h2>
                    <p>Data protection and compliance</p>
                </div>
                
                <div class="faq-accordion">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How does thinkwedid keep my data secure?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Security is our top priority at thinkwedid. We implement multiple layers of protection:</p>
                            <ul>
                                <li><strong>Data Encryption:</strong> All data is encrypted in transit (TLS 1.3) and at rest (AES-256)</li>
                                <li><strong>SOC 2 Compliance:</strong> We maintain SOC 2 Type II certification</li>
                                <li><strong>Regular Audits:</strong> Independent security assessments and penetration testing</li>
                                <li><strong>Access Controls:</strong> Role-based access control and multi-factor authentication</li>
                                <li><strong>Infrastructure Security:</strong> Secure cloud infrastructure with continuous monitoring</li>
                                <li><strong>Data Minimization:</strong> We only collect the data necessary for our services</li>
                            </ul>
                            <p>Our security team follows industry best practices and continuously updates our protections against emerging threats.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Is thinkwedid GDPR compliant?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, thinkwedid is fully GDPR compliant. We serve as a data processor for our customers and have implemented all necessary measures to protect personal data according to GDPR requirements:</p>
                            <ul>
                                <li>We offer Data Processing Agreements (DPAs) to all customers</li>
                                <li>We provide mechanisms for data subjects to exercise their rights</li>
                                <li>We maintain records of processing activities</li>
                                <li>We have appointed a Data Protection Officer</li>
                                <li>We offer EU data residency options</li>
                                <li>We have procedures for handling data breaches</li>
                            </ul>
                            <p>Our privacy policy and terms of service clearly outline how we handle personal data. For specific GDPR-related questions, please contact our Data Protection Officer at privacy@thinkwedid.com.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What compliance certifications does thinkwedid have?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>thinkwedid maintains several compliance certifications and attestations:</p>
                            <ul>
                                <li><strong>SOC 2 Type II:</strong> Comprehensive audit of our security, availability, and confidentiality controls</li>
                                <li><strong>ISO 27001:</strong> Information security management system certification</li>
                                <li><strong>GDPR:</strong> Full compliance with EU data protection regulations</li>
                                <li><strong>CCPA:</strong> Compliance with California Consumer Privacy Act</li>
                                <li><strong>HIPAA:</strong> Business Associate Agreement available for healthcare organizations</li>
                                <li><strong>CSA STAR:</strong> Cloud Security Alliance certification</li>
                            </ul>
                            <p>We regularly update our certifications and can provide documentation upon request. For Enterprise customers, we can also support custom compliance requirements.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Where is my data stored?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>thinkwedid uses secure cloud infrastructure with data centers in multiple regions:</p>
                            <ul>
                                <li><strong>North America:</strong> Primary data centers in the US (Virginia and Oregon)</li>
                                <li><strong>Europe:</strong> Data centers in Ireland and Germany</li>
                                <li><strong>Asia-Pacific:</strong> Data centers in Singapore and Australia</li>
                            </ul>
                            <p>By default, your data is stored in the region closest to your primary business location. Enterprise customers can specify their preferred data storage location to meet specific regulatory requirements.</p>
                            <p>All data centers are SOC 2 and ISO 27001 certified, with physical security, redundant power, and environmental controls.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How does thinkwedid handle data retention and deletion?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Our data retention policies are designed to balance utility and privacy:</p>
                            <ul>
                                <li>Active account data is retained for as long as you maintain your subscription</li>
                                <li>When you cancel your subscription, you have 30 days to export your data</li>
                                <li>After 30 days, your data is soft-deleted and no longer accessible</li>
                                <li>Soft-deleted data is permanently removed from our systems after 90 days</li>
                                <li>Backups containing your data are retained for up to 30 days after permanent deletion</li>
                            </ul>
                            <p>Enterprise customers can request custom retention policies to meet specific regulatory requirements. You can also request immediate deletion of your data at any time by contacting our support team.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Account FAQs -->
            <div class="faq-section" id="account">
                <div class="section-header">
                    <h2>Account</h2>
                    <p>Managing your account</p>
                </div>
                
                <div class="faq-accordion">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How do I create a thinkwedid account?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Creating a thinkwedid account is simple:</p>
                            <ol>
                                <li>Visit our website and click "Sign Up" or "Start Free Trial"</li>
                                <li>Enter your email address and create a password</li>
                                <li>Verify your email address by clicking the link in our confirmation email</li>
                                <li>Complete your profile with your name and organization details</li>
                                <li>Set up your organization by connecting your SSO provider (optional)</li>
                                <li>Invite team members to join your organization</li>
                            </ol>
                            <p>You can also sign up using your Google, Microsoft, or Apple account for a streamlined process. Once your account is created, you'll have immediate access to the platform.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How do I add users to my thinkwedid account?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>There are several ways to add users to your thinkwedid account:</p>
                            <ol>
                                <li><strong>Manual Invitation:</strong> Go to Settings > Users > Invite Users, enter email addresses, and send invitations</li>
                                <li><strong>SSO Sync:</strong> Connect your SSO provider to automatically provision users</li>
                                <li><strong>CSV Import:</strong> Upload a spreadsheet with user details</li>
                                <li><strong>API:</strong> Programmatically add users through our API</li>
                                <li><strong>SCIM Provisioning:</strong> Set up automatic user provisioning with SCIM</li>
                            </ol>
                            <p>When adding users, you can assign them specific roles (Admin, Manager, User) and group them by department or team. Users can be added at any time, up to the limit of your subscription plan.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How do I reset my password?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>If you've forgotten your password, you can reset it by following these steps:</p>
                            <ol>
                                <li>Go to the login page and click "Forgot Password"</li>
                                <li>Enter the email address associated with your account</li>
                                <li>Check your email for a password reset link (check spam/junk folders if not found)</li>
                                <li>Click the link and create a new password</li>
                                <li>Log in with your new password</li>
                            </ol>
                            <p>If you're already logged in and want to change your password, go to Settings > Profile > Security, enter your current password, and set a new one.</p>
                            <p>If you use SSO to log in, you'll need to reset your password through your SSO provider.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How do I cancel my subscription?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>To cancel your thinkwedid subscription:</p>
                            <ol>
                                <li>Log in to your account as an administrator</li>
                                <li>Go to Settings > Billing > Subscription</li>
                                <li>Click "Cancel Subscription"</li>
                                <li>Select a reason for cancellation (optional but helpful)</li>
                                <li>Confirm the cancellation</li>
                            </ol>
                            <p>After cancellation, your account will remain active until the end of your current billing period. You'll have 30 days after the end of your subscription to export your data before it's soft-deleted.</p>
                            <p>If you're on an annual plan and cancel mid-term, you'll maintain access until the end of your paid period, but will not receive a refund for the unused portion.</p>
                            <p>If you need assistance with cancellation or have questions, please contact our support team.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Can I transfer my account to another person?</h3>
                            <div class="faq-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, you can transfer ownership of your thinkwedid account to another person in your organization:</p>
                            <ol>
                                <li>The new owner must first be added as a user in your account</li>
                                <li>Assign them the Admin role</li>
                                <li>Go to Settings > Organization > Ownership</li>
                                <li>Select the new owner from the dropdown menu</li>
                                <li>Confirm the transfer</li>
                                <li>The new owner will receive an email to accept the transfer</li>
                            </ol>
                            <p>Once the transfer is complete, the new owner will have full administrative control over the account, including billing management. You will retain your user access unless removed by the new owner.</p>
                            <p>For Enterprise accounts, please contact your account manager to assist with ownership transfers.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Still Have Questions -->
    <section class="still-questions">
        <div class="container">
            <div class="questions-content">
                <div class="questions-text">
                    <h2>Still Have Questions?</h2>
                    <p>Our support team is here to help you with any questions or concerns you may have about thinkwedid.</p>
                    <div class="contact-options">
                        <div class="contact-option">
                            <div class="option-icon">
                                <i class="fas fa-comments"></i>
                            </div>
                            <h3>Live Chat</h3>
                            <p>Chat with our support team in real-time, available Monday-Friday, 9am-6pm ET.</p>
                            <a href="#" class="btn btn-outline">Start Chat</a>
                        </div>
                        <div class="contact-option">
                            <div class="option-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <h3>Email Support</h3>
                            <p>Send us an email and we'll get back to you within 24 hours.</p>
                            <a href="mailto:support@thinkwedid.com" class="btn btn-outline">Email Us</a>
                        </div>
                        <div class="contact-option">
                            <div class="option-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <h3>Phone Support</h3>
                            <p>Call us directly for urgent matters or complex questions.</p>
                            <a href="tel:+18005551234" class="btn btn-outline">Call Us</a>
                        </div>
                    </div>
                </div>
                <div class="questions-resources">
                    <h3>Additional Resources</h3>
                    <div class="resources-grid">
                        <a href="#" class="resource-card">
                            <div class="resource-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <h4>Knowledge Base</h4>
                            <p>Detailed guides and tutorials</p>
                        </a>
                        <a href="#" class="resource-card">
                            <div class="resource-icon">
                                <i class="fas fa-video"></i>
                            </div>
                            <h4>Video Tutorials</h4>
                            <p>Step-by-step visual guides</p>
                        </a>
                        <a href="#" class="resource-card">
                            <div class="resource-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h4>Community Forum</h4>
                            <p>Connect with other users</p>
                        </a>
                        <a href="#" class="resource-card">
                            <div class="resource-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <h4>Webinars</h4>
                            <p>Live training sessions</p>
                        </a>
                        <a href="#" class="resource-card">
                            <div class="resource-icon">
                                <i class="fas fa-code"></i>
                            </div>
                            <h4>API Documentation</h4>
                            <p>Developer resources</p>
                        </a>
                        <a href="#" class="resource-card">
                            <div class="resource-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <h4>Case Studies</h4>
                            <p>Customer success stories</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="faq-cta">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Optimize Your SaaS Ecosystem?</h2>
                <p>Start your free trial today and see how thinkwedid can transform your business</p>
                <div class="cta-buttons">
                    <a href="#" class="btn btn-primary btn-lg">Start Free Trial</a>
                    <a href="#" class="btn btn-outline btn-lg">Schedule Demo</a>
                </div>
                <div class="cta-note">
                    <i class="fas fa-check-circle"></i>
                    <span>No credit card required • 14-day free trial • Cancel anytime</span>
                </div>
            </div>
        </div>
    </section>
    <script src="{{ asset('assets/script/faq.js') }}"></script>
@endsection