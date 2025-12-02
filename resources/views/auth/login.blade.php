@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center min-vh-80">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg" style="
                background: linear-gradient(135deg, rgba(15, 15, 35, 0.95) 0%, rgba(26, 26, 46, 0.95) 100%);
                border-radius: 25px;
                overflow: hidden;
                backdrop-filter: blur(10px);
                border: 1px solid rgba(0, 255, 0, 0.1);
            ">
                <!-- Header dengan efek neon yang dinamis -->
                <div class="card-header border-0 py-5 text-center" style="background: transparent; position: relative;">
                    <div class="neon-corner top-left"></div>
                    <div class="neon-corner top-right"></div>
                    <div class="neon-corner bottom-left"></div>
                    <div class="neon-corner bottom-right"></div>
                    
                    <h1 class="display-6 fw-bold mb-3" style="
                        color: #fff;
                        letter-spacing: 3px;
                        text-transform: uppercase;
                        text-shadow: 
                            0 0 7px #00ff00,
                            0 0 10px #00ff00,
                            0 0 21px #00ff00,
                            0 0 42px #00ff00;
                        animation: neon-flicker 1.5s infinite alternate;
                    ">{{ __('Welcome Back') }}</h1>
                    
                    <div class="neon-line mx-auto"></div>
                    
                    <p class="mt-3 mb-0" style="color: #8a8aa3; font-size: 0.9rem;">
                        <i class="fas fa-bolt me-2" style="color: #00ff00;"></i>
                        Akses ke dunia teknologi terkini
                    </p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('login') }}" id="loginForm">
                        @csrf

                        <!-- Decorative Icon -->
                        <div class="text-center mb-5">
                            <div class="neon-orb mx-auto">
                                <i class="fas fa-plug" style="font-size: 2.5rem; color: #00ff00;"></i>
                            </div>
                        </div>

                        <!-- Email Field -->
                        <div class="form-group mb-4 position-relative">
                            <div class="floating-label">EMAIL</div>
                            <div class="input-group input-group-neon-glow">
                                <span class="input-group-text bg-transparent border-neon-start">
                                    <i class="fas fa-at" style="color: #00ff00;"></i>
                                </span>
                                <input id="email" type="email" 
                                    class="form-control form-control-neon-glow @error('email') is-invalid @enderror" 
                                    name="email" 
                                    value="{{ old('email') }}" 
                                    required 
                                    autocomplete="email" 
                                    autofocus
                                    placeholder="user@electrohub.com">
                                
                                <span class="input-group-text bg-transparent border-neon-end">
                                    <i class="fas fa-check-circle text-success d-none" id="email-valid-icon"></i>
                                </span>
                            </div>
                            
                            @error('email')
                                <div class="error-message neon-error">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>{{ $message }}</strong>
                                </div>
                            @enderror
                            
                            <div class="input-glow"></div>
                        </div>

                        <!-- Password Field -->
                        <div class="form-group mb-4 position-relative">
                            <div class="floating-label">PASSWORD</div>
                            <div class="input-group input-group-neon-glow">
                                <span class="input-group-text bg-transparent border-neon-start">
                                    <i class="fas fa-key" style="color: #00ff00;"></i>
                                </span>
                                <input id="password" type="password" 
                                    class="form-control form-control-neon-glow @error('password') is-invalid @enderror" 
                                    name="password" 
                                    required 
                                    autocomplete="current-password"
                                    placeholder="••••••••">
                                
                                <span class="input-group-text bg-transparent border-neon-end" id="toggle-password" style="cursor: pointer;">
                                    <i class="fas fa-eye" style="color: #8a8aa3;"></i>
                                </span>
                            </div>
                            
                            @error('password')
                                <div class="error-message neon-error">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>{{ $message }}</strong>
                                </div>
                            @enderror
                            
                            <div class="input-glow"></div>
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input neon-checkbox" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember" style="color: #8a8aa3; cursor: pointer;">
                                    <i class="fas fa-memory me-2"></i>{{ __('Keep me logged in') }}
                                </label>
                            </div>
                            
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="neon-link">
                                    <i class="fas fa-unlock-alt me-1"></i>{{ __('Forgot Password?') }}
                                </a>
                            @endif
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group mb-4">
                            <button type="submit" class="btn btn-neon-glow btn-block py-3" style="
                                font-weight: 800;
                                letter-spacing: 2px;
                                text-transform: uppercase;
                                position: relative;
                                overflow: hidden;
                                z-index: 1;
                            ">
                                <span class="btn-text-sparkle">
                                    <i class="fas fa-sign-in-alt me-2"></i>{{ __('Login') }}
                                </span>
                                <span class="btn-sparkle"></span>
                                <span class="btn-sparkle"></span>
                                <span class="btn-sparkle"></span>
                            </button>
                        </div>

                        <!-- Social Login atau Divider -->
                        <div class="text-center mb-4 position-relative">
                            <div class="neon-divider">
                                <span style="background: #0f0f23; padding: 0 15px; color: #8a8aa3; font-size: 0.8rem;">
                                    ATAU LOGIN DENGAN
                                </span>
                            </div>
                            
                            <div class="d-flex justify-content-center gap-3 mt-4">
                                <button type="button" class="btn btn-social btn-google">
                                    <i class="fab fa-google"></i>
                                </button>
                                <button type="button" class="btn btn-social btn-facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </button>
                                <button type="button" class="btn btn-social btn-github">
                                    <i class="fab fa-github"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Register Link -->
                        <div class="text-center mt-4 pt-3" style="border-top: 1px solid rgba(0, 255, 0, 0.1);">
                            <p style="color: #8a8aa3; font-size: 0.9rem;">
                                Belum punya akun? 
                                <a href="{{ route('register') }}" class="neon-link-register fw-bold">
                                    <i class="fas fa-user-plus me-1"></i>{{ __('Create Account') }}
                                </a>
                            </p>
                        </div>
                    </form>
                </div>

                <!-- Footer dengan efek scan line -->
                <div class="card-footer border-0 py-3 text-center" style="background: rgba(0, 0, 0, 0.3);">
                    <div class="scan-line"></div>
                    <p class="mb-0" style="color: #8a8aa3; font-size: 0.8rem;">
                        <i class="fas fa-shield-alt me-2" style="color: #00ff00;"></i>
                        Login aman dengan enkripsi SSL
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Background Effects -->
<div class="neon-bg-effects">
    <div class="neon-grid"></div>
    <div class="floating-particle" style="--delay: 0s;"></div>
    <div class="floating-particle" style="--delay: 1s;"></div>
    <div class="floating-particle" style="--delay: 2s;"></div>
    <div class="floating-particle" style="--delay: 3s;"></div>
