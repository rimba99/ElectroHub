{{-- resources/views/products/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 neon-theme">
    <div class="row g-4">
        <!-- Product Image Gallery -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-3 overflow-hidden bg-dark">
                <!-- Main Image -->
                <div class="position-relative bg-black" style="height: 500px;">
                    <img src="{{ $product->image_url }}" 
                         class="img-fluid w-100 h-100 object-fit-contain p-4"
                         alt="{{ $product->name }}"
                         id="mainImage"
                         style="filter: drop-shadow(0 0 15px rgba(0, 255, 255, 0.3));">
                    
                    <!-- Featured Badge -->
                    @if($product->is_featured)
                    <div class="position-absolute top-0 end-0 m-4">
                        <span class="badge neon-featured px-3 py-2">
                            <i class="fas fa-star me-1"></i> FEATURED
                        </span>
                    </div>
                    @endif
                    
                    <!-- Stock Badge -->
                    <div class="position-absolute top-0 start-0 m-4">
                        @if($product->stock > 0)
                        <span class="badge neon-success px-3 py-2">
                            <i class="fas fa-check-circle me-1"></i> STOK {{ $product->stock }} UNIT
                        </span>
                        @else
                        <span class="badge neon-danger px-3 py-2">
                            <i class="fas fa-times-circle me-1"></i> STOK HABIS
                        </span>
                        @endif
                    </div>
                </div>
                
                <!-- Image Indicators -->
                <div class="p-3 border-top border-neon-secondary">
                    <div class="d-flex justify-content-center gap-3">
                        @for($i = 1; $i <= 4; $i++)
                        <div class="neon-thumbnail {{ $i == 1 ? 'active' : '' }}" onclick="changeImage(this, '{{ $product->image_url }}')">
                            <div class="indicator-dot"></div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>
            
            <!-- Product Description -->
            <div class="card border-0 shadow-sm rounded-3 mt-4 bg-dark">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="neon-icon-circle me-3">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-0 neon-text-primary">
                            DESKRIPSI PRODUK
                        </h5>
                    </div>
                    
                    <div class="text-neon-light lh-lg p-3 neon-border rounded">
                        <div class="glitch-text" data-text="{{ $product->description ?? 'Deskripsi tidak tersedia' }}">
                            {!! nl2br(e($product->description ?? 'Deskripsi tidak tersedia')) !!}
                        </div>
                    </div>
                    
                    <!-- Tech Specs -->
                    <div class="row mt-4 g-3">
                        <div class="col-md-6">
                            <div class="tech-spec-item mb-3">
                                <i class="fas fa-camera neon-cyan me-2"></i>
                                <span>Kamera 200MP Pro-Grade</span>
                            </div>
                            <div class="tech-spec-item mb-3">
                                <i class="fas fa-pen neon-pink me-2"></i>
                                <span>S Pen Included</span>
                            </div>
                            <div class="tech-spec-item mb-3">
                                <i class="fas fa-microchip neon-blue me-2"></i>
                                <span>Snapdragon 8 Gen 3</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tech-spec-item mb-3">
                                <i class="fas fa-tv neon-green me-2"></i>
                                <span>Dynamic AMOLED 2X 6.8"</span>
                            </div>
                            <div class="tech-spec-item mb-3">
                                <i class="fas fa-battery-full neon-yellow me-2"></i>
                                <span>Baterai 5000mAh</span>
                            </div>
                            <div class="tech-spec-item mb-3">
                                <i class="fas fa-sync neon-purple me-2"></i>
                                <span>120Hz Refresh Rate</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Details & Order -->
        <div class="col-lg-5">
            <div class="sticky-top" style="top: 20px;">
                <!-- Breadcrumb -->
                <div class="neon-breadcrumb mb-4">
                    <a href="/" class="neon-link">
                        <i class="fas fa-home me-1"></i>ELECTROHUB
                    </a>
                    <span class="neon-divider">></span>
                    <a href="{{ route('products.index') }}" class="neon-link">PRODUK</a>
                    <span class="neon-divider">></span>
                    <a href="#" class="neon-link">{{ strtoupper($product->category ?? 'SMARTPHONE') }}</a>
                    <span class="neon-divider">></span>
                    <span class="neon-active">{{ strtoupper($product->brand) }}</span>
                </div>
                
                <!-- Product Title -->
                <h1 class="neon-glow-title mb-3">
                    <span class="neon-text-primary">{{ $product->name }}</span>
                </h1>
                
                <!-- Category Tags -->
                <div class="mb-4">
                    <span class="neon-tag">
                        <i class="fas fa-mobile-alt me-1"></i> {{ $product->category ?? 'SMARTPHONE' }}
                    </span>
                    <span class="neon-tag ms-2">
                        <i class="fas fa-tag me-1"></i> {{ $product->brand }}
                    </span>
                    <span class="neon-tag ms-2 neon-shipping">
                        <i class="fas fa-shipping-fast me-1"></i> GRATIS ONGKIR • 1-2 HARI
                    </span>
                </div>
                
                <!-- Rating -->
                <div class="neon-rating-card mb-4">
                    <div class="d-flex align-items-center">
                        <div class="neon-stars me-3">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($product->rating ?? 5))
                                    <i class="fas fa-star glowing-star"></i>
                                @elseif($i <= ceil($product->rating ?? 5))
                                    <i class="fas fa-star-half-alt glowing-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <div class="neon-rating-text">
                            <span class="neon-highlight">({{ $product->rating ?? '5' }})</span>
                            <span class="ms-2 neon-cyan">{{ $product->sold_count ?? '124' }} TERJUAL</span>
                        </div>
                    </div>
                </div>
                
                <!-- Price Section -->
                <div class="neon-price-card mb-4">
                    <div class="price-header">
                        <span class="neon-text-light">HARGA NORMAL</span>
                        <span class="original-price">Rp 21.999.000</span>
                    </div>
                    
                    <div class="current-price">
                        <span class="price-currency">Rp</span>
                        <span class="price-amount">18.999.000</span>
                    </div>
                    
                    <div class="price-savings">
                        <span class="savings-badge">
                            <i class="fas fa-tag me-1"></i> HEMAT 14%
                        </span>
                        <span class="savings-amount neon-cyan">
                            <i class="fas fa-arrow-down me-1"></i> Rp 3.000.000
                        </span>
                    </div>
                </div>
                
                <!-- Stock Alert -->
                <div class="neon-alert mb-4">
                    <div class="d-flex align-items-center">
                        <div class="neon-alert-icon me-3">
                            <i class="fas fa-fire"></i>
                        </div>
                        <div>
                            <div class="neon-alert-title">
                                <span class="neon-flash">STOK TERBATAS!</span>
                            </div>
                            <div class="neon-alert-text">
                                Hanya tersisa <span class="neon-highlight">{{ $product->stock }}</span> unit.
                                <div class="neon-subtext">Beli sekarang sebelum kehabisan</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Section -->
                <div class="neon-order-card mb-4">
                    <div class="order-header">
                        <i class="fas fa-shopping-cart me-2"></i>
                        <span>PEMESANAN</span>
                    </div>
                    
                    @if($product->stock > 0)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        
                        <!-- Quantity Selector -->
                        <div class="quantity-selector mb-4">
                            <label class="neon-label">JUMLAH</label>
                            <div class="neon-quantity">
                                <button type="button" class="qty-btn minus" onclick="decreaseQty()">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" 
                                       name="quantity" 
                                       id="quantity"
                                       value="1" 
                                       min="1" 
                                       max="{{ $product->stock }}"
                                       class="neon-input"
                                       readonly>
                                <button type="button" class="qty-btn plus" onclick="increaseQty()">
                                    <i class="fas fa-plus"></i>
                                </button>
                                <div class="qty-max">
                                    <i class="fas fa-info-circle me-1"></i>Maks: {{ $product->stock }} unit
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total Price -->
                        <div class="total-price mb-4">
                            <span class="total-label">TOTAL HARGA</span>
                            <div class="total-amount" id="totalPrice">
                                <span class="currency">Rp</span>
                                <span class="amount">18.999.000</span>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="action-buttons">
                            <button type="submit" class="btn-neon-primary">
                                <i class="fas fa-cart-plus me-2"></i>
                                <span>TAMBAH KE KERANJANG</span>
                                <div class="neon-pulse"></div>
                            </button>
                            
                            <button type="button" class="btn-neon-secondary">
                                <i class="fas fa-bolt me-2"></i>
                                <span>BELI LANGSUNG</span>
                            </button>
                            
                            <button type="button" class="btn-neon-ghost">
                                <i class="far fa-heart me-2"></i>
                                <span>WISHLIST</span>
                            </button>
                        </div>
                    </form>
                    @else
                    <div class="out-of-stock">
                        <div class="out-of-stock-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <div class="out-of-stock-text">
                            <h5>PRODUK SEDANG HABIS</h5>
                            <p>Silakan kembali nanti untuk membeli produk ini</p>
                        </div>
                        <button type="button" class="btn-neon-secondary">
                            <i class="fas fa-bell me-2"></i>NOTIFIKASI STOK
                        </button>
                    </div>
                    @endif
                </div>
                
                <!-- Back Button -->
                <a href="{{ route('products.index') }}" class="btn-neon-back">
                    <i class="fas fa-arrow-left me-2"></i>
                    <span>KEMBALI KE DAFTAR PRODUK</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Neon Theme CSS -->
<style>
    .neon-theme {
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
        min-height: 100vh;
        color: #e0e0e0;
    }
    
    .bg-dark {
        background: rgba(20, 20, 30, 0.9) !important;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 255, 255, 0.1) !important;
    }
    
    /* Neon Text Colors */
    .neon-text-primary {
        color: #00ffff;
        text-shadow: 0 0 10px rgba(0, 255, 255, 0.5),
                     0 0 20px rgba(0, 255, 255, 0.3),
                     0 0 30px rgba(0, 255, 255, 0.2);
    }
    
    .neon-text-light {
        color: #b0b0ff;
    }
    
    .neon-cyan { color: #00ffff; }
    .neon-pink { color: #ff00ff; }
    .neon-blue { color: #0080ff; }
    .neon-green { color: #00ff80; }
    .neon-yellow { color: #ffff00; }
    .neon-purple { color: #bf00ff; }
    
    /* Badges */
    .neon-featured {
        background: linear-gradient(45deg, #ff00ff, #00ffff);
        color: black;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
        animation: pulse 2s infinite;
    }
    
    .neon-success {
        background: linear-gradient(45deg, #00ff80, #00ffff);
        color: black;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .neon-danger {
        background: linear-gradient(45deg, #ff0000, #ff0080);
        color: black;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    /* Cards */
    .neon-price-card {
        background: rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(0, 255, 255, 0.2);
        border-radius: 15px;
        padding: 20px;
        position: relative;
        overflow: hidden;
    }
    
    .neon-price-card::before {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(45deg, #00ffff, #ff00ff, #00ffff);
        z-index: -1;
        border-radius: 17px;
        opacity: 0.3;
        animation: border-glow 3s linear infinite;
    }
    
    /* Current Price */
    .current-price {
        display: flex;
        align-items: baseline;
        margin: 10px 0;
    }
    
    .price-currency {
        font-size: 1.5rem;
        color: #00ffff;
        font-weight: bold;
        margin-right: 5px;
    }
    
    .price-amount {
        font-size: 3rem;
        font-weight: 900;
        background: linear-gradient(45deg, #00ffff, #ff00ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: 2px;
    }
    
    /* Quantity Selector */
    .neon-quantity {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 10px;
    }
    
    .qty-btn {
        width: 40px;
        height: 40px;
        border: 2px solid #00ffff;
        background: rgba(0, 255, 255, 0.1);
        color: #00ffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .qty-btn:hover {
        background: rgba(0, 255, 255, 0.3);
        transform: scale(1.1);
    }
    
    .neon-input {
        width: 80px;
        height: 40px;
        background: rgba(0, 0, 0, 0.5);
        border: 2px solid #ff00ff;
        border-radius: 8px;
        color: #00ffff;
        font-size: 1.2rem;
        font-weight: bold;
        text-align: center;
        outline: none;
    }
    
    /* Buttons */
    .btn-neon-primary {
        position: relative;
        background: linear-gradient(45deg, #00ffff, #0080ff);
        border: none;
        color: black;
        padding: 15px 20px;
        font-size: 1.1rem;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-radius: 10px;
        width: 100%;
        margin-bottom: 10px;
        overflow: hidden;
        transition: all 0.3s;
    }
    
    .btn-neon-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 0 20px rgba(0, 255, 255, 0.5);
    }
    
    .neon-pulse {
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        animation: slide 2s infinite;
    }
    
    /* Animations */
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
    
    @keyframes border-glow {
        0%, 100% { opacity: 0.3; }
        50% { opacity: 0.5; }
    }
    
    @keyframes slide {
        0% { left: -100%; }
        100% { left: 100%; }
    }
    
    @keyframes glow {
        0%, 100% { 
            text-shadow: 0 0 10px rgba(0, 255, 255, 0.5),
                         0 0 20px rgba(0, 255, 255, 0.3);
        }
        50% { 
            text-shadow: 0 0 20px rgba(0, 255, 255, 0.8),
                         0 0 30px rgba(0, 255, 255, 0.5),
                         0 0 40px rgba(0, 255, 255, 0.3);
        }
    }
    
    /* Glitch Effect */
    .glitch-text {
        position: relative;
    }
    
    .glitch-text::before,
    .glitch-text::after {
        content: attr(data-text);
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
    
    .glitch-text::before {
        left: 2px;
        text-shadow: -1px 0 #ff00ff;
        animation: glitch-1 2s infinite linear alternate-reverse;
    }
    
    .glitch-text::after {
        left: -2px;
        text-shadow: 1px 0 #00ffff;
        animation: glitch-2 3s infinite linear alternate-reverse;
    }
    
    @keyframes glitch-1 {
        0% { clip: rect(32px, 9999px, 34px, 0); }
        5% { clip: rect(12px, 9999px, 89px, 0); }
        10% { clip: rect(45px, 9999px, 23px, 0); }
        15% { clip: rect(67px, 9999px, 12px, 0); }
        20% { clip: rect(34px, 9999px, 78px, 0); }
        100% { clip: rect(0, 9999px, 0, 0); }
    }
    
    /* Neon Tags */
    .neon-tag {
        display: inline-block;
        padding: 5px 15px;
        background: rgba(0, 255, 255, 0.1);
        border: 1px solid rgba(0, 255, 255, 0.3);
        border-radius: 20px;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }
    
    .neon-shipping {
        background: rgba(0, 255, 128, 0.1);
        border-color: rgba(0, 255, 128, 0.3);
    }
    
    /* Alert */
    .neon-alert {
        background: rgba(255, 0, 128, 0.1);
        border: 1px solid rgba(255, 0, 128, 0.3);
        border-radius: 10px;
        padding: 15px;
        position: relative;
        overflow: hidden;
    }
    
    .neon-flash {
        animation: glow 2s infinite;
        color: #ff0080;
    }
    
    /* Tech Specs */
    .tech-spec-item {
        display: flex;
        align-items: center;
        padding: 10px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        border-left: 3px solid #00ffff;
        transition: all 0.3s;
    }
    
    .tech-spec-item:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: translateX(5px);
    }
    
    /* Stars */
    .glowing-star {
        color: #ffff00;
        text-shadow: 0 0 10px rgba(255, 255, 0, 0.7);
        animation: pulse 1.5s infinite;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .sticky-top {
            position: static !important;
        }
        
        .price-amount {
            font-size: 2.5rem;
        }
    }
</style>

<!-- JavaScript -->
<script>
    const pricePerUnit = 18999000;
    
    function updateTotalPrice() {
        const quantity = parseInt(document.getElementById('quantity').value);
        const total = pricePerUnit * quantity;
        document.querySelector('.total-amount .amount').textContent = total.toLocaleString('id-ID');
    }
    
    function increaseQty() {
        const input = document.getElementById('quantity');
        const max = parseInt(input.max);
        const current = parseInt(input.value);
        if (current < max) {
            input.value = current + 1;
            updateTotalPrice();
        }
    }
    
    function decreaseQty() {
        const input = document.getElementById('quantity');
        const current = parseInt(input.value);
        if (current > 1) {
            input.value = current - 1;
            updateTotalPrice();
        }
    }
    
    function changeImage(element, imageUrl) {
        document.getElementById('mainImage').src = imageUrl;
        document.querySelectorAll('.neon-thumbnail').forEach(thumb => {
            thumb.classList.remove('active');
        });
        element.classList.add('active');
    }
    
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        updateTotalPrice();
        
        // Add glitch effect to title
        const title = document.querySelector('.neon-glow-title');
        setInterval(() => {
            title.style.transform = `translate(${Math.random() * 4 - 2}px, ${Math.random() * 4 - 2}px)`;
        }, 100);
        
        // Remove glitch effect on mouse enter
        title.addEventListener('mouseenter', () => {
            title.style.transform = 'translate(0, 0)';
        });
    });
</script>
@endsection