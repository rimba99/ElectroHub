@extends('layouts.app')

@section('title', 'Keranjang Belanja - ElectroHub')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="fw-bold" style="color: var(--neon-pink);">
            <i class="fas fa-shopping-cart me-2"></i>KERANJANG BELANJA
        </h1>
    </div>
</div>

@if(isset($cartItems) && $cartItems->count() > 0)
<div class="row">
    <div class="col-lg-8">
        <div class="neon-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0" style="color: var(--neon-cyan);">
                    <i class="fas fa-box me-2"></i>Item Belanja ({{ $cartItems->count() }})
                </h5>
                <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Yakin ingin mengosongkan keranjang?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm" style="color: var(--neon-pink); border-color: var(--neon-pink);">
                        <i class="fas fa-trash me-1"></i> Kosongkan Keranjang
                    </button>
                </form>
            </div>
            
            @foreach($cartItems as $item)
            <div class="cart-item mb-4 pb-4 border-bottom" style="border-color: var(--dark-border) !important;">
                <div class="row align-items-center">
                    <div class="col-md-2 col-4">
                        <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?ixlib=rb-1.2.1&auto=format&fit=crop&w=150&h=150&q=80' }}" 
                             class="img-fluid rounded" alt="{{ $item->product->name }}" 
                             style="border: 1px solid var(--neon-purple);">
                    </div>
                    <div class="col-md-4 col-8">
                        <h6 class="fw-bold mb-1">{{ $item->product->name }}</h6>
                        <p class="text-muted mb-1 small">{{ $item->product->category }}</p>
                        <p class="price-tag mb-0 small">{{ $item->product->formatted_price }}</p>
                    </div>
                    <div class="col-md-3 col-6 mt-3 mt-md-0">
                        <form action="{{ route('cart.update', $item) }}" method="POST" class="d-flex align-items-center">
                            @csrf
                            @method('PUT')
                            <button type="button" class="btn btn-sm" onclick="changeQuantity(this, -1)" 
                                    style="background: var(--dark-card); color: var(--neon-blue); border: 1px solid var(--neon-blue);">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                   min="1" max="{{ $item->product->stock }}" 
                                   class="form-control mx-2 text-center" 
                                   style="max-width: 60px; background: var(--dark-card); color: var(--dark-text);"
                                   onchange="this.form.submit()">
                            <button type="button" class="btn btn-sm" onclick="changeQuantity(this, 1)"
                                    style="background: var(--dark-card); color: var(--neon-blue); border: 1px solid var(--neon-blue);">
                                <i class="fas fa-plus"></i>
                            </button>
                        </form>
                    </div>
                    <div class="col-md-2 col-3 mt-3 mt-md-0">
                        <p class="fw-bold mb-0" style="color: var(--neon-yellow);">
                            Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="col-md-1 col-3 mt-3 mt-md-0 text-end">
                        <form action="{{ route('cart.remove', $item) }}" method="POST" 
                              onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm" style="color: var(--neon-pink);">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="neon-card p-4" style="border-color: var(--neon-blue);">
            <h5 class="fw-bold mb-4" style="color: var(--neon-cyan);">
                <i class="fas fa-receipt me-2"></i>RINGKASAN BELANJA
            </h5>
            
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Biaya Pengiriman:</span>
                    <strong>Rp {{ number_format($shipping, 0, ',', '.') }}</strong>
                </div>
                <hr style="border-color: var(--dark-border);">
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold">Total:</span>
                    <strong class="price-tag">Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong>
                </div>
            </div>
            
            <!-- Checkout Form -->
            <form action="{{ route('checkout') }}" method="POST" id="checkoutForm">
                @csrf
                
                <h6 class="fw-bold mb-3" style="color: var(--neon-purple);">
                    <i class="fas fa-shipping-fast me-2"></i>INFORMASI PENGIRIMAN
                </h6>
                
                <div class="mb-3">
                    <label class="form-label small">Nama Lengkap</label>
                    <input type="text" class="form-control" name="customer_name" 
                           value="{{ Auth::user()->name }}" required>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label small">Email</label>
                        <input type="email" class="form-control" name="customer_email" 
                               value="{{ Auth::user()->email }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Telepon</label>
                        <input type="text" class="form-control" name="customer_phone" 
                               value="{{ Auth::user()->phone ?? '' }}" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small">Alamat Pengiriman</label>
                    <textarea class="form-control" name="shipping_address" rows="3" required>{{ Auth::user()->address ?? '' }}</textarea>
                </div>
                
                <div class="mb-4">
                    <label class="form-label small">Metode Pembayaran</label>
                    <select class="form-select" name="payment_method" required>
                        <option value="transfer">Transfer Bank</option>
                        <option value="ewallet">E-Wallet</option>
                        <option value="cod">COD (Bayar di Tempat)</option>
                        <option value="credit_card">Kartu Kredit</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small">Catatan (Opsional)</label>
                    <textarea class="form-control" name="notes" rows="2" 
                              placeholder="Catatan untuk penjual..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-neon-pink w-100 mb-3">
                    <i class="fas fa-shopping-bag me-2"></i> PROSES CHECKOUT
                </button>
                
                <a href="{{ route('products.index') }}" class="btn w-100" 
                   style="border: 1px solid var(--neon-cyan); color: var(--neon-cyan);">
                    <i class="fas fa-arrow-left me-2"></i> LANJUTKAN BELANJA
                </a>
            </form>
        </div>
    </div>
</div>
@else
<div class="row">
    <div class="col-12">
        <div class="neon-card text-center p-5" style="border-color: var(--neon-purple);">
            <div class="mb-4">
                <i class="fas fa-shopping-cart fa-4x" style="color: var(--neon-pink); opacity: 0.5;"></i>
            </div>
            <h3 class="fw-bold mb-3" style="color: var(--neon-cyan);">KERANJANG KOSONG</h3>
            <p class="text-muted mb-4">Tambahkan produk ke keranjang belanja Anda untuk memulai</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('products.index') }}" class="btn btn-neon-blue btn-lg">
                    <i class="fas fa-shopping-bag me-2"></i> MULAI BELANJA
                </a>
                <a href="{{ route('home') }}" class="btn" 
                   style="border: 1px solid var(--neon-purple); color: var(--neon-purple);">
                    <i class="fas fa-home me-2"></i> KE BERANDA
                </a>
            </div>
        </div>
    </div>
</div>
@endif

<script>
function changeQuantity(button, change) {
    const form = button.closest('form');
    const input = form.querySelector('input[name="quantity"]');
    let newValue = parseInt(input.value) + change;
    
    if (newValue < 1) newValue = 1;
    if (newValue > parseInt(input.max)) newValue = parseInt(input.max);
    
    input.value = newValue;
    form.submit();
}

// Form validation
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const phone = this.querySelector('input[name="customer_phone"]').value;
    if (!/^[0-9]{10,13}$/.test(phone)) {
        e.preventDefault();
        alert('Nomor telepon harus 10-13 digit angka!');
        return false;
    }
});
</script>
@endsection