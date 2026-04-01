@extends('layouts.app')
@section('title', 'Features - thinkwedid SaaS Platform')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/style/features.css') }}">
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Platform Features</h1>
            <p>Discover how thinkwedid empowers your business with powerful tools and capabilities</p>
        </div>
        <div class="shape-divider">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- Feature Navigation -->
    <section class="feature-navigation">
        <div class="container">
            <div class="feature-nav-container">
                <a href="#discovery" class="feature-nav-item active">
                    <i class="fas fa-search"></i>
                    <span>Discovery</span>
                </a>
                <a href="#integration" class="feature-nav-item">
                    <i class="fas fa-plug"></i>
                    <span>Integration</span>
                </a>
                <a href="#analytics" class="feature-nav-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Analytics</span>
                </a>
                <a href="#collaboration" class="feature-nav-item">
                    <i class="fas fa-users"></i>
                    <span>Collaboration</span>
                </a>
                <a href="#security" class="feature-nav-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>Security</span>
                </a>
                <a href="#support" class="feature-nav-item">
                    <i class="fas fa-headset"></i>
                    <span>Support</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Feature Sections -->
    <section class="features-content">
        <div class="container">
            <!-- Discovery Feature -->
            <div id="discovery" class="feature-section">
                <div class="feature-header">
                    <div class="feature-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <div class="feature-title">
                        <h2>Intelligent SaaS Discovery</h2>
                        <p>Find the perfect software solutions for your business needs</p>
                    </div>
                </div>
                
                <div class="feature-content">
                    <div class="feature-text">
                        <h3>AI-Powered Recommendations</h3>
                        <p>Our advanced AI algorithms analyze your business requirements and recommend the most suitable SaaS solutions based on your industry, company size, budget, and specific needs.</p>
                        
                        <h3>Comprehensive Search Filters</h3>
                        <p>Filter SaaS products by category, price range, features, integration capabilities, and user ratings to quickly narrow down your options and find exactly what you need.</p>
                        
                        <h3>Side-by-Side Comparisons</h3>
                        <p>Compare multiple SaaS products side-by-side to evaluate features, pricing, user reviews, and integration capabilities before making a decision.</p>
                        
                        <div class="feature-stats">
                            <div class="stat-item">
                                <span class="stat-number">10,000+</span>
                                <span class="stat-label">SaaS Products</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">50+</span>
                                <span class="stat-label">Categories</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">98%</span>
                                <span class="stat-label">Match Accuracy</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="feature-image">
                        <img src="https://img.freepik.com/premium-vector/saas-hosting-cloud-solutions-vector-illustration_116137-1037.jpg" alt="AI-Powered SaaS Discovery">
                        <div class="feature-caption">
                            <i class="fas fa-info-circle"></i>
                            <span>Our AI analyzes thousands of data points to find your perfect match</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Integration Feature -->
            <div id="integration" class="feature-section">
                <div class="feature-header">
                    <div class="feature-icon">
                        <i class="fas fa-plug"></i>
                    </div>
                    <div class="feature-title">
                        <h2>Seamless Integration</h2>
                        <p>Connect and automate your SaaS ecosystem with ease</p>
                    </div>
                </div>
                
                <div class="feature-content reverse">
                    <div class="feature-text">
                        <h3>One-Click Integrations</h3>
                        <p>Connect your existing SaaS tools with new solutions in just one click. Our platform handles the technical details, so you don't have to worry about API keys or complex configurations.</p>
                        
                        <h3>Custom Workflow Builder</h3>
                        <p>Create automated workflows between different SaaS applications to streamline your business processes and eliminate manual data entry.</p>
                        
                        <h3>Integration Health Monitoring</h3>
                        <p>Monitor the health and performance of your integrations in real-time. Receive alerts when issues arise and get recommendations for resolving them quickly.</p>
                        
                        <div class="feature-stats">
                            <div class="stat-item">
                                <span class="stat-number">500+</span>
                                <span class="stat-label">Integration Partners</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">1000+</span>
                                <span class="stat-label">Workflow Templates</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">99.9%</span>
                                <span class="stat-label">Uptime</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="feature-image">
                        <img src="https://img.freepik.com/premium-photo/3d-flat-cartoon-icon-leadership-development-illustration-concept-captivating-3d-illustration-e_980716-128168.jpg" alt="Seamless SaaS Integration">
                        <div class="feature-caption">
                            <i class="fas fa-info-circle"></i>
                            <span>Connect your entire SaaS ecosystem with our integration platform</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Analytics Feature -->
            <div id="analytics" class="feature-section">
                <div class="feature-header">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="feature-title">
                        <h2>Comprehensive Analytics</h2>
                        <p>Gain valuable insights into your SaaS usage and spending</p>
                    </div>
                </div>
                
                <div class="feature-content">
                    <div class="feature-text">
                        <h3>SaaS Spend Optimization</h3>
                        <p>Track your SaaS spending across all applications and identify opportunities to optimize costs. Receive alerts for unused licenses, duplicate subscriptions, and upcoming renewals.</p>
                        
                        <h3>Usage Analytics</h3>
                        <p>Monitor how your team uses different SaaS applications to identify adoption challenges, training needs, and opportunities for process improvement.</p>
                        
                        <h3>ROI Calculator</h3>
                        <p>Calculate the return on investment for each SaaS application in your stack based on usage, productivity gains, and cost savings.</p>
                        
                        <div class="feature-stats">
                            <div class="stat-item">
                                <span class="stat-number">30%</span>
                                <span class="stat-label">Avg. Cost Savings</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">100%</span>
                                <span class="stat-label">Spend Visibility</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">15+</span>
                                <span class="stat-label">Report Templates</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="feature-image">
                        <img src="https://cdn3d.iconscout.com/3d/premium/thumb/online-analytics-3d-illustration-download-in-png-blend-fbx-gltf-file-formats--logo-analysis-data-business-and-marketing-pack-illustrations-3811083.png" alt="SaaS Analytics Dashboard">
                        <div class="feature-caption">
                            <i class="fas fa-info-circle"></i>
                            <span>Visualize your SaaS spending and usage patterns</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Collaboration Feature -->
            <div id="collaboration" class="feature-section">
                <div class="feature-header">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="feature-title">
                        <h2>Team Collaboration</h2>
                        <p>Empower your team to make better SaaS decisions together</p>
                    </div>
                </div>
                
                <div class="feature-content reverse">
                    <div class="feature-text">
                        <h3>Collaborative Evaluation</h3>
                        <p>Invite team members to evaluate SaaS options, share feedback, and vote on preferred solutions before making purchasing decisions.</p>
                        
                        <h3>Shared Workspaces</h3>
                        <p>Create dedicated workspaces for different departments or projects to manage their SaaS tools, budgets, and integrations independently.</p>
                        
                        <h3>Knowledge Sharing</h3>
                        <p>Build an internal knowledge base of best practices, tutorials, and tips for maximizing the value of your SaaS investments.</p>
                        
                        <div class="feature-stats">
                            <div class="stat-item">
                                <span class="stat-number">Unlimited</span>
                                <span class="stat-label">Team Members</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">20+</span>
                                <span class="stat-label">Collaboration Tools</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">40%</span>
                                <span class="stat-label">Faster Decisions</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="feature-image">
                        <img src="https://png.pngtree.com/png-vector/20250210/ourmid/pngtree-business-team-working-on-project-3d-illustration-depicting-collaboration-and-strategic-png-image_15435624.png" alt="Team Collaboration">
                        <div class="feature-caption">
                            <i class="fas fa-info-circle"></i>
                            <span>Collaborate with your team to make better SaaS decisions</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Security Feature -->
            <div id="security" class="feature-section">
                <div class="feature-header">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="feature-title">
                        <h2>Enterprise-Grade Security</h2>
                        <p>Protect your data and ensure compliance across your SaaS ecosystem</p>
                    </div>
                </div>
                
                <div class="feature-content">
                    <div class="feature-text">
                        <h3>Security Assessment</h3>
                        <p>Evaluate the security posture of SaaS applications before adoption. Our platform checks for compliance certifications, data encryption practices, and vulnerability history.</p>
                        
                        <h3>Access Control</h3>
                        <p>Manage user access to SaaS applications with role-based permissions, single sign-on (SSO), and multi-factor authentication (MFA).</p>
                        
                        <h3>Compliance Monitoring</h3>
                        <p>Ensure your SaaS stack remains compliant with industry regulations like GDPR, HIPAA, SOC 2, and more. Receive alerts when compliance issues are detected.</p>
                        
                        <div class="feature-stats">
                            <div class="stat-item">
                                <span class="stat-number">100%</span>
                                <span class="stat-label">SOC 2 Compliant</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">10+</span>
                                <span class="stat-label">Security Integrations</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">24/7</span>
                                <span class="stat-label">Monitoring</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="feature-image">
                        <img src="https://cdn3d.iconscout.com/3d/premium/thumb/cyber-security-3d-illustration-download-in-png-blend-fbx-gltf-file-formats--network-internet-web-protection-online-metaverse-pack-vr-illustrations-3921031.png?f=webp" alt="Enterprise Security">
                        <div class="feature-caption">
                            <i class="fas fa-info-circle"></i>
                            <span>Protect your data with enterprise-grade security features</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Support Feature -->
            <div id="support" class="feature-section">
                <div class="feature-header">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div class="feature-title">
                        <h2>Expert Support</h2>
                        <p>Get help from SaaS experts whenever you need it</p>
                    </div>
                </div>
                
                <div class="feature-content reverse">
                    <div class="feature-text">
                        <h3>Dedicated Success Manager</h3>
                        <p>Enterprise customers receive a dedicated success manager who helps optimize your SaaS strategy, resolve issues, and maximize ROI.</p>
                        
                        <h3>24/7 Technical Support</h3>
                        <p>Access technical support anytime via chat, email, or phone. Our support team can help with integration issues, troubleshooting, and best practices.</p>
                        
                        <h3>SaaS Advisory Services</h3>
                        <p>Consult with our SaaS experts for personalized recommendations, migration planning, and strategic advice for your digital transformation initiatives.</p>
                        
                        <div class="feature-stats">
                            <div class="stat-item">
                                <span class="stat-number">24/7</span>
                                <span class="stat-label">Support Availability</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">< 1 hour</span>
                                <span class="stat-label">Response Time</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">98%</span>
                                <span class="stat-label">Satisfaction Rate</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="feature-image">
                        <img src="https://static.vecteezy.com/system/resources/previews/047/530/683/non_2x/technical-support-3d-art-free-png.png" alt="Expert Support">
                        <div class="feature-caption">
                            <i class="fas fa-info-circle"></i>
                            <span>Get expert help from our dedicated support team</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Feature Comparison -->
    <section class="feature-comparison">
        <div class="container">
            <div class="section-header">
                <h2>Choose the Right Plan for Your Business</h2>
                <p>Compare our feature tiers to find the perfect fit for your organization</p>
            </div>
            
            <div class="comparison-table-wrapper">
                <table class="comparison-table">
                    <thead>
                        <tr>
                            <th class="feature-name">Features</th>
                            <th class="plan">
                                <div class="plan-name">Starter</div>
                                <div class="plan-price">$49<span>/month</span></div>
                                <a href="#" class="btn btn-outline btn-sm">Get Started</a>
                            </th>
                            <th class="plan">
                                <div class="plan-name">Professional</div>
                                <div class="plan-price">$99<span>/month</span></div>
                                <div class="plan-badge">Most Popular</div>
                                <a href="#" class="btn btn-primary btn-sm">Get Started</a>
                            </th>
                            <th class="plan">
                                <div class="plan-name">Enterprise</div>
                                <div class="plan-price">$249<span>/month</span></div>
                                <a href="#" class="btn btn-outline btn-sm">Get Started</a>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="category-row">
                            <td colspan="4">Discovery</td>
                        </tr>
                        <tr>
                            <td>SaaS Marketplace Access</td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        <tr>
                            <td>AI Recommendations</td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        <tr>
                            <td>Side-by-Side Comparisons</td>
                            <td>Up to 3</td>
                            <td>Up to 10</td>
                            <td>Unlimited</td>
                        </tr>
                        <tr>
                            <td>Vendor Negotiations</td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        
                        <tr class="category-row">
                            <td colspan="4">Integration</td>
                        </tr>
                        <tr>
                            <td>One-Click Integrations</td>
                            <td>5 per month</td>
                            <td>20 per month</td>
                            <td>Unlimited</td>
                        </tr>
                        <tr>
                            <td>Custom Workflow Builder</td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        <tr>
                            <td>Integration Health Monitoring</td>
                            <td>Basic</td>
                            <td>Advanced</td>
                            <td>Enterprise</td>
                        </tr>
                        <tr>
                            <td>API Access</td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        
                        <tr class="category-row">
                            <td colspan="4">Analytics</td>
                        </tr>
                        <tr>
                            <td>SaaS Spend Tracking</td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        <tr>
                            <td>Usage Analytics</td>
                            <td>Basic</td>
                            <td>Advanced</td>
                            <td>Enterprise</td>
                        </tr>
                        <tr>
                            <td>Custom Reports</td>
                            <td>3</td>
                            <td>10</td>
                            <td>Unlimited</td>
                        </tr>
                        <tr>
                            <td>Data Retention</td>
                            <td>3 months</td>
                            <td>12 months</td>
                            <td>Unlimited</td>
                        </tr>
                        
                        <tr class="category-row">
                            <td colspan="4">Collaboration</td>
                        </tr>
                        <tr>
                            <td>Team Members</td>
                            <td>Up to 5</td>
                            <td>Up to 20</td>
                            <td>Unlimited</td>
                        </tr>
                        <tr>
                            <td>Workspaces</td>
                            <td>1</td>
                            <td>5</td>
                            <td>Unlimited</td>
                        </tr>
                        <tr>
                            <td>Knowledge Base</td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        <tr>
                            <td>SSO Authentication</td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        
                        <tr class="category-row">
                            <td colspan="4">Security & Support</td>
                        </tr>
                        <tr>
                            <td>Security Assessment</td>
                            <td>Basic</td>
                            <td>Advanced</td>
                            <td>Enterprise</td>
                        </tr>
                        <tr>
                            <td>Compliance Monitoring</td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        <tr>
                            <td>Support</td>
                            <td>Email</td>
                            <td>Email & Chat</td>
                            <td>24/7 Priority</td>
                        </tr>
                        <tr>
                            <td>Dedicated Success Manager</td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="comparison-note">
                <i class="fas fa-info-circle"></i>
                <p>Need a custom plan? <a href="#">Contact our sales team</a> for a tailored solution.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="feature-testimonials">
        <div class="container">
            <div class="section-header">
                <h2>What Our Customers Say</h2>
                <p>Hear from businesses that have transformed their SaaS strategy with thinkwedid</p>
            </div>
            
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>"The AI recommendations saved us countless hours of research. We found the perfect CRM solution that we wouldn't have discovered otherwise."</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="https://cdn3d.iconscout.com/3d/premium/thumb/user-3d-illustration-download-in-png-blend-fbx-gltf-file-formats--avatar-profile-account-interface-pack-illustrations-4124795@0.png" alt="Sarah Johnson">
                        <div class="author-info">
                            <h4>Sarah Johnson</h4>
                            <p>CTO, GrowthMasters</p>
                        </div>
                    </div>
                    <div class="testimonial-feature">
                        <span>Discovery</span>
                    </div>
                </div>
                
                <div class="testimonial-card featured">
                    <div class="testimonial-content">
                        <p>"We reduced our SaaS spending by 35% in the first quarter after implementing thinkwedid's analytics. The ROI calculator helped us identify which tools were actually delivering value."</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="https://cdn3d.iconscout.com/3d/premium/thumb/user-3d-illustration-download-in-png-blend-fbx-gltf-file-formats--avatar-profile-account-interface-pack-illustrations-4124795@0.png" alt="Michael Chen">
                        <div class="author-info">
                            <h4>Michael Chen</h4>
                            <p>CFO, TechInnovate</p>
                        </div>
                    </div>
                    <div class="testimonial-feature">
                        <span>Analytics</span>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>"The integration capabilities are game-changing. We connected our entire SaaS stack in days instead of months, and the automated workflows have eliminated so much manual work."</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="https://cdn3d.iconscout.com/3d/premium/thumb/user-3d-illustration-download-in-png-blend-fbx-gltf-file-formats--avatar-profile-account-interface-pack-illustrations-4124795@0.png" alt="Emily Rodriguez">
                        <div class="author-info">
                            <h4>Emily Rodriguez</h4>
                            <p>Operations Director, CloudSolutions</p>
                        </div>
                    </div>
                    <div class="testimonial-feature">
                        <span>Integration</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="feature-cta">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Transform Your SaaS Strategy?</h2>
                <p>Join thousands of businesses that have optimized their SaaS ecosystem with thinkwedid</p>
                <div class="cta-buttons">
                    <a href="#" class="btn btn-primary btn-lg">Start Free Trial</a>
                    <a href="#" class="btn btn-outline btn-lg">Schedule Demo</a>
                </div>
                <div class="cta-note">
                    <i class="fas fa-check-circle"></i>
                    <span>No credit card required • 14-day free trial • Cancel anytime</span>
                </div>
            </div>
            <div class="cta-image">
                <img src="https://cdn3d.iconscout.com/3d/premium/thumb/business-growth-3d-illustration-download-in-png-blend-fbx-gltf-file-formats--analytics-logo-profit-chart-pack-illustrations-3675872.png" alt="Transform Your SaaS Strategy">
            </div>
        </div>
    </section>
    <script src="{{ asset('assets/script/features.js') }}"></script>
@endsection