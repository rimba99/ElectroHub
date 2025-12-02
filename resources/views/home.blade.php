@extends('layouts.app')

@section('title', 'ElectroHub - Toko Elektronik Neon')

@section('content')
<!-- Hero Section -->
<section class="hero-section mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4 neon-glow" style="color: var(--neon-blue);">
                    WELCOME TO <span style="color: var(--neon-purple);">ELECTROHUB</span>
                </h1>
                <p class="lead mb-4" style="color: var(--dark-text); font-size: 1.2rem;">
                    Temukan teknologi terbaru dengan pengalaman belanja neon. 
                    Smartphone, laptop, gadget, dan elektronik lainnya dengan harga terbaik.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('products.index') }}" class="btn btn-neon-blue btn-lg">
                            <i class="fas fa-shopping-bag me-2"></i>Belanja Sekarang
                        </a>
                    @else
                        <a href="{{ route('products.index') }}" class="btn btn-neon-blue btn-lg">
                            <i class="fas fa-boxes me-2"></i>Lihat Produk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-neon-purple btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Daftar Gratis
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-neon-pink btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                    @endauth
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="position-relative">
                    <i class="fas fa-laptop-code fa-10x" style="color: var(--neon-blue); opacity: 0.3;"></i>
                    <div class="position-absolute top-50 start-50 translate-middle">
                        <i class="fas fa-bolt fa-4x neon-glow" style="color: var(--neon-yellow);"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
@if($categories->count() > 0)
<section class="mb-5">
    <div class="container">
        <h2 class="fw-bold mb-4 text-center" style="color: var(--neon-purple);">
            <i class="fas fa-tags me-2"></i>KATEGORI PRODUK
        </h2>
        <div class="row g-4">
            @foreach($categories as $category)
            <div class="col-md-3 col-sm-6">
                <div class="neon-card p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas {{ $category->icon ?? 'fa-microchip' }} fa-3x" style="color: var(--neon-cyan);"></i>
                    </div>
                    <h5 class="fw-bold mb-2">{{ $category->name }}</h5>
                    <p class="text-muted small">{{ $category->description ?? 'Produk elektronik terbaru' }}</p>
                    <a href="{{ route('products.index', ['category' => $category->name]) }}" 
                       class="btn btn-neon-blue btn-sm mt-2">
                        Lihat Produk
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Products -->
<section class="mb-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold" style="color: var(--neon-blue);">
                <i class="fas fa-star me-2"></i>PRODUK UNGGULAN
            </h2>
            <a href="{{ route('products.index') }}" class="btn btn-neon-purple">
                Lihat Semua <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
        
        <div class="row">
            @foreach($featuredProducts as $product)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="product-card">
                    <!-- PERBAIKAN DI SINI: Ganti dengan $product->image_url -->
                    <img src="{{ $product->image_url }}" 
                         class="card-img-top" alt="{{ $product->name }}" 
                         style="height: 200px; object-fit: cover; width: 100%;">
                    <div class="card-body d-flex flex-column p-3">
                        <span class="category-badge mb-2 align-self-start">{{ $product->category }}</span>
                        <h5 class="card-title mb-2" style="color: var(--dark-text);">{{ $product->name }}</h5>
                        <div class="mb-2">
                            {!! $product->rating_stars !!}
                            <small class="text-muted ms-2">({{ $product->sold_count }} terjual)</small>
                        </div>
                        <p class="card-text text-muted flex-grow-1 small">{{ Str::limit($product->description, 60) }}</p>
                        <div class="mt-auto">
                            <p class="price-tag mb-2">{{ $product->formatted_price }}</p>
                            <div class="d-grid gap-2">
                                @auth
                                <form action="{{ route('cart.add', $product) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-neon-pink w-100">
                                        <i class="fas fa-cart-plus me-2"></i>Tambah Keranjang
                                    </button>
                                </form>
                                @else
                                <a href="{{ route('login') }}" class="btn btn-neon-blue w-100">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login untuk Beli
                                </a>
                                @endauth
                                <a href="{{ route('products.show', $product) }}" class="btn btn-outline-neon w-100" 
                                   style="border-color: var(--neon-cyan); color: var(--neon-cyan);">
                                    <i class="fas fa-eye me-2"></i>Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- New Arrivals -->
<section class="mb-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold" style="color: var(--neon-pink);">
                <i class="fas fa-bolt me-2"></i>PRODUK TERBARU
            </h2>
            <a href="{{ route('products.index') }}?sort=newest" class="btn btn-neon-blue">
                Lihat Semua <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
        
        <div class="row">
            @foreach($newProducts as $product)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="product-card">
                    <!-- PERBAIKAN DI SINI: Ganti dengan $product->image_url -->
                    <img src="{{ $product->image_url }}" 
                         class="card-img-top" alt="{{ $product->name }}"
                         style="height: 200px; object-fit: cover; width: 100%;">
                    <div class="card-body d-flex flex-column p-3">
                        <span class="category-badge mb-2 align-self-start">{{ $product->category }}</span>
                        <h5 class="card-title mb-2" style="color: var(--dark-text);">{{ $product->name }}</h5>
                        <div class="mb-2">
                            <span class="badge bg-dark" style="border: 1px solid var(--neon-pink); color: var(--neon-pink);">
                                <i class="fas fa-fire me-1"></i> Baru
                            </span>
                        </div>
                        <p class="price-tag mb-2">{{ $product->formatted_price }}</p>
                        <div class="mt-auto">
                            <div class="d-grid gap-2">
                                @auth
                                <form action="{{ route('cart.add', $product) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-neon-purple w-100">
                                        <i class="fas fa-cart-plus me-2"></i>Tambah
                                    </button>
                                </form>
                                @else
                                <a href="{{ route('login') }}" class="btn btn-neon-blue w-100">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login
                                </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Call to Action -->
@guest
<section class="mb-5">
    <div class="container">
        <div class="neon-card p-5 text-center" style="border-color: var(--neon-blue);">
            <h2 class="fw-bold mb-3" style="color: var(--neon-cyan);">
                <i class="fas fa-gem me-2"></i>BERGABUNGLAH SEKARANG!
            </h2>
            <p class="lead mb-4" style="color: var(--dark-text);">
                Dapatkan akses eksklusif, diskon khusus member, dan pengalaman belanja neon yang tak terlupakan.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}" class="btn btn-neon-purple btn-lg">
                    <i class="fas fa-user-plus me-2"></i>Daftar Gratis
                </a>
                <a href="{{ route('login') }}" class="btn btn-neon-pink btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>Login Sekarang
                </a>
            </div>
        </div>
    </div>
</section>
@endguest
@endsection