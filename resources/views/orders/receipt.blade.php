@extends('layouts.app')

@section('title', 'Struk Pembelian - ElectroHub')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="neon-card p-4" style="border-color: var(--neon-green);">
            <div class="text-center mb-4">
                <i class="fas fa-check-circle fa-4x mb-3" style="color: var(--neon-cyan);"></i>
                <h1 class="fw-bold neon-glow" style="color: var(--neon-green);">
                    <i class="fas fa-bolt me-2"></i>PEMBAYARAN BERHASIL!
                </h1>
                <p class="text-muted">Terima kasih telah berbelanja di ElectroHub</p>
            </div>

            <!-- Order Details -->
            <div class="neon-card p-4 mb-4" style="background: rgba(0, 255, 255, 0.05); border-color: var(--neon-blue);">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="fw-bold mb-3" style="color: var(--neon-purple);">
                            <i class="fas fa-info-circle me-2"></i>Detail Pesanan
                        </h5>
                        <table class="table table-borderless">
                            <tr>
                                <td class="text-muted" style="width: 40%;">No. Pesanan:</td>
                                <td class="fw-bold" style="color: var(--neon-cyan);">{{ $order->order_number }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tanggal:</td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Status:</td>
                                <td>{!! $order->status_badge !!}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Total:</td>
                                <td class="price-tag">{{ $order->formatted_total }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold mb-3" style="color: var(--neon-purple);">
                            <i class="fas fa-user me-2"></i>Informasi Pelanggan
                        </h5>
                        <table class="table table-borderless">
                            <tr>
                                <td class="text-muted" style="width: 40%;">Nama:</td>
                                <td>{{ $order->customer_name }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Email:</td>
                                <td>{{ $order->customer_email }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Telepon:</td>
                                <td>{{ $order->customer_phone }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Pembayaran:</td>
                                <td class="text-capitalize">{{ $order->payment_method }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <!-- Shipping Address -->
                <div class="mb-3">
                    <label class="form-label small text-muted">Alamat Pengiriman:</label>
                    <div class="p-3 rounded" style="background: rgba(188, 19, 254, 0.1); border: 1px solid var(--neon-purple);">
                        {{ $order->shipping_address }}
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="neon-card p-4 mb-4" style="border-color: var(--neon-pink);">
                <h5 class="fw-bold mb-4" style="color: var(--neon-pink);">
                    <i class="fas fa-boxes me-2"></i>Detail Pembelian
                </h5>
                
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--dark-border);">
                                <th style="color: var(--neon-cyan);">Produk</th>
                                <th class="text-center" style="color: var(--neon-cyan);">Harga</th>
                                <th class="text-center" style="color: var(--neon-cyan);">Qty</th>
                                <th class="text-end" style="color: var(--neon-cyan);">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr style="border-bottom: 1px solid var(--dark-border);">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : 'https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-1.2.1&auto=format&fit=crop&w=50&h=50&q=80' }}" 
                                                 class="rounded" style="width: 50px; height: 50px; object-fit: cover; border: 1px solid var(--dark-border);">
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $item->product->name }}</h6>
                                            <small class="text-muted">{{ $item->product->category }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end fw-bold" style="color: var(--neon-yellow);">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Subtotal:</td>
                                <td class="text-end">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Ongkir:</td>
                                <td class="text-end">Rp 15.000</td>
                            </tr>
                            <tr style="border-top: 2px solid var(--neon-blue);">
                                <td colspan="3" class="text-end fw-bold" style="color: var(--neon-cyan);">TOTAL:</td>
                                <td class="text-end fw-bold price-tag">
                                    Rp {{ number_format($order->total_amount + 15000, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Payment Instructions -->
            @if($order->payment_method == 'transfer')
            <div class="neon-card p-4 mb-4" style="background: rgba(255, 240, 31, 0.05); border-color: var(--neon-yellow);">
                <h5 class="fw-bold mb-3" style="color: var(--neon-yellow);">
                    <i class="fas fa-university me-2"></i>Instruksi Pembayaran
                </h5>
                <p>Silakan transfer ke rekening berikut:</p>
                <div class="row">
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background: rgba(0, 0, 0, 0.3);">
                            <p class="mb-1"><strong>Bank:</strong> BCA</p>
                            <p class="mb-1"><strong>No. Rekening:</strong> 123 456 7890</p>
                            <p class="mb-0"><strong>Atas Nama:</strong> ElectroHub Store</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background: rgba(0, 0, 0, 0.3);">
                            <p class="mb-1"><strong>Bank:</strong> Mandiri</p>
                            <p class="mb-1"><strong>No. Rekening:</strong> 098 765 4321</p>
                            <p class="mb-0"><strong>Atas Nama:</strong> ElectroHub Store</p>
                        </div>
                    </div>
                </div>
                <p class="mt-3 text-muted small">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    Upload bukti transfer di menu konfirmasi pembayaran sebelum 24 jam.
                </p>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="text-center">
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('orders.print', $order) }}" target="_blank" class="btn btn-neon-blue">
                        <i class="fas fa-print me-2"></i> CETAK STRUK
                    </a>
                    <a href="{{ route('home') }}" class="btn" 
                       style="border: 1px solid var(--neon-purple); color: var(--neon-purple);">
                        <i class="fas fa-home me-2"></i> KE BERANDA
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-neon-pink">
                        <i class="fas fa-shopping-bag me-2"></i> BELANJA LAGI
                    </a>
                </div>
                
                @if($order->notes)
                <div class="mt-4 p-3 rounded" style="background: rgba(11, 240, 252, 0.1); border: 1px solid var(--neon-blue);">
                    <h6 class="fw-bold mb-2" style="color: var(--neon-blue);">
                        <i class="fas fa-sticky-note me-2"></i>Catatan:
                    </h6>
                    <p class="mb-0">{{ $order->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection