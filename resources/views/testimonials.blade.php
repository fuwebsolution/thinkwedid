@extends('layouts.app')
@section('title', 'thinkwedid - SaaS Platform Marketplace')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/style/testimonials.css') }}">
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Customer Success Stories</h1>
            <p>Discover how businesses like yours are transforming their SaaS ecosystem with thinkwedid</p>
        </div>
        <div class="shape-divider">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- Testimonial Stats -->
    <section class="testimonial-stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-value">2,500+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">$42M+</div>
                    <div class="stat-label">Customer Savings</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">98%</div>
                    <div class="stat-label">Satisfaction Rate</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">4.9/5</div>
                    <div class="stat-label">Average Rating</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Testimonials -->
    <section class="featured-testimonials">
        <div class="container">
            <div class="section-header">
                <h2>Featured Success Stories</h2>
                <p>See how our customers are achieving remarkable results</p>
            </div>
            
            <div class="featured-grid">
                <!-- Featured Testimonial 1 -->
                <div class="featured-testimonial">
                    <div class="testimonial-image">
                        <img src="https://img.freepik.com/premium-vector/man-sits-desk-with-computer-it_978445-438.jpg" alt="TechGrowth Inc.">
                    </div>
                    <div class="testimonial-content">
                        <div class="company-logo">
                            <img src="https://www.techgrowthohio.com/wp-content/uploads/2022/12/TechGrowth-hz-signature.png" alt="TechGrowth Inc. Logo">
                        </div>
                        <div class="testimonial-quote">
                            <i class="fas fa-quote-left"></i>
                            <p>"thinkwedid has completely transformed how we manage our SaaS ecosystem. We've reduced our software spend by 32% while actually increasing the value we get from our tech stack. The AI-powered recommendations have been spot-on for our specific needs."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://suitmeup.pictures/full-demo/26.webp" alt="Robert Chen">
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
                            <div class="metric">
                                <span class="metric-value">45%</span>
                                <span class="metric-label">Faster Deployment</span>
                            </div>
                        </div>
                        <a href="#" class="btn btn-outline">Read Full Case Study</a>
                    </div>
                </div>
                
                <!-- Featured Testimonial 2 -->
                <div class="featured-testimonial reverse">
                    <div class="testimonial-image">
                        <img src="https://img.freepik.com/premium-photo/cartoon-drawing-city-with-people-around-it_659788-686.jpg?semt=ais_hybrid&w=740" alt="LaunchPad Ventures">
                    </div>
                    <div class="testimonial-content">
                        <div class="company-logo">
                            <img src="https://www.golaunchpad.io/dist/assets/img/illustrations/Ad_Graphcs_LP_Logo_1200x300.png" alt="LaunchPad Ventures Logo">
                        </div>
                        <div class="testimonial-quote">
                            <i class="fas fa-quote-left"></i>
                            <p>"As a growing startup, we needed to optimize our SaaS stack without compromising on quality. thinkwedid helped us find the right tools at the right price, saving us over $45,000 annually. Their one-click integration feature saved our engineering team countless hours."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://cdn.pixabay.com/photo/2024/08/31/21/30/ai-generated-9012418_1280.png" alt="Jessica Wong">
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
                            <div class="metric">
                                <span class="metric-value">60%</span>
                                <span class="metric-label">Time Saved</span>
                            </div>
                        </div>
                        <a href="#" class="btn btn-outline">Read Full Case Study</a>
                    </div>
                </div>
                
                <!-- Featured Testimonial 3 -->
                <div class="featured-testimonial">
                    <div class="testimonial-image">
                        <img src="https://img.freepik.com/premium-photo/modern-innovation-hub-with-aipowered-tech-futuristic-digital-screens-costeffective-solutions_980716-570973.jpg?semt=ais_hybrid&w=740" alt="Global Enterprises Ltd.">
                    </div>
                    <div class="testimonial-content">
                        <div class="company-logo">
                            <img src="https://logo.pro-wizard.com/logomaker/designer/data-gallery/e5452.jpg" alt="Global Enterprises Ltd. Logo">
                        </div>
                        <div class="testimonial-quote">
                            <i class="fas fa-quote-left"></i>
                            <p>"The Enterprise plan has been a game-changer for our IT department. We now have complete visibility into our SaaS ecosystem, and the dedicated success manager has been invaluable in helping us optimize our tech stack across multiple departments."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="images/testimonial-3.jpg" alt="Marcus Johnson">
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
                            <div class="metric">
                                <span class="metric-value">85%</span>
                                <span class="metric-label">Compliance Rate</span>
                            </div>
                        </div>
                        <a href="#" class="btn btn-outline">Read Full Case Study</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Testimonials -->
    <section class="video-testimonials">
        <div class="container">
            <div class="section-header">
                <h2>Hear From Our Customers</h2>
                <p>Watch how thinkwedid is making a difference</p>
            </div>
            
            <div class="video-grid">
                <div class="video-testimonial">
                    <div class="video-thumbnail" data-video-id="video1">
                        <img src="https://img.freepik.com/premium-photo/smiling-businessman-working-laptop-while-sitting-modern-office-colleagues-background_386185-8055.jpg" alt="Acme Corp Testimonial">
                        <div class="play-button">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    <div class="video-info">
                        <h3>How Acme Corp Saved $120K</h3>
                        <p>Sarah Miller, VP of Technology</p>
                    </div>
                </div>
                
                <div class="video-testimonial">
                    <div class="video-thumbnail" data-video-id="video2">
                        <img src="https://img.freepik.com/premium-photo/man-sitting-desk-with-computer_1072138-122965.jpg?w=360" alt="Nexus Solutions Testimonial">
                        <div class="play-button">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    <div class="video-info">
                        <h3>Nexus Solutions' Integration Story</h3>
                        <p>David Park, CTO</p>
                    </div>
                </div>
                
                <div class="video-testimonial">
                    <div class="video-thumbnail" data-video-id="video3">
                        <img src="https://img.freepik.com/premium-photo/smiling-man-sitting-office-working-his-computer-busy-with-work-portrait_693425-19575.jpg">
                        <div class="play-button">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    <div class="video-info">
                        <h3>Horizon Financial's Security Journey</h3>
                        <p>Michael Torres, CISO</p>
                    </div>
                </div>
            </div>
            
            <!-- Video Modal -->
            <div class="video-modal" id="videoModal">
                <div class="modal-content">
                    <span class="close-modal">&times;</span>
                    <div class="video-container">
                        <iframe id="videoFrame" src="/placeholder.png" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Customer Reviews Grid -->
    <section class="reviews-grid-section">
        <div class="container">
            <div class="section-header">
                <h2>What Our Customers Are Saying</h2>
                <p>Trusted by businesses of all sizes across industries</p>
            </div>
            
            <div class="reviews-grid">
                @foreach($reviews as $review)
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <img src="{{ asset($review->user->avatar) ?? 'https://cdn-icons-png.flaticon.com/512/5951/5951752.png' }}" alt="{{ $review->user->name }}">
                                <div>
                                    <h4>{{ $review->user->name }}</h4>
                                    <p>{{ $review->user->title ?? 'Customer' }}</p> <!-- Optional title if available -->
                                </div>
                            </div>
                            <div class="review-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <i class="fas fa-star"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                        <div class="review-content">
                            <p>"{{ $review->review }}"</p>
                        </div>
                    </div>
                @endforeach
            </div>
    
            <div class="reviews-cta">
                <a href="#" class="btn btn-outline">Load More Reviews</a>
            </div>
        </div>
    </section>


    <!-- Case Studies -->
    <section class="case-studies">
        <div class="container">
            <div class="section-header">
                <h2>Detailed Case Studies</h2>
                <p>Explore in-depth success stories from our customers</p>
            </div>
            
            <div class="case-studies-grid">
                <!-- Case Study 1 -->
                <div class="case-study-card">
                    <div class="case-study-image">
                        <img src="https://acropolium.com/img/articles/technology-stack-for-saas/img07.jpg" alt="TechGrowth Inc. Case Study">
                        <div class="case-study-category">Technology</div>
                    </div>
                    <div class="case-study-content">
                        <h3>How TechGrowth Optimized Their SaaS Stack</h3>
                        <p>Learn how this fast-growing tech company reduced SaaS spend by 32% while improving productivity.</p>
                        <div class="case-study-metrics">
                            <div class="metric">
                                <span class="metric-value">32%</span>
                                <span class="metric-label">Cost Savings</span>
                            </div>
                            <div class="metric">
                                <span class="metric-value">25%</span>
                                <span class="metric-label">Productivity Gain</span>
                            </div>
                        </div>
                        <a href="#" class="btn btn-outline">Read Case Study</a>
                    </div>
                </div>
                
                <!-- Case Study 2 -->
                <div class="case-study-card">
                    <div class="case-study-image">
                        <img src="https://media.licdn.com/dms/image/v2/D4D12AQGefW1LpOqwog/article-cover_image-shrink_600_2000/article-cover_image-shrink_600_2000/0/1706289888092?e=2147483647&v=beta&t=Z04MKOKqplWiNd__51pkc6aEb9wxufvm6tXmYPjBJog" alt="HealthPlus Case Study">
                        <div class="case-study-category">Healthcare</div>
                    </div>
                    <div class="case-study-content">
                        <h3>HealthPlus: Securing Patient Data Across 50+ SaaS Apps</h3>
                        <p>Discover how this healthcare provider achieved HIPAA compliance across their entire SaaS ecosystem.</p>
                        <div class="case-study-metrics">
                            <div class="metric">
                                <span class="metric-value">100%</span>
                                <span class="metric-label">HIPAA Compliance</span>
                            </div>
                            <div class="metric">
                                <span class="metric-value">45%</span>
                                <span class="metric-label">Risk Reduction</span>
                            </div>
                        </div>
                        <a href="#" class="btn btn-outline">Read Case Study</a>
                    </div>
                </div>
                
                <!-- Case Study 3 -->
                <div class="case-study-card">
                    <div class="case-study-image">
                        <img src="https://fastercapital.com/i/Governance--World-Bank-s-Role-in-Promoting-Good-Governance-Worldwide--The-Way-Forward-for-World-Banks-Governance-Agenda.webp" alt="Global Bank Case Study">
                        <div class="case-study-category">Finance</div>
                    </div>
                    <div class="case-study-content">
                        <h3>Global Bank's Journey to SaaS Governance</h3>
                        <p>See how this financial institution implemented robust governance across 200+ SaaS applications.</p>
                        <div class="case-study-metrics">
                            <div class="metric">
                                <span class="metric-value">$1.2M</span>
                                <span class="metric-label">Annual Savings</span>
                            </div>
                            <div class="metric">
                                <span class="metric-value">99.9%</span>
                                <span class="metric-label">Compliance Rate</span>
                            </div>
                        </div>
                        <a href="#" class="btn btn-outline">Read Case Study</a>
                    </div>
                </div>
            </div>
            
            <div class="case-studies-cta">
                <a href="#" class="btn btn-primary">View All Case Studies</a>
            </div>
        </div>
    </section>

    <!-- Industry Testimonials -->
    <section class="industry-testimonials">
        <div class="container">
            <div class="section-header">
                <h2>Success Across Industries</h2>
                <p>See how organizations in your industry are benefiting</p>
            </div>
            
            <div class="industry-tabs">
                <div class="tabs-nav">
                    <button class="tab-btn active" data-tab="technology">Technology</button>
                    <button class="tab-btn" data-tab="healthcare">Healthcare</button>
                    <button class="tab-btn" data-tab="finance">Finance</button>
                    <button class="tab-btn" data-tab="education">Education</button>
                    <button class="tab-btn" data-tab="retail">Retail</button>
                    <button class="tab-btn" data-tab="manufacturing">Manufacturing</button>
                </div>
                
                <div class="tabs-content">
                    <!-- Technology Tab -->
                    <div class="tab-pane active" id="technology">
                        <div class="industry-content">
                            <div class="industry-info">
                                <h3>Technology Companies</h3>
                                <p>Tech companies are leveraging thinkwedid to streamline their SaaS operations, reduce redundancy, and accelerate innovation.</p>
                                <ul class="industry-benefits">
                                    <li><i class="fas fa-check-circle"></i> Eliminate duplicate SaaS tools across engineering teams</li>
                                    <li><i class="fas fa-check-circle"></i> Accelerate software deployment with one-click integrations</li>
                                    <li><i class="fas fa-check-circle"></i> Ensure security compliance across the entire tech stack</li>
                                    <li><i class="fas fa-check-circle"></i> Optimize spend on development and productivity tools</li>
                                </ul>
                                <div class="industry-metrics">
                                    <div class="metric">
                                        <span class="metric-value">35%</span>
                                        <span class="metric-label">Average Cost Savings</span>
                                    </div>
                                    <div class="metric">
                                        <span class="metric-value">60%</span>
                                        <span class="metric-label">Faster Deployment</span>
                                    </div>
                                </div>
                            </div>
                            <div class="industry-logos">
                                <div class="logo-grid">
                                    <img src="https://marketplace.canva.com/EAF1kJubgwA/1/0/1600w/canva-blue-and-white-modern-technology-company-logo-fAFQqyuW2Co.jpg" alt="Tech Company 1">
                                    <img src="https://img.freepik.com/free-vector/gradient-abstract-technology-company-logotype_52683-9702.jpg?semt=ais_hybrid&w=740" alt="Tech Company 2">
                                    <img src="https://cdn.logojoy.com/wp-content/uploads/2018/05/30162614/1433.png" alt="Tech Company 3">
                                    <img src="https://cdn.logojoy.com/wp-content/uploads/2018/05/30162631/1831-768x591.png" alt="Tech Company 4">
                                    <img src="https://cms-assets.tutsplus.com/cdn-cgi/image/width=850/uploads/users/1631/posts/32707/item-list-card/TechLogos19_copy.jpg" alt="Tech Company 5">
                                    <img src="https://img.freepik.com/premium-vector/hexagon-technology-logo-colorful-gradient-abstract_343694-528.jpg" alt="Tech Company 6">
                                </div>
                                <a href="#" class="btn btn-outline">View Tech Case Studies</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Healthcare Tab -->
                    <div class="tab-pane" id="healthcare">
                        <div class="industry-content">
                            <div class="industry-info">
                                <h3>Healthcare Organizations</h3>
                                <p>Healthcare providers trust thinkwedid to maintain HIPAA compliance, secure patient data, and optimize clinical workflows.</p>
                                <ul class="industry-benefits">
                                    <li><i class="fas fa-check-circle"></i> Ensure HIPAA compliance across all SaaS applications</li>
                                    <li><i class="fas fa-check-circle"></i> Secure patient data with comprehensive security monitoring</li>
                                    <li><i class="fas fa-check-circle"></i> Streamline clinical workflows with integrated systems</li>
                                    <li><i class="fas fa-check-circle"></i> Reduce IT costs while improving patient care</li>
                                </ul>
                                <div class="industry-metrics">
                                    <div class="metric">
                                        <span class="metric-value">28%</span>
                                        <span class="metric-label">Average Cost Savings</span>
                                    </div>
                                    <div class="metric">
                                        <span class="metric-value">100%</span>
                                        <span class="metric-label">HIPAA Compliance</span>
                                    </div>
                                </div>
                            </div>
                            <div class="industry-logos">
                                <div class="logo-grid">
                                    <img src="https://cdn.sanity.io/images/kts928pd/production/0845d425bb81f3670917176ab866f576e218caba-731x731.png" alt="Healthcare Company 1">
                                    <img src="https://img.freepik.com/free-vector/health-care-logo-icon_125964-471.jpg?semt=ais_hybrid&w=740" alt="Healthcare Company 2">
                                    <img src="https://static.vecteezy.com/system/resources/previews/010/071/545/non_2x/healthcare-logo-design-medical-logo-design-template-vector.jpg" alt="Healthcare Company 3">
                                    <img src="https://img.freepik.com/premium-vector/logo-health-care-your-care_624194-632.jpg?semt=ais_hybrid&w=740" alt="Healthcare Company 4">
                                    <img src="https://i.pinimg.com/736x/2a/35/b1/2a35b15e65c10785fb21d0f7a63e1a72.jpg" alt="Healthcare Company 5">
                                    <img src="https://d1csarkz8obe9u.cloudfront.net/posterpreviews/health-logo%2C-health-and-medical-logo-design-template-964f3c2e2f1400704569e78bd65632fe_screen.jpg?ts=1665575394" alt="Healthcare Company 6">
                                </div>
                                <a href="#" class="btn btn-outline">View Healthcare Case Studies</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Finance Tab -->
                    <div class="tab-pane" id="finance">
                        <!-- Similar structure to other tabs -->
                        <div class="industry-content">
                            <div class="industry-info">
                                <h3>Financial Institutions</h3>
                                <p>Banks and financial services firms rely on thinkwedid for regulatory compliance, cost optimization, and secure integrations.</p>
                                <ul class="industry-benefits">
                                    <li><i class="fas fa-check-circle"></i> Maintain regulatory compliance across all SaaS tools</li>
                                    <li><i class="fas fa-check-circle"></i> Secure sensitive financial data with advanced monitoring</li>
                                    <li><i class="fas fa-check-circle"></i> Optimize spend on financial and analytical software</li>
                                    <li><i class="fas fa-check-circle"></i> Streamline vendor management and risk assessment</li>
                                </ul>
                                <div class="industry-metrics">
                                    <div class="metric">
                                        <span class="metric-value">42%</span>
                                        <span class="metric-label">Average Cost Savings</span>
                                    </div>
                                    <div class="metric">
                                        <span class="metric-value">99.9%</span>
                                        <span class="metric-label">Compliance Rate</span>
                                    </div>
                                </div>
                            </div>
                            <div class="industry-logos">
                                <div class="logo-grid">
                                    <img src="https://t4.ftcdn.net/jpg/05/34/79/41/360_F_534794171_1BEpU1VeRn77E2jwPO73otkc3GKqDEK6.jpg" alt="Finance Company 1">
                                    <img src="https://img.freepik.com/free-vector/abstract-graphic-logo_1043-36.jpg" alt="Finance Company 2">
                                    <img src="https://img.freepik.com/premium-vector/free-vector-finance-logo-your-company_36293-37.jpg?semt=ais_hybrid&w=740" alt="Finance Company 3">
                                    <img src="https://marketplace.canva.com/EAGQZhT83lg/1/0/1600w/canva-dark-green-modern-illustrative-finance-service-logo-GTKa2Yxea4Y.jpg" alt="Finance Company 4">
                                    <img src="https://marketplace.canva.com/EAFpJLtm2rU/2/0/1600w/canva-colorful-abstract-financial-investment-free-logo-nAtpV-7Q_ag.jpg" alt="Finance Company 5">
                                    <img src="https://static.vecteezy.com/system/resources/thumbnails/007/264/787/small_2x/business-finance-logo-template-illustration-free-vector.jpg" alt="Finance Company 6">
                                </div>
                                <a href="#" class="btn btn-outline">View Finance Case Studies</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Education Tab -->
                    <div class="tab-pane" id="education">
                        <!-- Content for Education tab -->
                        <div class="industry-content">
                            <div class="industry-info">
                                <h3>Educational Institutions</h3>
                                <p>Schools and universities use thinkwedid to manage educational software, protect student data, and maximize limited budgets.</p>
                                <ul class="industry-benefits">
                                    <li><i class="fas fa-check-circle"></i> Ensure FERPA compliance across all educational software</li>
                                    <li><i class="fas fa-check-circle"></i> Maximize impact of limited technology budgets</li>
                                    <li><i class="fas fa-check-circle"></i> Streamline software access for students and faculty</li>
                                    <li><i class="fas fa-check-circle"></i> Integrate learning management systems seamlessly</li>
                                </ul>
                                <div class="industry-metrics">
                                    <div class="metric">
                                        <span class="metric-value">31%</span>
                                        <span class="metric-label">Average Cost Savings</span>
                                    </div>
                                    <div class="metric">
                                        <span class="metric-value">40%</span>
                                        <span class="metric-label">Admin Time Saved</span>
                                    </div>
                                </div>
                            </div>
                            <div class="industry-logos">
                                <div class="logo-grid">
                                    <img src="https://img.freepik.com/free-vector/vector-education-logo_779267-2058.jpg" alt="Education Institution 1">
                                    <img src="https://img.freepik.com/premium-vector/education-logo-design-template_567288-268.jpg" alt="Education Institution 2">
                                    <img src="https://img.freepik.com/premium-vector/education-point-logo-design-template_145155-2194.jpg" alt="Education Institution 3">
                                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQV4DXA5TN3oxn0ZEuAxmPNnxA8ameucq_ABUwNg-ouVJCa5pidOZZXE22qzWcAVjkXpDM&usqp=CAU" alt="Education Institution 4">
                                    <img src="https://i.pinimg.com/736x/9f/10/28/9f102808a06b8461554467d60edba8a8.jpg" alt="Education Institution 5">
                                    <img src="https://img.freepik.com/premium-vector/educational-logo-template-school-collage_546680-50.jpg" alt="Education Institution 6">
                                </div>
                                <a href="#" class="btn btn-outline">View Education Case Studies</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Retail Tab -->
                    <div class="tab-pane" id="retail">
                        <!-- Content for Retail tab -->
                        <div class="industry-content">
                            <div class="industry-info">
                                <h3>Retail & E-commerce</h3>
                                <p>Retailers leverage thinkwedid to integrate commerce platforms, optimize marketing tools, and enhance customer experiences.</p>
                                <ul class="industry-benefits">
                                    <li><i class="fas fa-check-circle"></i> Integrate e-commerce, POS, and inventory systems</li>
                                    <li><i class="fas fa-check-circle"></i> Optimize marketing and customer engagement tools</li>
                                    <li><i class="fas fa-check-circle"></i> Secure customer data across all touchpoints</li>
                                    <li><i class="fas fa-check-circle"></i> Reduce technology costs while improving experiences</li>
                                </ul>
                                <div class="industry-metrics">
                                    <div class="metric">
                                        <span class="metric-value">33%</span>
                                        <span class="metric-label">Average Cost Savings</span>
                                    </div>
                                    <div class="metric">
                                        <span class="metric-value">28%</span>
                                        <span class="metric-label">Faster Deployment</span>
                                    </div>
                                </div>
                            </div>
                            <div class="industry-logos">
                                <div class="logo-grid">
                                    <img src="https://img.freepik.com/premium-vector/beautiful-unique-logo-design-ecommerce-retail-company_1287271-14571.jpg" alt="Retail Company 1">
                                    <img src="https://img.freepik.com/premium-vector/beautiful-unique-logo-design-ecommerce-retail-company_1287271-14642.jpg?w=360" alt="Retail Company 2">
                                    <img src="https://img.freepik.com/premium-vector/beautiful-unique-logo-design-ecommerce-retail-company_1287271-11657.jpg" alt="Retail Company 3">
                                    <img src="https://img.freepik.com/premium-vector/beautiful-unique-logo-design-ecommerce-retail-company_1287271-10865.jpg" alt="Retail Company 4">
                                    <img src="https://img.freepik.com/premium-vector/beautiful-unique-logo-design-ecommerce-retail-company_1287271-14782.jpg" alt="Retail Company 5">
                                    <img src="https://img.freepik.com/premium-vector/beautiful-unique-logo-design-ecommerce-retail-company_1287271-11920.jpg" alt="Retail Company 6">
                                </div>
                                <a href="#" class="btn btn-outline">View Retail Case Studies</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Manufacturing Tab -->
                    <div class="tab-pane" id="manufacturing">
                        <!-- Content for Manufacturing tab -->
                        <div class="industry-content">
                            <div class="industry-info">
                                <h3>Manufacturing Companies</h3>
                                <p>Manufacturers use thinkwedid to connect production systems, optimize supply chain software, and drive digital transformation.</p>
                                <ul class="industry-benefits">
                                    <li><i class="fas fa-check-circle"></i> Integrate ERP, MES, and supply chain systems</li>
                                    <li><i class="fas fa-check-circle"></i> Optimize IoT and production monitoring tools</li>
                                    <li><i class="fas fa-check-circle"></i> Secure operational technology integrations</li>
                                    <li><i class="fas fa-check-circle"></i> Drive digital transformation initiatives</li>
                                </ul>
                                <div class="industry-metrics">
                                    <div class="metric">
                                        <span class="metric-value">29%</span>
                                        <span class="metric-label">Average Cost Savings</span>
                                    </div>
                                    <div class="metric">
                                        <span class="metric-value">35%</span>
                                        <span class="metric-label">Efficiency Gain</span>
                                    </div>
                                </div>
                            </div>
                            <div class="industry-logos">
                                <div class="logo-grid">
                                    <img src="https://d4l6e04z43qjx.cloudfront.net/img/manufacturing/manufacturing-logo-maker-1.png" alt="Manufacturing Company 1">
                                    <img src="https://www.designmantic.com/logo-images/167643.png?company=Company%20Name&keyword=manufacturing&slogan=&verify=1" alt="Manufacturing Company 2">
                                    <img src="https://www.shutterstock.com/image-vector/vector-icon-factory-logo-industrial-260nw-1929786770.jpg" alt="Manufacturing Company 3">
                                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRfGUG9B8dXHvrp7wHLwR8a_e_ULS69COSYYu1Fr81mTq6b01kp2E2iyCuy9_qp7MAFENE&usqp=CAU" alt="Manufacturing Company 4">
                                    <img src="https://t3.ftcdn.net/jpg/01/75/60/60/360_F_175606019_ix6oZ4PrgVsqhBArlGHronACbvdgDYjl.jpg" alt="Manufacturing Company 5">
                                    <img src="https://d1csarkz8obe9u.cloudfront.net/posterpreviews/manufacturing-logo-design-template-c4f916e843637b1131909e34c4499a5b_screen.jpg?ts=1712223148" alt="Manufacturing Company 6">
                                </div>
                                <a href="#" class="btn btn-outline">View Manufacturing Case Studies</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ratings & Reviews -->
    <section class="ratings-section">
        <div class="container">
            <div class="section-header">
                <h2>Trusted by Thousands</h2>
                <p>See what the industry experts have to say</p>
            </div>
            
            <div class="ratings-grid">
                <div class="rating-card">
                    <div class="platform-logo">
                        <img src="https://www.cdnlogo.com/logos/g/21/g2-reviews.svg" alt="G2 Logo">
                    </div>
                    <div class="rating-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <span class="rating-value">4.8/5</span>
                    </div>
                    <div class="rating-badges">
                        <div class="badge">
                            <span>Leader</span>
                            <span>2025</span>
                        </div>
                        <div class="badge">
                            <span>Best ROI</span>
                            <span>Enterprise</span>
                        </div>
                    </div>
                    <a href="#" class="rating-link">Read G2 Reviews <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="rating-card">
                    <div class="platform-logo">
                        <img src="https://seekvectorlogo.net/wp-content/uploads/2019/07/capterra-inc-vector-logo.png" alt="Capterra Logo">
                    </div>
                    <div class="rating-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <span class="rating-value">4.9/5</span>
                    </div>
                    <div class="rating-badges">
                        <div class="badge">
                            <span>Emerging</span>
                            <span>Favorite</span>
                        </div>
                        <div class="badge">
                            <span>Best Ease</span>
                            <span>of Use</span>
                        </div>
                    </div>
                    <a href="#" class="rating-link">Read Capterra Reviews <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="rating-card">
                    <div class="platform-logo">
                        <img src="data:image/png;base64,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" alt="Trustpilot Logo">
                    </div>
                    <div class="rating-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <span class="rating-value">4.7/5</span>
                    </div>
                    <div class="rating-badges">
                        <div class="badge">
                            <span>Excellent</span>
                            <span>Service</span>
                        </div>
                        <div class="badge">
                            <span>2,500+</span>
                            <span>Reviews</span>
                        </div>
                    </div>
                    <a href="#" class="rating-link">Read Trustpilot Reviews <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="rating-card">
                    <div class="platform-logo">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRhzUyWPLpV3DSptKqM88vvutJSxF7LVu1PXQ&s" alt="Gartner Logo">
                    </div>
                    <div class="rating-info">
                        <div class="gartner-badge">
                            <span>Cool Vendor</span>
                            <span>2025</span>
                        </div>
                    </div>
                    <div class="rating-quote">
                        <p>"A standout solution for SaaS management with innovative AI capabilities."</p>
                    </div>
                    <a href="#" class="rating-link">Read Gartner Report <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Submit Your Story -->
    <section class="submit-story">
        <div class="container">
            <div class="submit-story-content">
                <div class="submit-story-text">
                    <h2>Share Your Success Story</h2>
                    <p>Are you a thinkwedid customer with a story to tell? We'd love to hear about your experience and potentially feature your success story.</p>
                    <ul class="submit-benefits">
                        <li><i class="fas fa-check-circle"></i> Get featured on our website and marketing materials</li>
                        <li><i class="fas fa-check-circle"></i> Receive exclusive thinkwedid merchandise</li>
                        <li><i class="fas fa-check-circle"></i> Join our customer advisory board</li>
                        <li><i class="fas fa-check-circle"></i> Earn credits toward your subscription</li>
                    </ul>
                </div>
                <div class="submit-story-form">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
            
                <form action="{{ route('success-stories.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="John Smith" required>
                    </div>
                    <div class="form-group">
                        <label for="company">Company Name</label>
                        <input type="text" id="company" name="company" class="form-control" placeholder="Acme Inc.">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="john@acme.com" required>
                    </div>
                    <div class="form-group">
                        <label for="story">Your Success Story</label>
                        <textarea id="story" name="story" class="form-control" rows="4" placeholder="Tell us how thinkwedid has helped your business..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="results">Results Achieved</label>
                        <input type="text" id="results" name="results" class="form-control" placeholder="e.g., 30% cost savings, 50% faster deployments">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Submit Your Storys</button>
                </form>
            </div>

            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="testimonial-cta">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Join Our Success Stories?</h2>
                <p>Start optimizing your SaaS ecosystem today and become our next success story</p>
                <div class="cta-buttons">
                    <a href="#" class="btn btn-primary btn-lg">Start Free Trial</a>
                    <a href="https://wa.me/923308298564?text=Hi%20I%20would%20like%20to%20schedule%20a%20demo%20for%20your%20services." class="btn btn-outline btn-lg" style="border: 1px solid #fff; color: #fff;">Schedule Demo</a>
                </div>
                <div class="cta-note">
                    <i class="fas fa-check-circle"></i>
                    <span>No credit card required • 14-day free trial • Cancel anytime</span>
                </div>
            </div>
        </div>
    </section>
    <script src="{{ asset('assets/script/testimonials.js') }}"></script>
@endsection