</div>

<style>
    /* Variables */
    :root {
        --neon-green: #00ff00;
        --neon-cyan: #00ffff;
        --neon-pink: #ff00ff;
        --neon-purple: #9d00ff;
        --dark-1: #0f0f23;
        --dark-2: #1a1a2e;
        --dark-3: #16213e;
        --text-muted: #8a8aa3;
    }

    /* Base Styles */
    body {
        background: linear-gradient(135deg, var(--dark-1) 0%, var(--dark-3) 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', system-ui, sans-serif;
        overflow-x: hidden;
    }

    .min-vh-80 {
        min-height: 80vh;
    }

    /* Neon Corners */
    .neon-corner {
        position: absolute;
        width: 20px;
        height: 20px;
        border: 2px solid var(--neon-green);
        opacity: 0.7;
    }

    .neon-corner.top-left {
        top: 15px;
        left: 15px;
        border-right: none;
        border-bottom: none;
        animation: corner-glow 2s ease-in-out infinite;
    }

    .neon-corner.top-right {
        top: 15px;
        right: 15px;
        border-left: none;
        border-bottom: none;
        animation: corner-glow 2s ease-in-out infinite 0.5s;
    }

    .neon-corner.bottom-left {
        bottom: 15px;
        left: 15px;
        border-right: none;
        border-top: none;
        animation: corner-glow 2s ease-in-out infinite 1s;
    }

    .neon-corner.bottom-right {
        bottom: 15px;
        right: 15px;
        border-left: none;
        border-top: none;
        animation: corner-glow 2s ease-in-out infinite 1.5s;
    }

    /* Neon Line */
    .neon-line {
        width: 100px;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--neon-green), transparent);
        margin-top: 20px;
        position: relative;
    }

    .neon-line::after {
        content: '';
        position: absolute;
        top: -2px;
        left: 0;
        width: 100%;
        height: 6px;
        background: var(--neon-green);
        filter: blur(10px);
        opacity: 0.5;
    }

    /* Neon Orb */
    .neon-orb {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(0,255,0,0.1) 0%, transparent 70%);
        border: 2px solid var(--neon-green);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        animation: orb-float 6s ease-in-out infinite;
        box-shadow: 
            0 0 20px var(--neon-green),
            inset 0 0 20px rgba(0,255,0,0.2);
    }

    .neon-orb::before {
        content: '';
        position: absolute;
        width: 120%;
        height: 120%;
        border-radius: 50%;
        background: radial-gradient(circle, var(--neon-green) 0%, transparent 70%);
        opacity: 0.1;
        filter: blur(15px);
        animation: orb-pulse 4s ease-in-out infinite;
    }

    /* Form Elements */
    .floating-label {
        position: absolute;
        top: -10px;
        left: 50px;
        background: var(--dark-1);
        padding: 0 10px;
        font-size: 0.75rem;
        color: var(--neon-green);
        letter-spacing: 1px;
        z-index: 2;
        text-transform: uppercase;
    }

    .input-group-neon-glow {
        border-radius: 12px;
        overflow: hidden;
        position: relative;
        z-index: 1;
    }

    .border-neon-start {
        border: 2px solid rgba(0, 255, 0, 0.3) !important;
        border-right: 1px solid rgba(0, 255, 0, 0.2) !important;
        background: rgba(0, 0, 0, 0.4) !important;
        padding-left: 20px;
    }

    .border-neon-end {
        border: 2px solid rgba(0, 255, 0, 0.3) !important;
        border-left: 1px solid rgba(0, 255, 0, 0.2) !important;
        background: rgba(0, 0, 0, 0.4) !important;
        padding-right: 20px;
    }

    .form-control-neon-glow {
        background: rgba(0, 0, 0, 0.4) !important;
        border: 2px solid rgba(0, 255, 0, 0.3) !important;
        border-left: none !important;
        border-right: none !important;
        color: #fff !important;
        padding: 15px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control-neon-glow:focus {
        background: rgba(0, 0, 0, 0.6) !important;
        box-shadow: 0 0 20px var(--neon-green) !important;
        outline: none;
    }

    .form-control-neon-glow::placeholder {
        color: var(--text-muted);
        opacity: 0.7;
    }

    .input-glow {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--neon-green), transparent);
        transform: scaleX(0);
        transition: transform 0.3s ease;
        z-index: 0;
    }

    .form-control-neon-glow:focus ~ .input-glow {
        transform: scaleX(1);
    }

    /* Checkbox Custom */
    .neon-checkbox {
        width: 18px;
        height: 18px;
        border: 2px solid var(--neon-green);
        border-radius: 4px;
        appearance: none;
        cursor: pointer;
        position: relative;
        background: rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease;
    }

    .neon-checkbox:checked {
        background: var(--neon-green);
        box-shadow: 0 0 10px var(--neon-green);
    }

    .neon-checkbox:checked::after {
        content: '✓';
        position: absolute;
        color: #000;
        font-weight: bold;
        font-size: 12px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    /* Links */
    .neon-link {
        color: var(--text-muted);
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        position: relative;
        padding-bottom: 2px;
    }

    .neon-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 1px;
        background: var(--neon-green);
        transition: width 0.3s ease;
    }

    .neon-link:hover {
        color: var(--neon-green);
    }

    .neon-link:hover::after {
        width: 100%;
    }

    .neon-link-register {
        color: var(--neon-cyan);
        text-decoration: none;
        position: relative;
        padding: 2px 5px;
        transition: all 0.3s ease;
    }

    .neon-link-register:hover {
        color: #fff;
        text-shadow: 0 0 10px var(--neon-cyan);
    }

    /* Error Messages */
    .neon-error {
        color: var(--neon-pink);
        font-size: 0.85rem;
        margin-top: 5px;
        padding: 8px 12px;
        background: rgba(255, 0, 255, 0.1);
        border-left: 3px solid var(--neon-pink);
        border-radius: 4px;
        animation: error-pulse 0.5s ease-in-out;
    }

    /* Submit Button */
    .btn-neon-glow {
        background: linear-gradient(90deg, 
            rgba(0, 255, 0, 0.8), 
            rgba(0, 255, 255, 0.8), 
            rgba(0, 255, 0, 0.8)) !important;
        background-size: 200% 100% !important;
        border: none !important;
        color: #000 !important;
        border-radius: 12px !important;
        font-weight: 700;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-neon-glow:hover {
        transform: translateY(-3px);
        box-shadow: 
            0 10px 20px rgba(0, 255, 0, 0.3),
            0 0 30px rgba(0, 255, 0, 0.5) !important;
        background-position: 100% 0 !important;
    }

    .btn-neon-glow:active {
        transform: translateY(-1px);
    }

    .btn-text-sparkle {
        position: relative;
        z-index: 2;
    }

    .btn-sparkle {
        position: absolute;
        width: 20px;
        height: 20px;
        background: #fff;
        border-radius: 50%;
        opacity: 0;
        filter: blur(2px);
        animation: sparkle 1.5s infinite;
    }

    .btn-sparkle:nth-child(2) {
        top: 20%;
        left: 20%;
        animation-delay: 0.2s;
    }

    .btn-sparkle:nth-child(3) {
        top: 60%;
        left: 70%;
        animation-delay: 0.7s;
    }

    .btn-sparkle:nth-child(4) {
        top: 80%;
        left: 40%;
        animation-delay: 1.2s;
    }

    /* Social Buttons */
    .btn-social {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        border: 2px solid rgba(0, 255, 0, 0.3);
        background: rgba(0, 0, 0, 0.4);
        color: var(--text-muted);
        font-size: 1.2rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-social:hover {
        transform: translateY(-3px);
        color: var(--neon-green);
        border-color: var(--neon-green);
        box-shadow: 0 0 15px rgba(0, 255, 0, 0.5);
    }

    .btn-google:hover { color: #DB4437; border-color: #DB4437; }
    .btn-facebook:hover { color: #4267B2; border-color: #4267B2; }
    .btn-github:hover { color: #fff; border-color: #fff; }

    /* Divider */
    .neon-divider {
        text-align: center;
        position: relative;
        margin: 30px 0;
    }

    .neon-divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(0, 255, 0, 0.5), transparent);
        z-index: -1;
    }

    /* Background Effects */
    .neon-bg-effects {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: -1;
    }

    .neon-grid {
        position: absolute;
        width: 100%;
        height: 100%;
        background-image: 
            linear-gradient(rgba(0, 255, 0, 0.05) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 255, 0, 0.05) 1px, transparent 1px);
        background-size: 50px 50px;
        opacity: 0.3;
    }

    .floating-particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: var(--neon-green);
        border-radius: 50%;
        filter: blur(1px);
        animation: float-particle 15s linear infinite var(--delay);
    }

    .floating-particle:nth-child(2) { top: 20%; left: 10%; }
    .floating-particle:nth-child(3) { top: 60%; left: 85%; }
    .floating-particle:nth-child(4) { top: 80%; left: 30%; }
    .floating-particle:nth-child(5) { top: 40%; left: 70%; }

    /* Scan Line */
    .scan-line {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--neon-green), transparent);
        animation: scan 3s linear infinite;
        box-shadow: 0 0 10px var(--neon-green);
    }

    /* Animations */
    @keyframes neon-flicker {
        0%, 19%, 21%, 23%, 25%, 54%, 56%, 100% {
            text-shadow: 
                0 0 7px var(--neon-green),
                0 0 10px var(--neon-green),
                0 0 21px var(--neon-green),
                0 0 42px var(--neon-green);
        }
        20%, 24%, 55% {
            text-shadow: none;
        }
    }

    @keyframes corner-glow {
        0%, 100% { opacity: 0.3; }
        50% { opacity: 1; }
    }

    @keyframes orb-float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }

    @keyframes orb-pulse {
        0%, 100% { transform: scale(1); opacity: 0.1; }
        50% { transform: scale(1.2); opacity: 0.3; }
    }

    @keyframes error-pulse {
        0% { transform: translateX(-10px); opacity: 0; }
        100% { transform: translateX(0); opacity: 1; }
    }

    @keyframes sparkle {
        0%, 100% { opacity: 0; transform: scale(0); }
        50% { opacity: 1; transform: scale(1); }
    }

    @keyframes float-particle {
        0% { transform: translateY(100vh); }
        100% { transform: translateY(-100px); }
    }

    @keyframes scan {
        0% { top: 0; opacity: 0; }
        50% { opacity: 1; }
        100% { top: 100%; opacity: 0; }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .card {
            margin: 20px;
            border-radius: 20px;
        }
        .neon-orb {
            width: 80px;
            height: 80px;
        }
        .form-control-neon-glow {
            padding: 12px;
        }
        .btn-social {
            width: 45px;
            height: 45px;
        }
    }

    @media (max-width: 576px) {
        .card-header h1 {
            font-size: 1.8rem;
        }
        .neon-corner {
            width: 15px;
            height: 15px;
        }
    }
