<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('app.name', 'Laravel') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/fav.png') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            height: 100vh;
            overflow: hidden;
            background: #f8fafc;
        }
        
        .container {
            display: flex;
            height: 100vh;
        }
        
        /* Left Panel - Login Form */
        .left-panel {
            flex: 1;
            background: white;
            display: flex;
            flex-direction: column;
            padding: 40px;
            justify-content: center;
            max-width: 500px;
            position: relative;
        }
        
        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 60px;
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
        }
        
        /*.logo::before {*/
        /*    content: '';*/
        /*    width: 32px;*/
        /*    height: 32px;*/
        /*    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);*/
        /*    border-radius: 8px;*/
        /*    margin-right: 12px;*/
        /*}*/
        
        .login-header {
            margin-bottom: 8px;
        }
        
        .login-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 8px;
        }
        
        .login-header p {
            color: #6b7280;
            font-size: 16px;
            margin-bottom: 32px;
        }
        
        .social-login {
            margin-bottom: 24px;
        }
        
        .google-btn {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }
        
        .google-btn:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            text-decoration: none;
            color: #374151;
        }
        
        .google-icon {
            width: 20px;
            height: 20px;
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 24px 0;
            color: #9ca3af;
            font-size: 14px;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }
        
        .divider span {
            padding: 0 16px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 6px;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.2s;
            background: white;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-group input::placeholder {
            color: #9ca3af;
        }
        
        .error-message {
            color: #ef4444;
            font-size: 14px;
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        
        .error-message::before {
            content: '⚠';
            font-size: 12px;
        }
        
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            font-size: 14px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #374151;
            cursor: pointer;
        }
        
        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #667eea;
            cursor: pointer;
        }
        
        .forgot-password a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .forgot-password a:hover {
            text-decoration: underline;
            color: #5856eb;
        }
        
        .login-btn {
            width: 100%;
            padding: 12px 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
        }
        
        .login-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .signup-link {
            text-align: center;
            font-size: 14px;
            color: #6b7280;
        }
        
        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .signup-link a:hover {
            text-decoration: underline;
            color: #5856eb;
        }
        
        .copyright {
            position: absolute;
            bottom: 20px;
            left: 40px;
            font-size: 12px;
            color: #9ca3af;
        }
        
        /* Right Panel - Welcome Section */
        .right-panel {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .right-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
        
        .welcome-content {
            position: relative;
            z-index: 2;
        }
        
        .welcome-content h2 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 16px;
            line-height: 1.1;
        }
        
        .welcome-content p {
            font-size: 18px;
            opacity: 0.9;
            margin-bottom: 60px;
            /*max-width: 400px;*/
            line-height: 1.6;
        }
        
        .illustration {
            margin-bottom: 60px;
            position: relative;
            z-index: 2;
        }
        
        .hand-illustration {
            width: 200px;
            height: 200px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 50%, #d97706 100%);
            border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 3s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .diamond {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            transform: rotate(45deg);
            border-radius: 8px;
            position: relative;
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.3);
            animation: rotate 4s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(45deg); }
            to { transform: rotate(405deg); }
        }
        
        .diamond::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            width: 24px;
            height: 24px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 4px;
        }
        
        .bottom-text {
            position: relative;
            z-index: 2;
        }
        
        .bottom-text h3 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .bottom-text p {
            font-size: 16px;
            opacity: 0.8;
            margin-bottom: 40px;
        }
        
        .dots {
            display: flex;
            gap: 8px;
            position: relative;
            z-index: 2;
        }
        
        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            transition: all 0.3s;
        }
        
        .dot.active {
            background: white;
            transform: scale(1.2);
        }
        
        /* Loading Animation */
        .loading {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .login-btn.loading .loading {
            display: inline-block;
        }
        
        .login-btn.loading {
            pointer-events: none;
            opacity: 0.8;
        }
        
        /* Success/Error Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .left-panel {
                max-width: none;
                padding: 20px;
                min-height: 100vh;
            }
            
            .right-panel {
                display: none;
            }
            
            .copyright {
                position: static;
                text-align: center;
                margin-top: 20px;
            }
            
            .login-header h1 {
                font-size: 28px;
            }
            
            .welcome-content h2 {
                font-size: 36px;
            }
        }
        
        @media (max-width: 480px) {
            .left-panel {
                padding: 16px;
            }
            
            .logo {
                margin-bottom: 40px;
                font-size: 20px;
            }
            
            .login-header h1 {
                font-size: 24px;
            }
            
            .login-header p {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Left Panel - Login Form -->
        <div class="left-panel">
            <div class="logo">
                think<span style="color: #6366f1">wedid</span>
            </div>
            
            <div class="login-header">
                <h1>Welcome Back</h1>
                <p>Sign in to your account to continue your journey with us!</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Whoops!</strong> There were some problems with your input.
                </div>
            @endif
            
            <!-- Social Login (if you have social authentication) -->
            @if(Route::has('social.redirect'))
            <div class="social-login">
                <a href="{{ route('social.redirect', 'google') }}" class="google-btn">
                    <svg class="google-icon" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Sign in with Google
                </a>
            </div>
            
            <div class="divider">
                <span>or continue with email</span>
            </div>
            @endif
            
            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        placeholder="Enter your email address" 
                        required 
                        autofocus
                        autocomplete="username"
                    >
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        placeholder="Enter your password" 
                        required
                        autocomplete="current-password"
                    >
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="remember_me" {{ old('remember') ? 'checked' : '' }}>
                        Remember me
                    </label>
                    
                    <div class="forgot-password">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">Forgot password?</a>
                        @endif
                    </div>
                </div>
                
                <button type="submit" class="login-btn" id="loginButton">
                    <span class="button-text">Sign In</span>
                    <div class="loading"></div>
                </button>
            </form>
            
            <div class="signup-link">
                Don't have an account? 
                @if (Route::has('register'))
                    <a href="{{ route('register') }}">Create an Account</a>
                @endif
            </div>
            
            <div class="copyright">
                © {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
            </div>
        </div>
        
        <!-- Right Panel - Welcome Section -->
        <div class="right-panel">
            <div class="welcome-content">
                <h2>Welcome to our community</h2>
                <p>Join thousands of users who trust our platform. Experience seamless functionality and beautiful design that works perfectly on all devices.</p>
            </div>
            
            <div class="illustration">
                <div class="hand-illustration">
                    <div class="diamond"></div>
                </div>
            </div>
            
            <div class="bottom-text">
                <h3>Make your dreams come true</h3>
                <p>Quality experience on all devices</p>
            </div>
            
            <div class="dots">
                <div class="dot active"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
        </div>
    </div>

    <script>
        // Form submission with loading state
        document.getElementById('loginForm').addEventListener('submit', function() {
            const button = document.getElementById('loginButton');
            button.classList.add('loading');
            button.querySelector('.button-text').textContent = 'Signing In...';
        });

        // Animate dots
        let currentDot = 0;
        const dots = document.querySelectorAll('.dot');
        
        setInterval(() => {
            dots.forEach(dot => dot.classList.remove('active'));
            dots[currentDot].classList.add('active');
            currentDot = (currentDot + 1) % dots.length;
        }, 2000);

        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
    </script>
</body>
</html>
