<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Thinkwedid | Saas Marketplace')</title>
    <link rel="stylesheet" href="{{ asset('assets/style/styles.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/fav.png') }}">
    
</head>
<style>
  #cursor-circle {
    position: fixed;
    top: 0;
    left: 0;
    width: 20px;
    height: 20px;
    background: #6765F2;
    border-radius: 50%;
    pointer-events: none;
    transform: translate(-50%, -50%) scale(1);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    z-index: 9999;
    opacity: 0.8;
    box-shadow:
      0 0 10px #6765F2,
      0 0 20px #6765F2,
      0 0 40px #9a94f9;
  }
</style>
<style>
  /* Custom scrollbar for WebKit browsers */
  ::-webkit-scrollbar {
    width: 12px;
  }

  ::-webkit-scrollbar-track {
    background: #f0f0f0;
    border-radius: 10px;
  }

  ::-webkit-scrollbar-thumb {
    background-color: #6765F2;
    border-radius: 10px;
    border: 3px solid #f0f0f0;
  }

  ::-webkit-scrollbar-thumb:hover {
    background-color: #6765F2;
  }

  /* Firefox scrollbar */
  * {
    scrollbar-width: thin;
    scrollbar-color: purple #f0f0f0;
  }
</style>
<style>
    /* Bootstrap-like dropdown */
.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    z-index: 1000;
    display: none; /* hidden by default, shown via Alpine.js */
    float: left;
    min-width: 10rem;
    padding: 0.5rem 0;
    margin: 0.125rem 0 0;
    font-size: 1rem;
    color: #212529;
    text-align: left;
    background-color: #fff;
    border: 1px solid rgba(0,0,0,.15);
    border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,.175);
}

.dropdown-menu.show {
    display: block;
}

.dropdown-item {
    display: block;
    width: 100%;
    padding: 0.25rem 1.5rem;
    clear: both;
    font-weight: 400;
    color: #212529;
    text-align: inherit;
    white-space: nowrap;
    background-color: transparent;
    border: 0;
    text-decoration: none;
}

.dropdown-item:hover,
.dropdown-item:focus {
    color: #1e2125;
    background-color: #f8f9fa;
    text-decoration: none;
}

.logo img{
    width: 200px;
    margin-bottom: -10px;
}

/* Optional: dropdown-toggle button style */
.btn.dropdown-toggle::after {
    display: inline-block;
    margin-left: 0.255em;
    vertical-align: 0.255em;
    content: "";
    border-top: 0.3em solid;
    border-right: 0.3em solid transparent;
    border-bottom: 0;
    border-left: 0.3em solid transparent;
}
@media (max-width: 768px) {
     #cursor-circle {
      display: none;
    }   
}

</style>


<body>
    <div id="cursor-circle"></div>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo">
                <a href="{{  route('home') }}">
                    <img src="{{ asset('uploads/logo.png') }}">
                </a>
                <!--<h1>think<span>wedid</span></h1>-->
            </div>
            <nav>
                <ul class="nav-links">
                    <li>
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    </li>
                    <li>
                        <a href="{{ route('category') }}" class="{{ request()->routeIs('category') ? 'active' : '' }}">Categories</a>
                    </li>
                    <li>
                        <a href="{{ route('feature') }}" class="{{ request()->routeIs('feature') ? 'active' : '' }}">Features</a>
                    </li>
                    <!--<li>-->
                    <!--    <a href="{{ route('pricing') }}" class="{{ request()->routeIs('pricing') ? 'active' : '' }}">Pricing</a>-->
                    <!--</li>-->
                    <li>
                        <a href="{{ route('testimonial') }}" class="{{ request()->routeIs('testimonial') ? 'active' : '' }}">Testimonials</a>
                    </li>
                    <!--<li>-->
                    <!--    <a href="{{ route('faq') }}" class="{{ request()->routeIs('faq') ? 'active' : '' }}">FAQ</a>-->
                    <!--</li>-->
                </ul>
            </nav>

            @guest
    <div class="nav-buttons">
        <a href="{{ route('login') }}" class="btn btn-outline">Log In</a>
        <a href="{{ route('register') }}" class="btn btn-primary">Sign Up</a>
    </div>
@endguest

@auth
    <div class="dropdown" x-data="{ open: false }">
        <button 
            @click="open = !open" 
            class="btn btn-primary dropdown-toggle" 
            type="button"
        >
            {{ Auth::user()->name }}
        </button>

        <ul 
            x-show="open" 
            @click.outside="open = false" 
            class="dropdown-menu show mt-2"
            style="display: block; position: absolute;"
        >
            @php $role = Auth::user()->role_id; @endphp

            @if($role == 1)
                <li><a class="dropdown-item" href="{{ route('user.dashboard') }}">User Dashboard</a></li>
            @elseif($role == 2)
                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
            @elseif($role == 3)
                <li><a class="dropdown-item" href="{{ route('developer.dashboard') }}">Developer Dashboard</a></li>
            @endif

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">Logout</button>
                </form>
            </li>
        </ul>
    </div>
@endauth





            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>

   @yield('content')

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col brand">
                    <div class="logo">
                        <h2>think<span>wedid</span></h2>
                    </div>
                    <p>Your one-stop marketplace for discovering and implementing the best SaaS solutions for your business.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Company</h3>
                    <ul>
                        <!--<li><a href="#">About Us</a></li>-->
                        <!--<li><a href="#">Careers</a></li>-->
                        <!--<li><a href="#">Blog</a></li>-->
                        <!--<li><a href="#">Press</a></li>-->
                        <!--<li><a href="#">Partners</a></li>-->
                        <li><a href="{{ route('category') }}">Categories</a></li>
                        <li><a href="{{ route('feature') }}">Features</a></li>
                        <li><a href="{{ route('testimonial') }}">Testimonials</a></li>
                        <li><a href="https://wa.me/923308298564?text=Hi%20I%20would%20like%20to%20schedule%20a%20demo%20for%20your%20services.">Contact Us</a></li>
                        <li><a href="" style="cursor: not-allowed">About Us</a></li>
                    </ul>
                </div>
                @php
                $categories = App\Models\Category::all();
                @endphp
                <div class="footer-col">
                    <h3>Categories</h3>
                    <ul>
                        @foreach($categories->take(3) as $category)
                        <li><a href="#">{{ $category->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="https://wa.me/923308298564?text=Hi%20I%20would%20like%20to%20schedule%20a%20demo%20for%20your%20services.">Help Center</a></li>
                        <li><a href="https://wa.me/923308298564?text=Hi%20I%20would%20like%20to%20schedule%20a%20demo%20for%20your%20services.">Contact Us</a></li>
                        <li><a href="https://wa.me/923308298564?text=Hi%20I%20would%20like%20to%20schedule%20a%20demo%20for%20your%20services.">FAQs</a></li>
                        <li><a href="https://wa.me/923308298564?text=Hi%20I%20would%20like%20to%20schedule%20a%20demo%20for%20your%20services."Community</a></li>
                        <li><a href="https://wa.me/923308298564?text=Hi%20I%20would%20like%20to%20schedule%20a%20demo%20for%20your%20services.">Status</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Legal</h3>
                    <ul>
                        <li><a href="{{ route('termsOfService') }}">Terms of Service</a></li>
                        <li><a href="{{ route('privacyPolicy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('cookiePolicy') }}">Cookie Policy</a></li>
                        <li><a href="{{ route('gdprCompliance') }}">GDPR Compliance</a></li>
                        <li><a href="{{ route('security') }}">Security</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 thinkwedid. All rights reserved.</p>
                <div class="language-selector">
                    <select>
                        <option value="en">English</option>
                    </select>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>


    <script src="{{ asset('assets/script/script.js') }}"></script>
    <script>
      const cursor = document.getElementById('cursor-circle');
      let mouseX = window.innerWidth / 2;
      let mouseY = window.innerHeight / 2;
      let currentX = mouseX;
      let currentY = mouseY;
    
      // Smooth easing factor (0.1 = slower, 1 = instant)
      const ease = 0.15;
    
      window.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
      });
    
      function animate() {
        // Move current positions toward mouse positions
        currentX += (mouseX - currentX) * ease;
        currentY += (mouseY - currentY) * ease;
    
        cursor.style.left = currentX + 'px';
        cursor.style.top = currentY + 'px';
    
        requestAnimationFrame(animate);
      }
      animate();
    
      // Click animation: scale down briefly then back
      window.addEventListener('mousedown', () => {
        cursor.style.transform = 'translate(-50%, -50%) scale(0.7)';
        cursor.style.backgroundColor = '#564fca';
        cursor.style.boxShadow =
          '0 0 15px #564fca, 0 0 30px #564fca, 0 0 50px #7a6efb';
      });
    
      window.addEventListener('mouseup', () => {
        cursor.style.transform = 'translate(-50%, -50%) scale(1)';
        cursor.style.backgroundColor = '#6765F2';
        cursor.style.boxShadow =
          '0 0 10px #6765F2, 0 0 20px #6765F2, 0 0 40px #9a94f9';
      });
    </script>
    
  
<script>
(function(){if(!window.chatbase||window.chatbase("getState")!=="initialized"){window.chatbase=(...arguments)=>{if(!window.chatbase.q){window.chatbase.q=[]}window.chatbase.q.push(arguments)};window.chatbase=new Proxy(window.chatbase,{get(target,prop){if(prop==="q"){return target.q}return(...args)=>target(prop,...args)}})}const onLoad=function(){const script=document.createElement("script");script.src="https://www.chatbase.co/embed.min.js";script.id="_q01bPvrbMwk8nqhQJabL";script.domain="www.chatbase.co";document.body.appendChild(script)};if(document.readyState==="complete"){onLoad()}else{window.addEventListener("load",onLoad)}})();
</script>
</body>
</html>