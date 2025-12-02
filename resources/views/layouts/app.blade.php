<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ElectroHub - Toko Elektronik Neon')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --neon-blue: #0ff0fc;
            --neon-purple: #bc13fe;
            --neon-pink: #ff00ff;
            --neon-cyan: #00f3ff;
            --neon-yellow: #fff01f;
            --dark-bg: #0a0a0f;
            --dark-card: #12121f;
            --dark-text: #e0e0ff;
            --dark-border: #2a2a3c;
        }
        
        body {
            background: linear-gradient(135deg, #0a0a0f 0%, #12121f 100%);
            color: var(--dark-text);
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
        }
        
        /* Neon Glow Effects */
        .neon-glow {
            text-shadow: 0 0 10px currentColor, 0 0 20px currentColor, 0 0 30px currentColor;
        }
        
        .neon-border {
            border: 2px solid;
            box-shadow: 0 0 10px currentColor, inset 0 0 10px currentColor;
        }
        
        /* Navbar Neon */
        .navbar {
            background: rgba(18, 18, 31, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--dark-border);
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            background: linear-gradient(45deg, var(--neon-blue), var(--neon-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 20px rgba(11, 240, 252, 0.3);
        }
        
        /* Neon Buttons */
        .btn-neon-blue {
            background: transparent;
            color: var(--neon-blue);
            border: 2px solid var(--neon-blue);
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .btn-neon-blue:hover {
            background: var(--neon-blue);
            color: #000;
            box-shadow: 0 0 20px var(--neon-blue), 0 0 40px var(--neon-blue);
            transform: translateY(-2px);
        }
        
        .btn-neon-purple {
            background: transparent;
            color: var(--neon-purple);
            border: 2px solid var(--neon-purple);
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-neon-purple:hover {
            background: var(--neon-purple);
            color: #fff;
            box-shadow: 0 0 20px var(--neon-purple), 0 0 40px var(--neon-purple);
            transform: translateY(-2px);
        }
        
        .btn-neon-pink {
            background: transparent;
            color: var(--neon-pink);
            border: 2px solid var(--neon-pink);
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-neon-pink:hover {
            background: var(--neon-pink);
            color: #fff;
            box-shadow: 0 0 20px var(--neon-pink), 0 0 40px var(--neon-pink);
            transform: translateY(-2px);
        }
        
        /* Cards */
        .neon-card {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 15px;
            transition: all 0.3s;
            overflow: hidden;
        }
        
        .neon-card:hover {
            border-color: var(--neon-blue);
            box-shadow: 0 0 20px rgba(11, 240, 252, 0.2);
            transform: translateY(-5px);
        }
        
        .product-card {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 15px;
            transition: all 0.3s;
            height: 100%;
        }
        
        .product-card:hover {
            border-color: var(--neon-purple);
            box-shadow: 0 0 30px rgba(188, 19, 254, 0.2);
            transform: translateY(-5px);
        }
        
        .product-card img {
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid var(--dark-border);
        }
        
        /* Price Tag */
        .price-tag {
            color: var(--neon-yellow);
            font-weight: 700;
            font-size: 1.2rem;
            text-shadow: 0 0 10px rgba(255, 240, 31, 0.5);
        }
        
        /* Category Badge */
        .category-badge {
            background: linear-gradient(45deg, var(--neon-blue), var(--neon-cyan));
            color: #000;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }
        
        /* Cart Badge */
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--neon-pink);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 10px var(--neon-pink);
        }
        
        /* Form Controls */
        .form-control, .form-select {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            color: var(--dark-text);
            border-radius: 8px;
        }
        
        .form-control:focus, .form-select:focus {
            background: var(--dark-card);
            border-color: var(--neon-blue);
            color: var(--dark-text);
            box-shadow: 0 0 0 0.25rem rgba(11, 240, 252, 0.25);
        }
        
        /* Alerts */
        .alert {
            border-radius: 10px;
            border: 1px solid;
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border-color: #10b981;
            color: #10b981;
        }
        
        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border-color: #ef4444;
            color: #ef4444;
        }
        
        /* User Avatar */
        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(45deg, var(--neon-blue), var(--neon-purple));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        /* Footer */
        footer {
            background: rgba(10, 10, 15, 0.9);
            border-top: 1px solid var(--dark-border);
            margin-top: auto;
        }
        
        /* Pagination */
        .pagination .page-link {
            background: var(--dark-card);
            border-color: var(--dark-border);
            color: var(--dark-text);
        }
        
        .pagination .page-link:hover {
            background: var(--neon-blue);
            border-color: var(--neon-blue);
            color: #000;
        }
        
        .pagination .page-item.active .page-link {
            background: var(--neon-purple);
            border-color: var(--neon-purple);
            color: white;
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--dark-bg);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--neon-blue);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--neon-purple);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-collapse {
                background: var(--dark-card);
                padding: 20px;
                border-radius: 10px;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-bolt me-2"></i>ElectroHub
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">
                            <i class="fas fa-box me-1"></i> Produk
                        </a>
                    </li>
                </ul>
                
                <!-- Auth Buttons -->
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item position-relative me-3">
                            <a class="nav-link" href="{{ route('cart.index') }}">
                                <i class="fas fa-shopping-cart fa-lg"></i>
                                @php
                                    $cartCount = auth()->user()->carts->count();
                                @endphp
                                @if($cartCount > 0)
                                    <span class="cart-badge">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <div class="user-avatar me-2">
                                    {{ auth()->user()->initials }}
                                </div>
                                <span>{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" style="background: var(--dark-card); border: 1px solid var(--dark-border);">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-white" style="background: transparent;">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <div class="d-flex gap-2">
                            <a href="{{ route('login') }}" class="btn btn-neon-blue">
                                <i class="fas fa-sign-in-alt me-2"></i> Login
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-neon-purple">
                                <i class="fas fa-user-plus me-2"></i> Daftar
                            </a>
                        </div>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1 py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1);"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1);"></button>
                </div>
            @endif
            
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="text-neon-blue mb-3">
                        <i class="fas fa-bolt me-2"></i>ElectroHub
                    </h5>
                    <p class="text-muted">Toko elektronik modern dengan tema neon. Dapatkan pengalaman belanja elektronik terbaik dengan teknologi terkini.</p>
                </div>
                <div class="col-md-3">
                    <h5 class="text-neon-purple mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-decoration-none text-light">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-decoration-none text-light">Produk</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5 class="text-neon-pink mb-3">Kontak</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2"></i> info@electrohub.com</li>
                        <li><i class="fas fa-phone me-2"></i> +62 812 3456 7890</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4" style="border-color: var(--dark-border);">
            <div class="text-center">
                <p class="mb-0">&copy; 2024 ElectroHub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update cart count dynamically
        function updateCartCount() {
            @auth
            fetch('{{ route("cart.count") }}')
                .then(response => response.json())
                .then(data => {
                    const cartBadge = document.querySelector('.cart-badge');
                    if (cartBadge) {
                        cartBadge.textContent = data.count;
                    } else if (data.count > 0) {
                        // Create badge if doesn't exist
                        const cartLink = document.querySelector('a[href="{{ route("cart.index") }}"]');
                        if (cartLink) {
                            const badge = document.createElement('span');
                            badge.className = 'cart-badge';
                            badge.textContent = data.count;
                            cartLink.appendChild(badge);
                        }
                    }
                });
            @endauth
        }
        
        // Update cart count every 30 seconds
        setInterval(updateCartCount, 30000);
        
        // Neon text animation
        document.addEventListener('DOMContentLoaded', function() {
            const neonElements = document.querySelectorAll('.neon-glow');
            neonElements.forEach(el => {
                setInterval(() => {
                    const glowIntensity = 0.7 + Math.random() * 0.3;
                    el.style.opacity = glowIntensity;
                }, 1000);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>