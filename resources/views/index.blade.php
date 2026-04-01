@extends('layouts.app')
@section('title', 'thinkwedid - SaaS Platform Marketplace')
@section('content')
<style>
    :root {
  --animation-primary-color: #c8dc71;
  --animation-gradient-color: linear-gradient(180deg, #d2ff00 0%, #00d2ff 100%);
}


.head1 {
  color: #250059;
  background: -webkit-linear-gradient(25deg, #250059, #b700ff);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-size: 1.3rem;
  font-weight: 500;
  overflow: hidden;
  white-space: nowrap;
  /*border-right: 2px solid;*/
  animation: type 1.5s steps(90) 1.5s 1 normal both, cursor 1s step-end infinite;
  position: relative;
}

@keyframes type {
  from {
    width: 0;
  }

  to {
    width: 100%;
  }
}

@keyframes cursor {
  50% {
    border-color: transparent;
  }
}

@media (max-width: 768px) {
 .head1 {
  font-size: 0.9rem;
}   
}


</style>
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                  <div>
                    <h6 class="type head1">Introducing Pakistan’s First SaaS Marketplace Platform</h6>
                  </div>
                <h1>Discover & Connect with Premium SaaS Solutions</h1>
                <p>Find the perfect software tools to grow your business, automate workflows, and boost productivity - all in one marketplace.</p>
                <div class="hero-buttons">
                    <a href="{{ route('get.started') }}" class="btn btn-primary">Get Started</a>
                    <a href="{{ route('category') }}" class="btn btn-outline">Explore Products</a>
                </div>
                <div class="hero-stats">
                    <div class="stat">
                        <h3>500+</h3>
                        <p>SaaS Products</p>
                    </div>
                    <div class="stat">
                        <h3>50k+</h3>
                        <p>Happy Users</p>
                    </div>
                    <div class="stat">
                        <h3>99%</h3>
                        <p>Satisfaction</p>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <img src="https://img.freepik.com/premium-photo/3d-rendering-rocket-spaceship-launch-concept-startups-creating-something-new_742418-19660.jpg?semt=ais_hybrid&w=740" alt="SaaS Platform Illustration">
            </div>
        </div>
        <div class="shape-divider">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- Trusted By Section -->
    <section class="trusted-by">
        <div class="container">
            <h2>Trusted by leading companies worldwide</h2>
            <div class="logos">
                <img src="https://ichef.bbci.co.uk/images/ic/256xn/p03t1rrt.jpg" alt="Company Logo">
                <img src="https://i.pinimg.com/736x/dc/1c/1c/dc1c1cf7174bb9109846f410b15eb35a.jpg" alt="Company Logo">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS3xWOZ2bWBpf8-66bJsDABia9WPM79zgiArC2YETyxup5Ie27fcw8xzz_ZBy15yZuVews&usqp=CAU" alt="Company Logo">
                <img src="https://t3.ftcdn.net/jpg/06/39/87/60/360_F_639876078_f7DlXZnqXtEoFNEQjvtWOeCx3wnm9hA1.jpg" alt="Company Logo">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR2IvSBB3S5ECtO_3XwgquTYh9vG-aPP1i9ZO5HtaD-EtFkJS3FCDnP4Y8rvHD4wS_7Lc4&usqp=CAU" alt="Company Logo">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSQzNjyI9kNX3LsUL-Nzdo2Vwa4jrDHLfcbM5-PdsQWvl6zIJU0hJvuWi9Y5G02SM30cp0&usqp=CAU" alt="Company Logo">
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories" id="categories">
        <div class="container">
            <div class="section-header">
                <h2>Explore SaaS Categories</h2>
                <p>Discover the perfect tools for your specific needs across various categories</p>
            </div>
    
            <div class="category-grid">
                @foreach ($categories->take(6) as $index => $category)
                    <div class="category-card">
                        <div class="icon">
                            @switch($index)
                                @case(0) <i class="fas fa-cloud"></i> @break
                                @case(1) <i class="fas fa-chart-line"></i> @break
                                @case(2) <i class="fas fa-users"></i> @break
                                @case(3) <i class="fas fa-cogs"></i> @break
                                @case(4) <i class="fas fa-lock"></i> @break
                                @case(5) <i class="fas fa-mobile-alt"></i> @break
                                @default <i class="fas fa-folder"></i>
                            @endswitch
                        </div>
                        <h3>{{ $category->title }}</h3>
                        <p>{{ $category->description ?? 'Explore tools in this category' }}</p>
                        <div class="card-footer">
                            <a href="{{ route('category.products', $category->id) }}" class="learn-more">
                                Explore <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
    
            <div class="categories-cta">
                <a href="{{ route('category') }}" class="btn btn-primary">View All Categories</a>
            </div>
        </div>
    </section>




    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose thinkwedid</h2>
                <p>We make finding and implementing SaaS solutions simple and efficient</p>
            </div>
            <div class="features-grid">
                <div class="feature">
                    <div class="feature-content">
                        <h3>Curated Selection</h3>
                        <p>We carefully vet and select only the best SaaS products to ensure quality and reliability for your business needs.</p>
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> Quality assurance</li>
                            <li><i class="fas fa-check"></i> Verified vendors</li>
                            <li><i class="fas fa-check"></i> Regular updates</li>
                        </ul>
                    </div>
                    <div class="feature-image">
                        <img src="https://cdn3d.iconscout.com/3d/premium/thumb/follow-3d-icon-download-in-png-blend-fbx-gltf-file-formats--like-logo-follower-social-media-internet-pack-network-communication-icons-8689352.png?f=webp" alt="Curated Selection">
                    </div>
                </div>
                <div class="feature reverse">
                    <div class="feature-content">
                        <h3>Seamless Integration</h3>
                        <p>Connect your favorite tools effortlessly with our integration guides and support to create a cohesive tech stack.</p>
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> API documentation</li>
                            <li><i class="fas fa-check"></i> Integration tutorials</li>
                            <li><i class="fas fa-check"></i> Technical support</li>
                        </ul>
                    </div>
                    <div class="feature-image">
                        <img src="https://img.freepik.com/premium-photo/seamless-technology-integration-3d-flat-cartoon-icons-as-business-banner-featuring-essential-elem_980716-128207.jpg" alt="Seamless Integration">
                    </div>
                </div>
                <div class="feature">
                    <div class="feature-content">
                        <h3>Exclusive Deals</h3>
                        <p>Access special pricing and exclusive offers available only to thinkwedid members, saving you money on premium software.</p>
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> Member discounts</li>
                            <li><i class="fas fa-check"></i> Bundle offers</li>
                            <li><i class="fas fa-check"></i> Extended trials</li>
                        </ul>
                    </div>
                    <div class="feature-image">
                        <img src="https://www.shutterstock.com/image-illustration/3d-open-gift-box-alarm-600nw-2236801203.jpg" alt="Exclusive Deals">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <div class="section-header">
                <h2>How It Works</h2>
                <p>Get started with thinkwedid in just a few simple steps</p>
            </div>
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Create an Account</h3>
                        <p>Sign up for free and complete your profile to get personalized recommendations.</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Explore Categories</h3>
                        <p>Browse through our extensive catalog of SaaS products organized by category.</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>Compare Options</h3>
                        <p>Use our comparison tools to evaluate features, pricing, and user reviews.</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h3>Get Started</h3>
                        <p>Subscribe to your chosen solutions with exclusive discounts and start using them right away.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    {{-- <section class="pricing" id="pricing">
        <div class="container">
            <div class="section-header">
                <h2>Simple, Transparent Pricing</h2>
                <p>Choose the plan that works best for your business needs</p>
            </div>
            <div class="pricing-toggle">
                <span>Monthly</span>
                <label class="switch">
                    <input type="checkbox" id="pricing-toggle">
                    <span class="slider round"></span>
                </label>
                <span>Yearly <span class="save-badge">Save 20%</span></span>
            </div>
            <div class="pricing-grid">
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>Starter</h3>
                        <div class="price">
                            <span class="monthly">$29</span>
                            <span class="yearly">$279</span>
                            <span>/month</span>
                        </div>
                        <p>Perfect for individuals and small teams</p>
                    </div>
                    <div class="pricing-features">
                        <ul>
                            <li><i class="fas fa-check"></i> Access to 100+ SaaS tools</li>
                            <li><i class="fas fa-check"></i> Basic integration support</li>
                            <li><i class="fas fa-check"></i> 5% discount on all subscriptions</li>
                            <li><i class="fas fa-check"></i> Email support</li>
                            <li class="disabled"><i class="fas fa-times"></i> Dedicated account manager</li>
                            <li class="disabled"><i class="fas fa-times"></i> Custom integration solutions</li>
                        </ul>
                    </div>
                    <div class="pricing-cta">
                        <a href="#" class="btn btn-outline">Get Started</a>
                    </div>
                </div>
                <div class="pricing-card popular">
                    <div class="popular-badge">Most Popular</div>
                    <div class="pricing-header">
                        <h3>Professional</h3>
                        <div class="price">
                            <span class="monthly">$79</span>
                            <span class="yearly">$759</span>
                            <span>/month</span>
                        </div>
                        <p>Ideal for growing businesses</p>
                    </div>
                    <div class="pricing-features">
                        <ul>
                            <li><i class="fas fa-check"></i> Access to 300+ SaaS tools</li>
                            <li><i class="fas fa-check"></i> Advanced integration support</li>
                            <li><i class="fas fa-check"></i> 15% discount on all subscriptions</li>
                            <li><i class="fas fa-check"></i> Priority email & chat support</li>
                            <li><i class="fas fa-check"></i> Dedicated account manager</li>
                            <li class="disabled"><i class="fas fa-times"></i> Custom integration solutions</li>
                        </ul>
                    </div>
                    <div class="pricing-cta">
                        <a href="#" class="btn btn-primary">Get Started</a>
                    </div>
                </div>
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>Enterprise</h3>
                        <div class="price">
                            <span class="monthly">$199</span>
                            <span class="yearly">$1,919</span>
                            <span>/month</span>
                        </div>
                        <p>For large organizations with complex needs</p>
                    </div>
                    <div class="pricing-features">
                        <ul>
                            <li><i class="fas fa-check"></i> Access to 500+ SaaS tools</li>
                            <li><i class="fas fa-check"></i> Premium integration support</li>
                            <li><i class="fas fa-check"></i> 25% discount on all subscriptions</li>
                            <li><i class="fas fa-check"></i> 24/7 priority support</li>
                            <li><i class="fas fa-check"></i> Dedicated account manager</li>
                            <li><i class="fas fa-check"></i> Custom integration solutions</li>
                        </ul>
                    </div>
                    <div class="pricing-cta">
                        <a href="#" class="btn btn-outline">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-header">
                <h2>What Our Customers Say</h2>
                <p>Join thousands of satisfied businesses that have transformed with thinkwedid</p>
            </div>
            <div class="testimonial-slider">
                <div class="testimonial-track">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p>"thinkwedid has completely transformed how we discover and implement software. We've saved thousands of dollars and countless hours thanks to their curated marketplace."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://cdn3d.iconscout.com/3d/premium/thumb/user-3d-illustration-download-in-png-blend-fbx-gltf-file-formats--avatar-profile-account-interface-pack-illustrations-4124795@0.png" alt="Sarah Johnson">
                            <div class="author-info">
                                <h4>Sarah Johnson</h4>
                                <p>CTO, TechFlow Inc.</p>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p>"The exclusive deals alone paid for our subscription in the first month. The integration guides made connecting our tools seamless. Highly recommended for any business."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://cdn3d.iconscout.com/3d/premium/thumb/user-3d-illustration-download-in-png-blend-fbx-gltf-file-formats--avatar-profile-account-interface-pack-illustrations-4124795@0.png" alt="Michael Chen">
                            <div class="author-info">
                                <h4>Michael Chen</h4>
                                <p>Founder, GrowthLab</p>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <p>"As a small business owner, finding the right tools within budget was always challenging. thinkwedid simplified everything and helped us build a powerful tech stack without breaking the bank."</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://cdn3d.iconscout.com/3d/premium/thumb/user-3d-illustration-download-in-png-blend-fbx-gltf-file-formats--avatar-profile-account-interface-pack-illustrations-4124795@0.png" alt="Emily Rodriguez">
                            <div class="author-info">
                                <h4>Emily Rodriguez</h4>
                                <p>Owner, Bright Design Studio</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slider-controls">
                    <button class="prev-btn"><i class="fas fa-arrow-left"></i></button>
                    <div class="slider-dots">
                        <span class="dot active"></span>
                        <span class="dot"></span>
                        <span class="dot"></span>
                    </div>
                    <button class="next-btn"><i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq" id="faq">
        <div class="container">
            <div class="section-header">
                <h2>Frequently Asked Questions</h2>
                <p>Find answers to common questions about thinkwedid</p>
            </div>
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How does thinkwedid select SaaS products?</h3>
                        <span class="toggle-icon"><i class="fas fa-plus"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>We have a rigorous vetting process that evaluates security, reliability, customer support, and overall value. Only products that meet our high standards are included in our marketplace.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Are the discounts really exclusive to thinkwedid?</h3>
                        <span class="toggle-icon"><i class="fas fa-plus"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! We negotiate special rates and exclusive deals with our SaaS partners that you won't find anywhere else. These discounts are available only to our members.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Can I cancel my subscription anytime?</h3>
                        <span class="toggle-icon"><i class="fas fa-plus"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Absolutely. There are no long-term contracts or commitments. You can cancel your thinkwedid subscription at any time from your account settings.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Do you offer support for integration issues?</h3>
                        <span class="toggle-icon"><i class="fas fa-plus"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, depending on your plan. Our Professional and Enterprise plans include dedicated integration support to help you connect your tools seamlessly.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>What if I'm not satisfied with a SaaS product?</h3>
                        <span class="toggle-icon"><i class="fas fa-plus"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>We work with our partners to ensure fair refund policies. If you're not satisfied with a product, contact our support team, and we'll help mediate the situation and find a suitable alternative.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Can I request specific SaaS products to be added?</h3>
                        <span class="toggle-icon"><i class="fas fa-plus"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>We welcome suggestions from our community. If there's a specific tool you'd like to see in our marketplace, let us know, and our team will evaluate it.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Transform Your Business?</h2>
                <p>Join thousands of companies that have revolutionized their operations with thinkwedid</p>
                <div class="cta-buttons">
                    <a href="{{ route('get.started') }}" class="btn btn-primary">Get Started for Free</a>
                    <a href="https://wa.me/923308298564?text=Hi%20I%20would%20like%20to%20schedule%20a%20demo%20for%20your%20services." 
                       target="_blank" 
                       class="btn btn-outline d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow">
                        <i class="fab fa-whatsapp fa-lg"></i> &nbsp;
                        <span>Schedule a Demo</span>
                    </a>
                </div>
            </div>
            <div class="cta-image">
                <img src="https://cdn3d.iconscout.com/3d/premium/thumb/business-growth-3d-illustration-download-in-png-blend-fbx-gltf-file-formats--analytics-logo-profit-chart-pack-illustrations-3675872.png" alt="Transform Your Business">
            </div>
        </div>
    </section>
@endsection