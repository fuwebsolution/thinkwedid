@extends('layouts.app')
@section('title', 'Features - thinkwedid SaaS Platform')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/style/pricing.css') }}">
<!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Simple, Transparent Pricing</h1>
            <p>Choose the perfect plan for your business needs</p>
        </div>
        <div class="shape-divider">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- Pricing Toggle -->
    <section class="pricing-toggle-section">
        <div class="container">
            <div class="pricing-toggle-container">
                <div class="annual-discount">
                    <span>Save 20%</span>
                </div>
                <span class="pricing-period">Annual</span>
                <label class="pricing-toggle">
                    <input type="checkbox" id="billingToggle">
                    <span class="toggle-slider"></span>
                </label>
                <span class="pricing-period">Monthly</span>
            </div>
        </div>
    </section>

    <!-- Pricing Cards -->
    <section class="pricing-cards-section">
        <div class="container">
            <div class="pricing-cards">
                <!-- Starter Plan -->
                <div class="pricing-card">
                    <div class="card-header">
                        <h3>Starter</h3>
                        <div class="price">
                            <span class="currency">$</span>
                            <span class="amount" data-monthly="49" data-annual="39">49</span>
                            <span class="period">/month</span>
                        </div>
                        <p class="description">Perfect for small teams and startups</p>
                    </div>
                    <div class="card-body">
                        <ul class="features-list">
                            <li><i class="fas fa-check"></i> Up to 5 team members</li>
                            <li><i class="fas fa-check"></i> 10,000+ SaaS products</li>
                            <li><i class="fas fa-check"></i> Basic AI recommendations</li>
                            <li><i class="fas fa-check"></i> 5 integrations per month</li>
                            <li><i class="fas fa-check"></i> SaaS spend tracking</li>
                            <li><i class="fas fa-check"></i> Email support</li>
                            <li class="not-included"><i class="fas fa-minus"></i> Custom workflow builder</li>
                            <li class="not-included"><i class="fas fa-minus"></i> Advanced analytics</li>
                            <li class="not-included"><i class="fas fa-minus"></i> SSO authentication</li>
                        </ul>
                    </div>
                    <div class="card-footer">
                        <a href="#" class="btn btn-outline btn-block">Start Free Trial</a>
                    </div>
                </div>

                <!-- Professional Plan -->
                <div class="pricing-card popular">
                    <div class="popular-badge">Most Popular</div>
                    <div class="card-header">
                        <h3>Professional</h3>
                        <div class="price">
                            <span class="currency">$</span>
                            <span class="amount" data-monthly="99" data-annual="79">99</span>
                            <span class="period">/month</span>
                        </div>
                        <p class="description">Ideal for growing businesses</p>
                    </div>
                    <div class="card-body">
                        <ul class="features-list">
                            <li><i class="fas fa-check"></i> Up to 20 team members</li>
                            <li><i class="fas fa-check"></i> 10,000+ SaaS products</li>
                            <li><i class="fas fa-check"></i> Advanced AI recommendations</li>
                            <li><i class="fas fa-check"></i> 20 integrations per month</li>
                            <li><i class="fas fa-check"></i> Custom workflow builder</li>
                            <li><i class="fas fa-check"></i> Advanced analytics</li>
                            <li><i class="fas fa-check"></i> Vendor negotiations</li>
                            <li><i class="fas fa-check"></i> Email & chat support</li>
                            <li class="not-included"><i class="fas fa-minus"></i> SSO authentication</li>
                        </ul>
                    </div>
                    <div class="card-footer">
                        <a href="#" class="btn btn-primary btn-block">Start Free Trial</a>
                    </div>
                </div>

                <!-- Enterprise Plan -->
                <div class="pricing-card">
                    <div class="card-header">
                        <h3>Enterprise</h3>
                        <div class="price">
                            <span class="currency">$</span>
                            <span class="amount" data-monthly="249" data-annual="199">249</span>
                            <span class="period">/month</span>
                        </div>
                        <p class="description">For large organizations</p>
                    </div>
                    <div class="card-body">
                        <ul class="features-list">
                            <li><i class="fas fa-check"></i> Unlimited team members</li>
                            <li><i class="fas fa-check"></i> 10,000+ SaaS products</li>
                            <li><i class="fas fa-check"></i> Enterprise AI recommendations</li>
                            <li><i class="fas fa-check"></i> Unlimited integrations</li>
                            <li><i class="fas fa-check"></i> Advanced workflow automation</li>
                            <li><i class="fas fa-check"></i> Enterprise analytics</li>
                            <li><i class="fas fa-check"></i> SSO authentication</li>
                            <li><i class="fas fa-check"></i> Dedicated success manager</li>
                            <li><i class="fas fa-check"></i> 24/7 priority support</li>
                        </ul>
                    </div>
                    <div class="card-footer">
                        <a href="#" class="btn btn-outline btn-block">Start Free Trial</a>
                    </div>
                </div>

                <!-- Custom Plan -->
                <div class="pricing-card custom">
                    <div class="card-header">
                        <h3>Custom</h3>
                        <div class="custom-price">
                            <i class="fas fa-building"></i>
                        </div>
                        <p class="description">Tailored to your specific needs</p>
                    </div>
                    <div class="card-body">
                        <ul class="features-list custom-list">
                            <li><i class="fas fa-check"></i> Custom user limits</li>
                            <li><i class="fas fa-check"></i> Custom integrations</li>
                            <li><i class="fas fa-check"></i> Dedicated infrastructure</li>
                            <li><i class="fas fa-check"></i> Custom SLA</li>
                            <li><i class="fas fa-check"></i> On-premise deployment options</li>
                            <li><i class="fas fa-check"></i> Custom security requirements</li>
                            <li><i class="fas fa-check"></i> White-labeling options</li>
                            <li><i class="fas fa-check"></i> Dedicated account team</li>
                            <li><i class="fas fa-check"></i> Custom training & onboarding</li>
                        </ul>
                    </div>
                    <div class="card-footer">
                        <a href="#" class="btn btn-outline btn-block">Contact Sales</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Feature Comparison -->
    <section class="feature-comparison">
        <div class="container">
            <div class="section-header">
                <h2>Compare All Features</h2>
                <p>See exactly what's included in each plan</p>
            </div>
            
            <div class="comparison-table-wrapper">
                <table class="comparison-table">
                    <thead>
                        <tr>
                            <th class="feature-name">Features</th>
                            <th class="plan">
                                <div class="plan-name">Starter</div>
                                <div class="plan-price">$49<span>/month</span></div>
                            </th>
                            <th class="plan">
                                <div class="plan-name">Professional</div>
                                <div class="plan-price">$99<span>/month</span></div>
                                <div class="plan-badge">Most Popular</div>
                            </th>
                            <th class="plan">
                                <div class="plan-name">Enterprise</div>
                                <div class="plan-price">$249<span>/month</span></div>
                            </th>
                            <th class="plan">
                                <div class="plan-name">Custom</div>
                                <div class="plan-price">Custom</div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="category-row">
                            <td colspan="5">Users & Access</td>
                        </tr>
                        <tr>
                            <td>Team Members</td>
                            <td>Up to 5</td>
                            <td>Up to 20</td>
                            <td>Unlimited</td>
                            <td>Custom</td>
                        </tr>
                        <tr>
                            <td>Workspaces</td>
                            <td>1</td>
                            <td>5</td>
                            <td>Unlimited</td>
                            <td>Custom</td>
                        </tr>
                        <tr>
                            <td>User Roles & Permissions</td>
                            <td>Basic</td>
                            <td>Advanced</td>
                            <td>Enterprise</td>
                            <td>Custom</td>
                        </tr>
                        <tr>
                            <td>SSO Authentication</td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        
                        <tr class="category-row">
                            <td colspan="5">Discovery</td>
                        </tr>
                        <tr>
                            <td>SaaS Marketplace Access</td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        <tr>
                            <td>AI Recommendations</td>
                            <td>Basic</td>
                            <td>Advanced</td>
                            <td>Enterprise</td>
                            <td>Custom</td>
                        </tr>
                        <tr>
                            <td>Side-by-Side Comparisons</td>
                            <td>Up to 3</td>
                            <td>Up to 10</td>
                            <td>Unlimited</td>
                            <td>Custom</td>
                        </tr>
                        <tr>
                            <td>Vendor Negotiations</td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        
                        <tr class="category-row">
                            <td colspan="5">Integration</td>
                        </tr>
                        <tr>
                            <td>One-Click Integrations</td>
                            <td>5 per month</td>
                            <td>20 per month</td>
                            <td>Unlimited</td>
                            <td>Custom</td>
                        </tr>
                        <tr>
                            <td>Custom Workflow Builder</td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        <tr>
                            <td>Integration Health Monitoring</td>
                            <td>Basic</td>
                            <td>Advanced</td>
                            <td>Enterprise</td>
                            <td>Custom</td>
                        </tr>
                        <tr>
                            <td>API Access</td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        
                        <tr class="category-row">
                            <td colspan="5">Analytics</td>
                        </tr>
                        <tr>
                            <td>SaaS Spend Tracking</td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        <tr>
                            <td>Usage Analytics</td>
                            <td>Basic</td>
                            <td>Advanced</td>
                            <td>Enterprise</td>
                            <td>Custom</td>
                        </tr>
                        <tr>
                            <td>Custom Reports</td>
                            <td>3</td>
                            <td>10</td>
                            <td>Unlimited</td>
                            <td>Custom</td>
                        </tr>
                        <tr>
                            <td>Data Retention</td>
                            <td>3 months</td>
                            <td>12 months</td>
                            <td>Unlimited</td>
                            <td>Custom</td>
                        </tr>
                        <tr>
                            <td>Export Options</td>
                            <td>CSV</td>
                            <td>CSV, PDF, Excel</td>
                            <td>All formats</td>
                            <td>Custom</td>
                        </tr>
                        
                        <tr class="category-row">
                            <td colspan="5">Security & Compliance</td>
                        </tr>
                        <tr>
                            <td>Security Assessment</td>
                            <td>Basic</td>
                            <td>Advanced</td>
                            <td>Enterprise</td>
                            <td>Custom</td>
                        </tr>
                        <tr>
                            <td>Compliance Monitoring</td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        <tr>
                            <td>Data Encryption</td>
                            <td>Standard</td>
                            <td>Advanced</td>
                            <td>Enterprise</td>
                            <td>Custom</td>
                        </tr>
                        <tr>
                            <td>Audit Logs</td>
                            <td>Basic</td>
                            <td>Advanced</td>
                            <td>Enterprise</td>
                            <td>Custom</td>
                        </tr>
                        
                        <tr class="category-row">
                            <td colspan="5">Support</td>
                        </tr>
                        <tr>
                            <td>Support Channels</td>
                            <td>Email</td>
                            <td>Email & Chat</td>
                            <td>Email, Chat & Phone</td>
                            <td>All channels</td>
                        </tr>
                        <tr>
                            <td>Response Time</td>
                            <td>24 hours</td>
                            <td>8 hours</td>
                            <td>1 hour</td>
                            <td>Custom SLA</td>
                        </tr>
                        <tr>
                            <td>Knowledge Base</td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        <tr>
                            <td>Dedicated Success Manager</td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-minus"></i></td>
                            <td><i class="fas fa-check"></i></td>
                            <td><i class="fas fa-check"></i></td>
                        </tr>
                        <tr>
                            <td>Training & Onboarding</td>
                            <td>Self-service</td>
                            <td>1 session</td>
                            <td>3 sessions</td>
                            <td>Custom</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="comparison-note">
                <i class="fas fa-info-circle"></i>
                <p>All plans include a 14-day free trial. No credit card required to start.</p>
            </div>
        </div>
    </section>

    <!-- ROI Calculator -->
    <section class="roi-calculator">
        <div class="container">
            <div class="section-header">
                <h2>Calculate Your ROI</h2>
                <p>See how much you could save with thinkwedid</p>
            </div>
            
            <div class="calculator-container">
                <div class="calculator-inputs">
                    <div class="input-group">
                        <label for="companySize">Company Size</label>
                        <select id="companySize" class="form-control">
                            <option value="small">Small (1-50 employees)</option>
                            <option value="medium">Medium (51-200 employees)</option>
                            <option value="large">Large (201-1000 employees)</option>
                            <option value="enterprise">Enterprise (1000+ employees)</option>
                        </select>
                    </div>
                    
                    <div class="input-group">
                        <label for="currentSpend">Current Monthly SaaS Spend</label>
                        <div class="input-with-icon">
                            <span class="input-icon">$</span>
                            <input type="number" id="currentSpend" class="form-control" placeholder="5000" min="0">
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <label for="saasApps">Number of SaaS Applications</label>
                        <input type="number" id="saasApps" class="form-control" placeholder="25" min="0">
                    </div>
                    
                    <div class="input-group">
                        <label for="integrationTime">Average Integration Time (hours)</label>
                        <input type="number" id="integrationTime" class="form-control" placeholder="40" min="0">
                    </div>
                    
                    <button id="calculateRoi" class="btn btn-primary btn-block">Calculate Savings</button>
                </div>
                
                <div class="calculator-results">
                    <div class="results-header">
                        <h3>Your Estimated Savings</h3>
                        <p>Based on industry averages and your inputs</p>
                    </div>
                    
                    <div class="results-content">
                        <div class="result-item">
                            <div class="result-label">Monthly Cost Savings</div>
                            <div class="result-value" id="monthlySavings">$0</div>
                        </div>
                        
                        <div class="result-item">
                            <div class="result-label">Annual Cost Savings</div>
                            <div class="result-value" id="annualSavings">$0</div>
                        </div>
                        
                        <div class="result-item">
                            <div class="result-label">Time Saved on Integrations</div>
                            <div class="result-value" id="timeSaved">0 hours</div>
                        </div>
                        
                        <div class="result-item">
                            <div class="result-label">Productivity Increase</div>
                            <div class="result-value" id="productivity">0%</div>
                        </div>
                        
                        <div class="result-item total">
                            <div class="result-label">Total ROI (1 year)</div>
                            <div class="result-value" id="totalRoi">0%</div>
                        </div>
                    </div>
                    
                    <div class="results-cta">
                        <a href="#" class="btn btn-outline btn-block">Get Detailed Report</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="pricing-testimonials" id="testimonials">
        <div class="container">
            <div class="section-header">
                <h2>What Our Customers Say</h2>
                <p>Real businesses, real results</p>
            </div>
            
            <div class="testimonial-slider">
                <div class="testimonial-slide">
                    <div class="testimonial-content">
                        <div class="testimonial-quote">
                            <i class="fas fa-quote-left"></i>
                            <p>"We reduced our SaaS spending by 32% in the first quarter after implementing thinkwedid. The ROI was immediate and the platform paid for itself within weeks."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://cdn3d.iconscout.com/3d/premium/thumb/user-3d-illustration-download-in-png-blend-fbx-gltf-file-formats--avatar-profile-account-interface-pack-illustrations-4124795@0.png" alt="Robert Chen">
                            <div class="author-info">
                                <h4>Robert Chen</h4>
                                <p>CFO, TechGrowth Inc.</p>
                            </div>
                        </div>
                        <div class="testimonial-metrics">
                            <div class="metric">
                                <span class="metric-value">32%</span>
                                <span class="metric-label">Cost Reduction</span>
                            </div>
                            <div class="metric">
                                <span class="metric-value">$87K</span>
                                <span class="metric-label">Annual Savings</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-slide">
                    <div class="testimonial-content">
                        <div class="testimonial-quote">
                            <i class="fas fa-quote-left"></i>
                            <p>"As a growing startup, we needed to optimize our SaaS stack without compromising on quality. thinkwedid helped us find the right tools at the right price, saving us over $45,000 annually."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://cdn3d.iconscout.com/3d/premium/thumb/user-3d-illustration-download-in-png-blend-fbx-gltf-file-formats--avatar-profile-account-interface-pack-illustrations-4124795@0.png" alt="Jessica Wong">
                            <div class="author-info">
                                <h4>Jessica Wong</h4>
                                <p>COO, LaunchPad Ventures</p>
                            </div>
                        </div>
                        <div class="testimonial-metrics">
                            <div class="metric">
                                <span class="metric-value">28%</span>
                                <span class="metric-label">Cost Reduction</span>
                            </div>
                            <div class="metric">
                                <span class="metric-value">$45K</span>
                                <span class="metric-label">Annual Savings</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-slide">
                    <div class="testimonial-content">
                        <div class="testimonial-quote">
                            <i class="fas fa-quote-left"></i>
                            <p>"The Enterprise plan has been a game-changer for our IT department. We now have complete visibility into our SaaS ecosystem, and the dedicated success manager has been invaluable."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://cdn3d.iconscout.com/3d/premium/thumb/user-3d-illustration-download-in-png-blend-fbx-gltf-file-formats--avatar-profile-account-interface-pack-illustrations-4124795@0.png" alt="Marcus Johnson">
                            <div class="author-info">
                                <h4>Marcus Johnson</h4>
                                <p>CIO, Global Enterprises Ltd.</p>
                            </div>
                        </div>
                        <div class="testimonial-metrics">
                            <div class="metric">
                                <span class="metric-value">40%</span>
                                <span class="metric-label">Cost Reduction</span>
                            </div>
                            <div class="metric">
                                <span class="metric-value">$210K</span>
                                <span class="metric-label">Annual Savings</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-nav">
                <button class="nav-dot active" data-slide="0"></button>
                <button class="nav-dot" data-slide="1"></button>
                <button class="nav-dot" data-slide="2"></button>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section" id="faq">
        <div class="container">
            <div class="section-header">
                <h2>Frequently Asked Questions</h2>
                <p>Everything you need to know about our pricing and plans</p>
            </div>
            
            <div class="faq-container">
                <div class="faq-column">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How does the 14-day free trial work?</h3>
                            <span class="faq-icon"><i class="fas fa-plus"></i></span>
                        </div>
                        <div class="faq-answer">
                            <p>Our 14-day free trial gives you full access to all features of your selected plan. No credit card is required to start, and you can cancel anytime. At the end of the trial, you can choose to subscribe or your account will automatically downgrade to a limited free version.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Can I change plans later?</h3>
                            <span class="faq-icon"><i class="fas fa-plus"></i></span>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, you can upgrade or downgrade your plan at any time. When upgrading, the new features will be immediately available and we'll prorate the cost. When downgrading, the changes will take effect at the start of your next billing cycle.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Do you offer discounts for nonprofits or educational institutions?</h3>
                            <span class="faq-icon"><i class="fas fa-plus"></i></span>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, we offer special pricing for nonprofits, educational institutions, and startups. Please contact our sales team to learn more about our discount programs and eligibility requirements.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What payment methods do you accept?</h3>
                            <span class="faq-icon"><i class="fas fa-plus"></i></span>
                        </div>
                        <div class="faq-answer">
                            <p>We accept all major credit cards (Visa, Mastercard, American Express, Discover), PayPal, and bank transfers for annual plans. For Enterprise and Custom plans, we also offer invoicing with net-30 payment terms.</p>
                        </div>
                    </div>
                </div>
                
                <div class="faq-column">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What's the difference between monthly and annual billing?</h3>
                            <span class="faq-icon"><i class="fas fa-plus"></i></span>
                        </div>
                        <div class="faq-answer">
                            <p>Annual billing offers a 20% discount compared to monthly billing. With annual billing, you pay for 12 months upfront and receive a full year of service at the discounted rate. Monthly billing offers more flexibility but at a higher per-month cost.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Is there a setup fee?</h3>
                            <span class="faq-icon"><i class="fas fa-plus"></i></span>
                        </div>
                        <div class="faq-answer">
                            <p>No, there are no setup fees for any of our standard plans. For Enterprise and Custom plans that require specialized implementation or migration services, there may be one-time professional services fees, which will be clearly outlined in your proposal.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What happens if I exceed my plan limits?</h3>
                            <span class="faq-icon"><i class="fas fa-plus"></i></span>
                        </div>
                        <div class="faq-answer">
                            <p>If you approach or exceed your plan limits (such as team members or integrations), we'll notify you and provide options to either upgrade to a higher tier plan or purchase additional capacity as needed. We won't automatically charge you or restrict your service without prior notification.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Do you offer a refund if I'm not satisfied?</h3>
                            <span class="faq-icon"><i class="fas fa-plus"></i></span>
                        </div>
                        <div class="faq-answer">
                            <p>We offer a 30-day money-back guarantee for all new subscriptions. If you're not completely satisfied with our service within the first 30 days, contact our support team, and we'll process a full refund. For annual subscriptions beyond the 30-day period, we offer prorated refunds for the unused portion.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="faq-cta">
                <p>Still have questions?</p>
                <a href="#" class="btn btn-outline">Contact Sales</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="pricing-cta">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Optimize Your SaaS Ecosystem?</h2>
                <p>Join thousands of businesses that have transformed their SaaS strategy with thinkwedid</p>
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
    <script src="{{ asset('assets/script/pricing.js') }}"></script>
@endsection