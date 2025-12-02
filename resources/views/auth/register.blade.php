@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 100%); border-radius: 20px; overflow: hidden;">
                <!-- Header dengan efek neon -->
                <div class="card-header border-0 py-4 text-center" style="background: rgba(15, 15, 35, 0.95); border-bottom: 2px solid #00ff00;">
                    <h2 class="mb-0" style="
                        color: #fff;
                        font-weight: 800;
                        letter-spacing: 2px;
                        text-transform: uppercase;
                        text-shadow: 
                            0 0 5px #00ff00,
                            0 0 10px #00ff00,
                            0 0 15px #00ff00,
                            0 0 20px #00ff00;
                        animation: neon-pulse 1.5s ease-in-out infinite alternate;
                    ">{{ __('Register') }}</h2>
                    <p class="mt-2 mb-0" style="color: #8a8aa3; font-size: 0.9rem;">Bergabung dengan ElectroHub</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Logo atau icon -->
                        <div class="text-center mb-4">
                            <div class="neon-circle mx-auto mb-3">
                                <i class="fas fa-user-plus" style="font-size: 2rem; color: #00ff00;"></i>
                            </div>
                        </div>

                        <!-- Name Field -->
                        <div class="form-group mb-4">
                            <div class="input-group input-group-neon">
                                <span class="input-group-text bg-dark border-neon">
                                    <i class="fas fa-user text-neon"></i>
                                </span>
                                <input id="name" type="text" 
                                    class="form-control form-control-neon @error('name') is-invalid @enderror" 
                                    name="name" 
                                    value="{{ old('name') }}" 
                                    required 
                                    autocomplete="name" 
                                    autofocus
                                    placeholder="{{ __('Full Name') }}">
                                
                                @error('name')
                                    <div class="invalid-feedback d-block" style="color: #ff00ff; text-shadow: 0 0 5px #ff00ff;">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Email Field -->
                        <div class="form-group mb-4">
                            <div class="input-group input-group-neon">
                                <span class="input-group-text bg-dark border-neon">
                                    <i class="fas fa-envelope text-neon"></i>
                                </span>
                                <input id="email" type="email" 
                                    class="form-control form-control-neon @error('email') is-invalid @enderror" 
                                    name="email" 
                                    value="{{ old('email') }}" 
                                    required 
                                    autocomplete="email"
                                    placeholder="{{ __('Email Address') }}">
                                
                                @error('email')
                                    <div class="invalid-feedback d-block" style="color: #ff00ff; text-shadow: 0 0 5px #ff00ff;">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="form-group mb-4">
                            <div class="input-group input-group-neon">
                                <span class="input-group-text bg-dark border-neon">
                                    <i class="fas fa-lock text-neon"></i>
                                </span>
                                <input id="password" type="password" 
                                    class="form-control form-control-neon @error('password') is-invalid @enderror" 
                                    name="password" 
                                    required 
                                    autocomplete="new-password"
                                    placeholder="{{ __('Password') }}">
                                
                                @error('password')
                                    <div class="invalid-feedback d-block" style="color: #ff00ff; text-shadow: 0 0 5px #ff00ff;">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="form-group mb-4">
                            <div class="input-group input-group-neon">
                                <span class="input-group-text bg-dark border-neon">
                                    <i class="fas fa-lock text-neon"></i>
                                </span>
                                <input id="password-confirm" type="password" 
                                    class="form-control form-control-neon" 
                                    name="password_confirmation" 
                                    required 
                                    autocomplete="new-password"
                                    placeholder="{{ __('Confirm Password') }}">
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="terms" required>
                            <label class="form-check-label" for="terms" style="color: #8a8aa3;">
                                Saya menyetujui <a href="#" class="text-neon" style="text-decoration: none;">Syarat & Ketentuan</a>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group mb-4">
                            <button type="submit" class="btn btn-neon btn-block py-3" style="
                                font-weight: 700;
                                letter-spacing: 1px;
                                text-transform: uppercase;
                                transition: all 0.3s ease;
                            ">
                                <span class="btn-text">{{ __('Create Account') }}</span>
                                <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </div>

                        <!-- Login Link -->
                        <div class="text-center mt-4 pt-3" style="border-top: 1px solid rgba(0, 255, 0, 0.2);">
                            <p style="color: #8a8aa3;">
                                Sudah punya akun? 
                                <a href="{{ route('login') }}" class="text-neon fw-bold" style="text-decoration: none;">
                                    {{ __('Login') }}
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Decorative Elements -->
            <div class="position-absolute top-0 start-0 w-100 h-100" style="z-index: -1; pointer-events: none;">
                <div class="neon-glow" style="top: 20%; left: 10%;"></div>
                <div class="neon-glow" style="top: 60%; right: 15%;"></div>
                <div class="neon-glow" style="bottom: 20%; left: 20%;"></div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom Styles untuk Tema Neon */
    :root {
        --neon-green: #00ff00;
        --neon-blue: #00ffff;
        --neon-pink: #ff00ff;
        --dark-bg: #0f0f23;
        --darker-bg: #1a1a2e;
    }

    body {
        background: linear-gradient(135deg, var(--dark-bg) 0%, var(--darker-bg) 100%);
        min-height: 100vh;
        color: #fff;
    }

    /* Input Groups dengan efek neon */
    .input-group-neon {
        border-radius: 10px;
        overflow: hidden;
    }

    .border-neon {
        border: 2px solid rgba(0, 255, 0, 0.3) !important;
        border-right: none !important;
        background: rgba(0, 0, 0, 0.5) !important;
    }

    .form-control-neon {
        background: rgba(0, 0, 0, 0.5) !important;
        border: 2px solid rgba(0, 255, 0, 0.3) !important;
        border-left: none !important;
        color: #fff !important;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }

    .form-control-neon:focus {
        box-shadow: 0 0 10px var(--neon-green), 0 0 20px var(--neon-green) !important;
        border-color: var(--neon-green) !important;
        background: rgba(0, 0, 0, 0.7) !important;
    }

    .form-control-neon::placeholder {
        color: #8a8aa3;
    }

    /* Tombol Neon */
    .btn-neon {
        background: linear-gradient(90deg, #00ff00, #00ffff) !important;
        border: none !important;
        color: #000 !important;
        border-radius: 10px !important;
        position: relative;
        overflow: hidden;
    }

    .btn-neon:hover {
        transform: translateY(-2px);
        box-shadow: 0 0 20px var(--neon-green), 0 0 40px var(--neon-green) !important;
    }

    .btn-neon:active {
        transform: translateY(0);
    }

    /* Circle untuk icon */
    .neon-circle {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(0, 255, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid var(--neon-green);
        box-shadow: 0 0 15px var(--neon-green);
        animation: neon-rotate 4s linear infinite;
    }

    /* Glow effect */
    .neon-glow {
        position: absolute;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, var(--neon-pink) 0%, transparent 70%);
        opacity: 0.1;
        filter: blur(40px);
        animation: float 6s ease-in-out infinite;
    }

    /* Animations */
    @keyframes neon-pulse {
        from {
            text-shadow: 
                0 0 5px var(--neon-green),
                0 0 10px var(--neon-green),
                0 0 15px var(--neon-green);
        }
        to {
            text-shadow: 
                0 0 10px var(--neon-green),
                0 0 20px var(--neon-green),
                0 0 30px var(--neon-green),
                0 0 40px var(--neon-green);
        }
    }

    @keyframes neon-rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-20px) scale(1.1); }
    }

    /* Utility classes */
    .text-neon {
        color: var(--neon-green) !important;
        text-shadow: 0 0 5px var(--neon-green);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card {
            margin: 20px;
        }
        .form-control-neon {
            padding: 10px 12px;
        }
    }
</style>

<!-- Font Awesome untuk icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
    // Efek interaktif pada input
    document.querySelectorAll('.form-control-neon').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.boxShadow = '0 0 15px #00ff00';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.boxShadow = 'none';
        });
    });

    // Efek hover pada tombol
    const btn = document.querySelector('.btn-neon');
    if (btn) {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    }
</script>
@endsection