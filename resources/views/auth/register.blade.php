<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ThinkWeDid</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6366f1',
                        'primary-dark': '#4f46e5',
                        'primary-light': '#818cf8',
                        secondary: '#f1f5f9',
                        accent: '#06b6d4',
                    },
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .glass-effect {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
        }
        
        .step-line {
            position: relative;
        }
        
        .step-line::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 100%;
            width: 100%;
            height: 2px;
            background: #e2e8f0;
            transform: translateY(-50%);
        }
        
        .step-line.completed::before {
            background: #6366f1;
            z-index: -100000;
        }
        
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50">
    <!-- Back to Home Button -->
    <div class="absolute top-6 left-6 z-50">
        <a href="{{route('home')}}" class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-md border border-white/30 rounded-full text-white hover:bg-white/30 transition-all duration-300">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Home
        </a>
    </div>

    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-6xl">
            <div class="grid lg:grid-cols-2 gap-0 bg-white rounded-3xl shadow-2xl overflow-hidden">
                
                <!-- Left Side - Branding -->
                <div class="gradient-bg p-12 flex flex-col justify-center items-center text-white relative overflow-hidden">
                    <!-- Floating Elements -->
                    <div class="absolute top-10 right-10 w-20 h-20 bg-white/10 rounded-full floating-animation"></div>
                    <div class="absolute bottom-20 left-10 w-16 h-16 bg-white/10 rounded-full floating-animation" style="animation-delay: -2s;"></div>
                    <div class="absolute top-1/2 left-1/4 w-12 h-12 bg-white/10 rounded-full floating-animation" style="animation-delay: -4s;"></div>
                    
                    <div class="text-center z-10">
                        <div class="mb-8">
                            <h1 class="text-4xl font-bold mb-4">Join ThinkWeDid</h1>
                            <p class="text-xl text-white/90 leading-relaxed">
                                Discover & Connect with Premium SaaS Solutions
                            </p>
                        </div>
                        
                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-8 mt-12">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-users text-2xl"></i>
                                </div>
                                <div class="text-2xl font-bold">500+</div>
                                <div class="text-sm text-white/80">SaaS Products</div>
                            </div>
                            <div class="text-center">
                                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-heart text-2xl"></i>
                                </div>
                                <div class="text-2xl font-bold">50k+</div>
                                <div class="text-sm text-white/80">Happy Users</div>
                            </div>
                            <div class="text-center">
                                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-star text-2xl"></i>
                                </div>
                                <div class="text-2xl font-bold">99%</div>
                                <div class="text-sm text-white/80">Satisfaction</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Registration Form -->
                <div class="p-12 max-h-screen overflow-y-auto">
                    <!-- Brand Logo -->
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-2">Create Account</h2>
                        <p class="text-gray-600">Join thousands of satisfied users</p>
                    </div>

                    <!-- Step Indicator -->
                    <div class="flex items-center justify-center mb-8">
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-semibold step-line completed" id="step1">
                                    1
                                </div>
                                <span class="ml-3 text-sm font-medium text-gray-900">Basic Info</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center font-semibold step-line" id="step2">
                                    2
                                </div>
                                <span class="ml-3 text-sm font-medium text-gray-500">Security</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center font-semibold" id="step3">
                                    3
                                </div>
                                <span class="ml-3 text-sm font-medium text-gray-500">Verification</span>
                            </div>
                        </div>
                    </div>

                    <!-- Alert Container -->
                    <div id="alertContainer" class="mb-6">
                        @if ($errors->any())
                            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                                <div class="flex">
                                    <i class="fas fa-exclamation-triangle text-red-400 mt-0.5 mr-3"></i>
                                    <div>
                                        <ul class="text-sm text-red-700 space-y-1">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Registration Form -->
                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf

                        <!-- Step 1: Basic Information -->
                        <div class="form-step fade-in" id="formStep1">
                            <div class="space-y-6">
                                <div>
                                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-user text-gray-400"></i>
                                        </div>
                                        <input id="name" type="text" 
                                            class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200 @error('name') border-red-300 @enderror" 
                                            name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                            placeholder="Enter your full name">
                                    </div>
                                    @error('name')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-envelope text-gray-400"></i>
                                        </div>
                                        <input id="email" type="email" 
                                            class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200 @error('email') border-red-300 @enderror" 
                                            name="email" value="{{ old('email') }}" required autocomplete="email"
                                            placeholder="Enter your email address">
                                    </div>
                                    @error('email')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="button" 
                                    class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 transform hover:scale-[1.02] focus:ring-2 focus:ring-primary focus:ring-offset-2" 
                                    onclick="nextStep(2)">
                                    Continue
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 2: Account Details -->
                        <div class="form-step hidden" id="formStep2">
                            <div class="space-y-6">
                                <div>
                                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-lock text-gray-400"></i>
                                        </div>
                                        <input id="password" type="password" 
                                            class="w-full pl-12 pr-12 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200 @error('password') border-red-300 @enderror" 
                                            name="password" required autocomplete="new-password" 
                                            placeholder="Create a strong password">
                                        <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center" id="togglePassword">
                                            <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                                        </button>
                                    </div>
                                    <div class="mt-2">
                                        <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                                            <div id="strengthBar" class="h-full transition-all duration-300 rounded-full"></div>
                                        </div>
                                        <p id="strengthText" class="text-xs text-gray-500 mt-1">Password strength: Weak</p>
                                    </div>
                                    @error('password')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password-confirm" class="block text-sm font-semibold text-gray-700 mb-2">Confirm Password</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-lock text-gray-400"></i>
                                        </div>
                                        <input id="password-confirm" type="password" 
                                            class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200" 
                                            name="password_confirmation" required autocomplete="new-password"
                                            placeholder="Confirm your password">
                                    </div>
                                </div>

                                <div class="flex space-x-4">
                                    <button type="button" 
                                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-xl transition-all duration-200" 
                                        onclick="prevStep(1)">
                                        <i class="fas fa-arrow-left mr-2"></i>Back
                                    </button>
                                    <button type="button" 
                                        class="flex-1 bg-primary hover:bg-primary-dark text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 transform hover:scale-[1.02]" 
                                        onclick="nextStep(3)">
                                        Continue
                                        <i class="fas fa-arrow-right ml-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Terms & Verification -->
                        <div class="form-step hidden" id="formStep3">
                            <div class="space-y-6">
                                <div>
                                    <label for="company" class="block text-sm font-semibold text-gray-700 mb-2">Company/Organization <span class="text-gray-400">(Optional)</span></label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-building text-gray-400"></i>
                                        </div>
                                        <input type="text" 
                                            class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200" 
                                            id="company" name="company" placeholder="Your company name">
                                    </div>
                                </div>

                                <div>
                                    <label for="referral" class="block text-sm font-semibold text-gray-700 mb-2">Referral Code <span class="text-gray-400">(Optional)</span></label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-gift text-gray-400"></i>
                                        </div>
                                        <input type="text" 
                                            class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200" 
                                            id="referral" name="referral" placeholder="Enter referral code">
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <div class="flex items-start">
                                        <input class="mt-1 h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded" 
                                            type="checkbox" id="agreeTerms" required>
                                        <label class="ml-3 text-sm text-gray-700" for="agreeTerms">
                                            I agree to the <a href="#" class="text-primary hover:text-primary-dark font-medium">Terms of Service</a> and <a href="#" class="text-primary hover:text-primary-dark font-medium">Privacy Policy</a>
                                        </label>
                                    </div>

                                    <div class="flex items-start">
                                        <input class="mt-1 h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded" 
                                            type="checkbox" id="agreeMarketing" name="marketing_opt_in">
                                        <label class="ml-3 text-sm text-gray-700" for="agreeMarketing">
                                            I agree to receive marketing communications and updates
                                        </label>
                                    </div>
                                </div>

                                <div class="flex space-x-4">
                                    <button type="button" 
                                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-xl transition-all duration-200" 
                                        onclick="prevStep(2)">
                                        <i class="fas fa-arrow-left mr-2"></i>Back
                                    </button>
                                    <button type="submit" 
                                        class="flex-1 bg-primary hover:bg-primary-dark text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 transform hover:scale-[1.02] focus:ring-2 focus:ring-primary focus:ring-offset-2">
                                        <i class="fas fa-user-plus mr-2"></i>Create Account
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Social Login -->
                    <div class="mt-8">
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-200"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-4 bg-white text-gray-500">or sign up with</span>
                            </div>
                        </div>

                        <!--<div class="mt-6 grid grid-cols-2 gap-4">-->
                        <!--    <button class="w-full inline-flex justify-center items-center px-4 py-3 border border-gray-200 rounded-xl bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-all duration-200">-->
                        <!--        <i class="fab fa-google text-red-500 mr-2"></i>-->
                        <!--        Google-->
                        <!--    </button>-->
                        <!--    <button class="w-full inline-flex justify-center items-center px-4 py-3 border border-gray-200 rounded-xl bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-all duration-200">-->
                        <!--        <i class="fab fa-linkedin-in text-blue-600 mr-2"></i>-->
                        <!--        LinkedIn-->
                        <!--    </button>-->
                        <!--</div>-->
                        
                        <div class="mt-6 grid grid-cols-1 gap-4">
                            <a href="{{ route('social.redirect', 'google') }}" 
                               class="w-full inline-flex justify-center items-center px-4 py-3 border border-gray-200 rounded-xl bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-all duration-200">
                                <svg class="google-icon" style="height: 20px" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                </svg>&nbsp
                                Google
                            </a>
                        
                            <!--<a href="{{ route('social.redirect', 'linkedin') }}" -->
                            <!--   class="w-full inline-flex justify-center items-center px-4 py-3 border border-gray-200 rounded-xl bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-all duration-200">-->
                            <!--    <i class="fab fa-linkedin-in text-blue-600 mr-2"></i>-->
                            <!--    LinkedIn-->
                            <!--</a>-->
                        </div>
                    </div>

                    <!-- Login Link -->
                    <div class="mt-8 text-center">
                        <p class="text-sm text-gray-600">
                            Already have an account? 
                            <a href="{{ route('login') }}" class="font-medium text-primary hover:text-primary-dark transition-colors duration-200">
                                Sign In
                            </a>
                        </p>
                        <p class="text-sm text-gray-600">
                            Signup as a developer? 
                            <a href="{{ route('developer.register') }}" class="font-medium text-primary hover:text-primary-dark transition-colors duration-200">
                                Developer Sign Up
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;

        // Step navigation functions
        function nextStep(step) {
            if (validateCurrentStep()) {
                // Hide current step
                document.getElementById(`formStep${currentStep}`).classList.add('hidden');
                updateStepIndicator(currentStep, 'completed');

                // Show next step
                currentStep = step;
                document.getElementById(`formStep${currentStep}`).classList.remove('hidden');
                document.getElementById(`formStep${currentStep}`).classList.add('fade-in');
                updateStepIndicator(currentStep, 'active');
            }
        }

        function prevStep(step) {
            // Hide current step
            document.getElementById(`formStep${currentStep}`).classList.add('hidden');
            updateStepIndicator(currentStep, 'inactive');

            // Show previous step
            currentStep = step;
            document.getElementById(`formStep${currentStep}`).classList.remove('hidden');
            document.getElementById(`formStep${currentStep}`).classList.add('fade-in');
            updateStepIndicator(currentStep, 'active');
        }

        function updateStepIndicator(stepNum, status) {
            const step = document.getElementById(`step${stepNum}`);
            const stepLine = step.parentElement.querySelector('.step-line');
            
            step.classList.remove('bg-primary', 'bg-green-500', 'bg-gray-200', 'text-white', 'text-gray-600');
            
            if (status === 'active') {
                step.classList.add('bg-primary', 'text-white');
                step.parentElement.querySelector('span').classList.remove('text-gray-500');
                step.parentElement.querySelector('span').classList.add('text-gray-900');
            } else if (status === 'completed') {
                step.classList.add('bg-green-500', 'text-white');
                if (stepLine) stepLine.classList.add('completed');
                step.innerHTML = '<i class="fas fa-check"></i>';
            } else {
                step.classList.add('bg-gray-200', 'text-gray-600');
                step.parentElement.querySelector('span').classList.remove('text-gray-900');
                step.parentElement.querySelector('span').classList.add('text-gray-500');
            }
        }

        function validateCurrentStep() {
            const currentStepElement = document.getElementById(`formStep${currentStep}`);
            const requiredFields = currentStepElement.querySelectorAll('[required]');

            for (let field of requiredFields) {
                if (!field.value.trim()) {
                    field.focus();
                    showAlert('Please fill in all required fields.', 'error');
                    return false;
                }
            }

            if (currentStep === 2) {
                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('password-confirm').value;

                if (password !== confirmPassword) {
                    showAlert('Passwords do not match.', 'error');
                    return false;
                }

                if (password.length < 8) {
                    showAlert('Password must be at least 8 characters long.', 'error');
                    return false;
                }
            }

            return true;
        }

        // Password visibility toggle
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const icon = this.querySelector('i');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Password strength checker
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');

            let strength = 0;
            let strengthLabel = 'Weak';
            let strengthColor = 'bg-red-500';

            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;

            switch (strength) {
                case 0:
                case 1:
                    strengthLabel = 'Weak';
                    strengthColor = 'bg-red-500';
                    break;
                case 2:
                case 3:
                    strengthLabel = 'Fair';
                    strengthColor = 'bg-yellow-500';
                    break;
                case 4:
                    strengthLabel = 'Good';
                    strengthColor = 'bg-blue-500';
                    break;
                case 5:
                    strengthLabel = 'Strong';
                    strengthColor = 'bg-green-500';
                    break;
            }

            strengthBar.className = `h-full transition-all duration-300 rounded-full ${strengthColor}`;
            strengthBar.style.width = `${(strength / 5) * 100}%`;
            strengthText.textContent = `Password strength: ${strengthLabel}`;
        });

        // Alert function
        function showAlert(message, type) {
            const alertContainer = document.getElementById('alertContainer');
            const alertClass = type === 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700';
            const icon = type === 'success' ? 'fa-check-circle text-green-400' : 'fa-exclamation-triangle text-red-400';

            alertContainer.innerHTML = `
                <div class="${alertClass} border rounded-xl p-4 fade-in">
                    <div class="flex">
                        <i class="fas ${icon} mt-0.5 mr-3"></i>
                        <div class="text-sm">${message}</div>
                    </div>
                </div>
            `;

            setTimeout(() => {
                alertContainer.innerHTML = '';
            }, 5000);
        }

        // Form submission
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            if (!validateCurrentStep()) {
                e.preventDefault();
                return;
            }

            const submitBtn = document.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creating Account...';
            submitBtn.disabled = true;

            // Re-enable button after 3 seconds if form doesn't submit
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });
    </script>
</body>

</html>