</style>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
    // Toggle password visibility
    document.getElementById('toggle-password').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const icon = this.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
            icon.style.color = '#00ff00';
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
            icon.style.color = '#8a8aa3';
        }
    });

    // Email validation indicator
    document.getElementById('email').addEventListener('input', function() {
        const email = this.value;
        const icon = document.getElementById('email-valid-icon');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (emailRegex.test(email)) {
            icon.classList.remove('d-none');
            this.parentElement.style.borderColor = '#00ff00';
        } else {
            icon.classList.add('d-none');
            this.parentElement.style.borderColor = 'rgba(0, 255, 0, 0.3)';
        }
    });

    // Form submission effect
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const btn = this.querySelector('.btn-neon-glow');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Logging in...';
        btn.disabled = true;
        
        // Add ripple effect
        const ripple = document.createElement('span');
        ripple.style.cssText = `
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.6);
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        `;
        
        const rect = btn.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size/2;
        const y = e.clientY - rect.top - size/2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        
        btn.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    });

    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+Enter to submit form
        if (e.ctrlKey && e.key === 'Enter') {
            document.getElementById('loginForm').submit();
        }
        
        // Focus email field on 'E' key
        if (e.key === 'e' && e.altKey) {
            e.preventDefault();
            document.getElementById('email').focus();
        }
        
        // Focus password field on 'P' key
        if (e.key === 'p' && e.altKey) {
            e.preventDefault();
            document.getElementById('password').focus();
        }
    });

    // Add CSS for ripple animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);

    // Initialize particles on mouse move
    document.addEventListener('mousemove', function(e) {
        if (Math.random() > 0.97) {
            const particle = document.createElement('div');
            particle.className = 'floating-particle';
            particle.style.left = e.clientX + 'px';
            particle.style.top = e.clientY + 'px';
            particle.style.setProperty('--delay', '0s');
            document.querySelector('.neon-bg-effects').appendChild(particle);
            
            setTimeout(() => {
                particle.remove();
            }, 15000);
        }
    });
</script>
@endsection