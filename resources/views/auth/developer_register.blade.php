<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Developer Account</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    
    <!-- Custom CSS -->
    <!-- <link rel="stylesheet" href="styles.css"> -->

    <style>
        /* Custom CSS for Glassmorphism and Animations */

:root {
    --glass-bg: rgba(255, 255, 255, 0.25);
    --glass-border: rgba(255, 255, 255, 0.18);
    --purple-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --cyan-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  }
  
  body {
    font-family: "Inter", -apple-system, BlinkMacSystemFont, sans-serif;
    position: relative;
    overflow-x: hidden;
  }
  
  /* Glassmorphism Card */
  .glass-card {
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
  }
  
  /* Glass Input Styling */
  .glass-input {
    background: rgba(255, 255, 255, 0.5) !important;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3) !important;
    border-radius: 12px !important;
    height: 48px;
    transition: all 0.3s ease;
    color: #374151;
  }
  
  .glass-input:focus {
    background: rgba(255, 255, 255, 0.7) !important;
    border-color: #a855f7 !important;
    box-shadow: 0 0 0 0.2rem rgba(168, 85, 247, 0.25) !important;
    transform: translateY(-1px);
  }
  
  .glass-input::placeholder {
    color: #9ca3af;
  }
  
  /* Textarea specific styling */
  textarea.glass-input {
    height: auto !important;
    resize: none;
    padding: 12px 16px;
  }
  
  /* Profile Upload Styling */
  .profile-upload-container {
    position: relative;
    display: inline-block;
    cursor: pointer;
    transition: transform 0.3s ease;
  }
  
  .profile-upload-container:hover {
    transform: scale(1.05);
  }
  
  .profile-preview {
    width: 128px;
    height: 128px;
    border-radius: 50%;
    border: 4px solid rgba(255, 255, 255, 0.5);
    background: linear-gradient(135deg, #e0e7ff 0%, #cffafe 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
  }
  
  .profile-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  
  .upload-icon {
    width: 48px;
    height: 48px;
    color: #9ca3af;
  }
  
  .upload-overlay {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: rgba(0, 0, 0, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    cursor: pointer;
  }
  
  .profile-upload-container:hover .upload-overlay {
    opacity: 1;
  }
  
  /* Form Labels */
  .form-label {
    color: #374151;
    font-weight: 500;
    margin-bottom: 8px;
  }
  
  .icon-sm {
    width: 16px;
    height: 16px;
  }
  
  /* Radio Button Styling */
  .form-check-input:checked {
    background-color: #a855f7;
    border-color: #a855f7;
  }
  
  .form-check-label {
    color: #374151;
    cursor: pointer;
    transition: color 0.3s ease;
  }
  
  .form-check-label:hover {
    color: #a855f7;
  }
  
  /* Submit Button */
  .submit-btn {
    height: 56px;
    background: linear-gradient(135deg, #9333ea 0%, #06b6d4 100%);
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }
  
  .submit-btn:hover {
    background: linear-gradient(135deg, #7c3aed 0%, #0891b2 100%);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(147, 51, 234, 0.3);
  }
  
  .submit-btn:active {
    transform: translateY(0);
  }
  
  .submit-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
  }
  
  /* Error Messages */
  .error-message {
    color: #ef4444;
    font-size: 14px;
    margin-top: 4px;
    min-height: 20px;
  }
  
  /* Animations */
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  
  .glass-card {
    animation: fadeInUp 0.6s ease-out;
  }
  
  /* Responsive Design */
  @media (max-width: 768px) {
    .glass-card {
      margin: 20px;
      padding: 24px !important;
    }
  
    .profile-preview {
      width: 100px;
      height: 100px;
    }
  
    .upload-icon {
      width: 36px;
      height: 36px;
    }
  
    h1 {
      font-size: 2.5rem !important;
    }
  }
  
  /* Custom Select Styling */
  .form-select.glass-input {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m1 6 7 7 7-7'/%3e%3c/svg%3e");
  }
  
  /* Loading Animation */
  .spinner-border-sm {
    width: 1rem;
    height: 1rem;
  }
  
  /* Link Styling */
  a {
    color: #a855f7;
    transition: color 0.3s ease;
  }
  
  a:hover {
    color: #7c3aed;
  }
  
  /* Background Gradient Text */
  .bg-gradient-to-r {
    background: linear-gradient(to right, #111827, #7c3aed, #111827);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  
  /* Space utilities */
  .space-y-4 > * + * {
    margin-top: 1.5rem;
  }
  
  /* Additional Tailwind-like utilities */
  .gap-2 {
    gap: 0.5rem;
  }
  
  .gap-4 {
    gap: 1rem;
  }
  
  .rounded-3xl {
    border-radius: 1.5rem;
  }
  
  .shadow-2xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  }
  
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-cyan-50">
    
    <!-- Background decoration -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-cyan-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse"></div>
        <div class="absolute top-40 left-40 w-80 h-80 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse"></div>
    </div>

    <div class="relative max-w-4xl mx-auto py-12 px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-gray-900 via-purple-900 to-gray-900 bg-clip-text text-transparent mb-4">
                Create Developer Account
            </h1>
            <p class="text-gray-600 text-lg">Join our community of talented developers</p>
        </div>

        <!-- Form Card -->
        <div class="glass-card rounded-3xl shadow-2xl p-4 p-md-5">
            <form id="developerForm" class="space-y-4">
                
                <!-- Profile Image Upload -->
                <div class="text-center mb-4">
                    <div class="d-inline-block position-relative">
                        <div class="profile-upload-container">
                            <div id="profilePreview" class="profile-preview">
                                <i data-lucide="camera" class="upload-icon"></i>
                            </div>
                            <input type="file" id="profileImage" accept="image/*" class="d-none">
                            <label for="profileImage" class="upload-overlay">
                                <i data-lucide="upload" class="text-white"></i>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Form Grid -->
                <div class="row g-4">
                    
                    <!-- Name -->
                    <div class="col-md-6">
                        <label for="name" class="form-label d-flex align-items-center gap-2">
                            <i data-lucide="user" class="icon-sm"></i>
                            Full Name
                        </label>
                        <input type="text" class="form-control glass-input" id="name" placeholder="Enter your full name" required>
                        <div class="error-message" id="nameError"></div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label for="email" class="form-label d-flex align-items-center gap-2">
                            <i data-lucide="mail" class="icon-sm"></i>
                            Email Address
                        </label>
                        <input type="email" class="form-control glass-input" id="email" placeholder="your.email@example.com" required>
                        <div class="error-message" id="emailError"></div>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label for="phone" class="form-label d-flex align-items-center gap-2">
                            <i data-lucide="phone" class="icon-sm"></i>
                            Phone Number
                        </label>
                        <input type="tel" class="form-control glass-input" id="phone" placeholder="+1 (555) 123-4567" required>
                        <div class="error-message" id="phoneError"></div>
                    </div>

                    <!-- Portfolio Link -->
                    <div class="col-md-6">
                        <label for="portfolio" class="form-label d-flex align-items-center gap-2">
                            <i data-lucide="link" class="icon-sm"></i>
                            Portfolio Link
                        </label>
                        <input type="url" class="form-control glass-input" id="portfolio" placeholder="https://yourportfolio.com" required>
                        <div class="error-message" id="portfolioError"></div>
                    </div>

                    <!-- Password -->
                    <div class="col-md-6">
                        <label for="password" class="form-label d-flex align-items-center gap-2">
                            <i data-lucide="lock" class="icon-sm"></i>
                            Password
                        </label>
                        <input type="password" class="form-control glass-input" id="password" placeholder="Create a strong password" required>
                        <div class="error-message" id="passwordError"></div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="col-md-6">
                        <label for="confirmPassword" class="form-label d-flex align-items-center gap-2">
                            <i data-lucide="lock" class="icon-sm"></i>
                            Confirm Password
                        </label>
                        <input type="password" class="form-control glass-input" id="confirmPassword" placeholder="Confirm your password" required>
                        <div class="error-message" id="confirmPasswordError"></div>
                    </div>

                    <!-- GitHub Link -->
                    <div class="col-md-6">
                        <label for="github" class="form-label d-flex align-items-center gap-2">
                            <i data-lucide="github" class="icon-sm"></i>
                            GitHub Profile (Optional)
                        </label>
                        <input type="url" class="form-control glass-input" id="github" placeholder="https://github.com/username">
                    </div>

                    <!-- Network Type -->
                    <div class="col-md-6">
                        <label for="networkType" class="form-label d-flex align-items-center gap-2">
                            <i data-lucide="users" class="icon-sm"></i>
                            Network Type
                        </label>
                        <select class="form-select glass-input" id="networkType" required>
                            <option value="">Select network type</option>
                            <option value="individual">Individual</option>
                            <option value="agency">Agency</option>
                            <option value="team">Team</option>
                        </select>
                        <div class="error-message" id="networkTypeError"></div>
                    </div>

                    <!-- Payment Method -->
                    <div class="col-md-6">
                        <label for="paymentMethod" class="form-label d-flex align-items-center gap-2">
                            <i data-lucide="credit-card" class="icon-sm"></i>
                            Payment Method
                        </label>
                        <input type="text" class="form-control glass-input" id="paymentMethod" placeholder="PayPal, Stripe, Bank Transfer, etc." required>
                        <div class="error-message" id="paymentMethodError"></div>
                    </div>

                    <!-- Payment Details -->
                    <div class="col-md-6">
                        <label for="paymentDetails" class="form-label d-flex align-items-center gap-2">
                            <i data-lucide="credit-card" class="icon-sm"></i>
                            Payment Details
                        </label>
                        <input type="text" class="form-control glass-input" id="paymentDetails" placeholder="Account details, email, etc." required>
                        <div class="error-message" id="paymentDetailsError"></div>
                    </div>
                </div>

                <!-- Experience Level -->
                <div class="mb-4">
                    <label class="form-label d-flex align-items-center gap-2 mb-3">
                        <i data-lucide="code" class="icon-sm"></i>
                        Experience Level
                    </label>
                    <div class="d-flex flex-wrap gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="experience" id="beginner" value="beginner" required>
                            <label class="form-check-label" for="beginner">Beginner</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="experience" id="intermediate" value="intermediate">
                            <label class="form-check-label" for="intermediate">Intermediate</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="experience" id="expert" value="expert">
                            <label class="form-check-label" for="expert">Expert</label>
                        </div>
                    </div>
                    <div class="error-message" id="experienceError"></div>
                </div>

                <!-- Skills -->
                <div class="mb-4">
                    <label for="skills" class="form-label d-flex align-items-center gap-2">
                        <i data-lucide="code" class="icon-sm"></i>
                        Skills & Technologies
                    </label>
                    <textarea class="form-control glass-input" id="skills" rows="4" placeholder="React, Node.js, Python, AWS, etc. (separate with commas)" required></textarea>
                    <div class="error-message" id="skillsError"></div>
                </div>

                <!-- About -->
                <div class="mb-4">
                    <label for="about" class="form-label d-flex align-items-center gap-2">
                        <i data-lucide="file-text" class="icon-sm"></i>
                        About Yourself
                    </label>
                    <textarea class="form-control glass-input" id="about" rows="5" placeholder="Tell us about your background, interests, and what makes you unique as a developer..." required></textarea>
                    <div class="error-message" id="aboutError"></div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                    <button type="submit" class="btn btn-primary w-100 submit-btn" id="submitBtn">
                        <span class="btn-content">
                            <i data-lucide="user" class="me-2"></i>
                            Create Developer Account
                        </span>
                        <span class="btn-loading d-none">
                            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                            Creating Account...
                        </span>
                    </button>
                </div>

                <!-- Terms -->
                <p class="text-center text-muted mt-4 small">
                    By creating an account, you agree to our 
                    <a href="#" class="text-decoration-none">Terms of Service</a> 
                    and 
                    <a href="#" class="text-decoration-none">Privacy Policy</a>
                </p>

            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // JavaScript for form functionality and animations

document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("developerForm")
    const submitBtn = document.getElementById("submitBtn")
    const profileImageInput = document.getElementById("profileImage")
    const profilePreview = document.getElementById("profilePreview")
    const lucide = window.lucide // Declare the lucide variable
  
    // Profile image upload and preview
    profileImageInput.addEventListener("change", (e) => {
      const file = e.target.files[0]
      if (file) {
        const reader = new FileReader()
        reader.onload = (e) => {
          profilePreview.innerHTML = `<img src="${e.target.result}" alt="Profile Preview">`
        }
        reader.readAsDataURL(file)
      }
    })
  
    // Form validation
    function validateForm() {
      let isValid = true
      const errors = {}
  
      // Get form data
      const formData = {
        name: document.getElementById("name").value.trim(),
        email: document.getElementById("email").value.trim(),
        phone: document.getElementById("phone").value.trim(),
        portfolio: document.getElementById("portfolio").value.trim(),
        password: document.getElementById("password").value,
        confirmPassword: document.getElementById("confirmPassword").value,
        networkType: document.getElementById("networkType").value,
        paymentMethod: document.getElementById("paymentMethod").value.trim(),
        paymentDetails: document.getElementById("paymentDetails").value.trim(),
        experience: document.querySelector('input[name="experience"]:checked')?.value,
        skills: document.getElementById("skills").value.trim(),
        about: document.getElementById("about").value.trim(),
      }
  
      // Validation rules
      if (!formData.name) {
        errors.name = "Full name is required"
        isValid = false
      }
  
      if (!formData.email) {
        errors.email = "Email is required"
        isValid = false
      } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.email)) {
        errors.email = "Please enter a valid email address"
        isValid = false
      }
  
      if (!formData.phone) {
        errors.phone = "Phone number is required"
        isValid = false
      }
  
      if (!formData.portfolio) {
        errors.portfolio = "Portfolio link is required"
        isValid = false
      } else if (!/^https?:\/\/.+/.test(formData.portfolio)) {
        errors.portfolio = "Please enter a valid URL"
        isValid = false
      }
  
      if (!formData.password) {
        errors.password = "Password is required"
        isValid = false
      } else if (formData.password.length < 8) {
        errors.password = "Password must be at least 8 characters long"
        isValid = false
      }
  
      if (!formData.confirmPassword) {
        errors.confirmPassword = "Please confirm your password"
        isValid = false
      } else if (formData.password !== formData.confirmPassword) {
        errors.confirmPassword = "Passwords do not match"
        isValid = false
      }
  
      if (!formData.networkType) {
        errors.networkType = "Please select a network type"
        isValid = false
      }
  
      if (!formData.paymentMethod) {
        errors.paymentMethod = "Payment method is required"
        isValid = false
      }
  
      if (!formData.paymentDetails) {
        errors.paymentDetails = "Payment details are required"
        isValid = false
      }
  
      if (!formData.experience) {
        errors.experience = "Please select your experience level"
        isValid = false
      }
  
      if (!formData.skills) {
        errors.skills = "Please list your skills"
        isValid = false
      }
  
      if (!formData.about) {
        errors.about = "Please tell us about yourself"
        isValid = false
      }
  
      // Display errors
      Object.keys(errors).forEach((field) => {
        const errorElement = document.getElementById(field + "Error")
        if (errorElement) {
          errorElement.textContent = errors[field]
        }
      })
  
      // Clear errors for valid fields
      const allFields = [
        "name",
        "email",
        "phone",
        "portfolio",
        "password",
        "confirmPassword",
        "networkType",
        "paymentMethod",
        "paymentDetails",
        "experience",
        "skills",
        "about",
      ]
  
      allFields.forEach((field) => {
        if (!errors[field]) {
          const errorElement = document.getElementById(field + "Error")
          if (errorElement) {
            errorElement.textContent = ""
          }
        }
      })
  
      return isValid
    }
  
    // Form submission
    form.addEventListener("submit", async (e) => {
      e.preventDefault()
  
      if (!validateForm()) {
        return
      }
  
      // Show loading state
      const btnContent = submitBtn.querySelector(".btn-content")
      const btnLoading = submitBtn.querySelector(".btn-loading")
  
      btnContent.classList.add("d-none")
      btnLoading.classList.remove("d-none")
      submitBtn.disabled = true
  
      // Simulate form submission
      try {
        await new Promise((resolve) => setTimeout(resolve, 2000))
  
        // Success message
        alert("Account created successfully! Welcome to our developer community.")
        form.reset()
        profilePreview.innerHTML = '<i data-lucide="camera" class="upload-icon"></i>'
        lucide.createIcons()
      } catch (error) {
        alert("An error occurred. Please try again.")
      } finally {
        // Reset button state
        btnContent.classList.remove("d-none")
        btnLoading.classList.add("d-none")
        submitBtn.disabled = false
      }
    })
  
    // Real-time validation on input
    const inputs = form.querySelectorAll("input, select, textarea")
    inputs.forEach((input) => {
      input.addEventListener("blur", validateForm)
      input.addEventListener("input", function () {
        const errorElement = document.getElementById(this.id + "Error")
        if (errorElement && errorElement.textContent) {
          errorElement.textContent = ""
        }
      })
    })
  
    // Add smooth focus animations
    inputs.forEach((input) => {
      input.addEventListener("focus", function () {
        this.style.transform = "translateY(-1px)"
      })
  
      input.addEventListener("blur", function () {
        this.style.transform = "translateY(0)"
      })
    })
  })
  
    </script>
    
    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
