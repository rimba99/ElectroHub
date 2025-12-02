{{-- resources/views/products/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Header dengan Background Gradient -->
    <div class="mb-5 p-4 rounded-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold text-white mb-3">Semua Produk Elektronik</h1>
                <p class="lead text-white-50 mb-0">
                    Temukan berbagai macam produk elektronik terbaru dengan kualitas terbaik
                </p>
            </div>
            <div class="col-md-4 text-end">
                <span class="badge bg-light text-dark fs-6 p-3">
                    <i class="fas fa-boxes me-2"></i>
                    {{ $products->total() }} Produk Tersedia
                </span>
            </div>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="row g-4">
        @forelse($products as $product)
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card product-card h-100 border-0 shadow-sm hover-lift">
                <!-- Product Image -->
                <div class="position-relative overflow-hidden rounded-top">
                    <img src="{{ $product->image_url }}" 
                         class="card-img-top"
                         alt="{{ $product->name }}"
                         style="height: 220px; object-fit: cover; transition: transform 0.3s ease;">
                    
                    <!-- Featured Badge -->
                    @if($product->is_featured)
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-warning text-dark">
                            <i class="fas fa-star me-1"></i> Featured
                        </span>
                    </div>
                    @endif
                    
                    <!-- Stock Badge -->
                    <div class="position-absolute top-0 end-0 m-3">
                        @if($product->stock > 0)
                        <span class="badge bg-success">
                            <i class="fas fa-check-circle me-1"></i> Ready Stock
                        </span>
                        @else
                        <span class="badge bg-danger">
                            <i class="fas fa-times-circle me-1"></i> Sold Out
                        </span>
                        @endif
                    </div>
                    
                    <!-- Quick Action Overlay -->
                    <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 text-white p-3" 
                         style="transform: translateY(100%); transition: transform 0.3s ease;">
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('products.show', $product->id) }}" 
                               class="btn btn-outline-light btn-sm">
                                <i class="fas fa-eye me-1"></i> Quick View
                            </a>
                            @if($product->stock > 0)
                            @auth
                            <form action="{{ route('cart.add', $product) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus me-1"></i> Add to Cart
                                </button>
                            </form>
                            @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-sign-in-alt me-1"></i> Login to Buy
                            </a>
                            @endauth
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body d-flex flex-column">
                    <!-- Category -->
                    <div class="mb-2">
                        <span class="badge bg-light text-dark border">
                            <i class="fas fa-tag me-1"></i> {{ $product->category }}
                        </span>
                        <span class="badge bg-light text-dark border ms-1">
                            <i class="fas fa-briefcase me-1"></i> {{ $product->brand }}
                        </span>
                    </div>
                    
                    <!-- Product Name -->
                    <h5 class="card-title text-dark fw-bold mb-2 line-clamp-2" style="min-height: 48px;">
                        {{ $product->name }}
                    </h5>
                    
                    <!-- Rating -->
                    <div class="mb-2">
                        <div class="d-flex align-items-center">
                            <div class="text-warning me-2">
                                {!! $product->rating_stars ?? '<i class="far fa-star"></i>' !!}
                            </div>
                            <small class="text-muted">
                                ({{ $product->rating ?? '0' }})
                                @if($product->sold_count > 0)
                                • {{ $product->sold_count }} terjual
                                @endif
                            </small>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <p class="card-text text-muted flex-grow-1 mb-3 line-clamp-2" style="font-size: 0.9rem;">
                        {{ Str::limit($product->description, 80) }}
                    </p>
                    
                    <!-- Price and Actions -->
                    <div class="mt-auto">
                        <!-- Price -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h4 class="text-primary fw-bold mb-0">
                                    {{ $product->formatted_price }}
                                </h4>
                                <small class="text-muted">
                                    Stok: <strong>{{ $product->stock }}</strong> unit
                                </small>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <a href="{{ route('products.show', $product->id) }}" 
                               class="btn btn-outline-primary">
                                <i class="fas fa-info-circle me-2"></i>Detail Produk
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <!-- Empty State -->
        <div class="col-12">
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-box-open fa-4x text-muted"></i>
                </div>
                <h3 class="text-muted mb-3">Belum ada produk tersedia</h3>
                <p class="text-muted mb-4">Silakan kembali nanti untuk melihat produk terbaru</p>
                <a href="{{ route('home') }}" class="btn btn-primary">
                    <i class="fas fa-home me-2"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($products->hasPages())
    <div class="d-flex justify-content-center mt-5">
        <nav aria-label="Page navigation">
            <ul class="pagination shadow-sm">
                {{ $products->onEachSide(1)->links('pagination::bootstrap-5') }}
            </ul>
        </nav>
    </div>
    @endif
</div>

<!-- Custom CSS untuk efek hover -->
<style>
    .product-card {
        transition: all 0.3s ease;
        border-radius: 12px;
        overflow: hidden;
    }
    
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15) !important;
    }
    
    .product-card:hover .card-img-top {
        transform: scale(1.05);
    }
    
    .product-card:hover .position-absolute.bg-dark {
        transform: translateY(0);
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .badge.border {
        border: 1px solid #dee2e6 !important;
    }
    
    .text-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>

<!-- JavaScript untuk interaksi -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add to cart animation
    const addToCartButtons = document.querySelectorAll('form[action*="cart.add"] button');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Menambahkan...';
            this.disabled = true;
            
            // Revert after 2 seconds
            setTimeout(() => {
                this.innerHTML = originalText;
                this.disabled = false;
            }, 2000);
        });
    });
    
    // Hover effect for product cards
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.zIndex = '10';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.zIndex = '1';
        });
    });
});
</script>
@endsection