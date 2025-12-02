<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $order->order_number }} - ElectroHub</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            background: #0a0a0f;
            color: #e0e0ff;
            padding: 20px;
        }
        
        .receipt {
            max-width: 400px;
            margin: 0 auto;
            background: linear-gradient(145deg, #12121f 0%, #0a0a0f 100%);
            border: 2px solid #0ff0fc;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 0 30px rgba(11, 240, 252, 0.3);
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px dashed #bc13fe;
        }
        
        .header h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(45deg, #0ff0fc, #bc13fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 0.9rem;
            color: #a0a0ff;
            margin-bottom: 3px;
        }
        
        .order-info {
            margin-bottom: 20px;
            padding: 15px;
            background: rgba(188, 19, 254, 0.1);
            border-radius: 8px;
            border-left: 4px solid #bc13fe;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        
        .info-label {
            color: #a0a0ff;
        }
        
        .info-value {
            font-weight: 600;
            color: #0ff0fc;
        }
        
        .items-table {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
        }
        
        .items-table th {
            text-align: left;
            padding: 10px 5px;
            border-bottom: 1px solid #2a2a3c;
            color: #0ff0fc;
            font-size: 0.9rem;
        }
        
        .items-table td {
            padding: 8px 5px;
            border-bottom: 1px solid #2a2a3c;
            font-size: 0.85rem;
        }
        
        .items-table .text-right {
            text-align: right;
        }
        
        .items-table .text-center {
            text-align: center;
        }
        
        .total-section {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px dashed #bc13fe;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        
        .grand-total {
            font-size: 1.2rem;
            font-weight: 700;
            color: #fff01f;
            text-shadow: 0 0 10px rgba(255, 240, 31, 0.5);
        }
        
        .footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px dashed #2a2a3c;
            font-size: 0.8rem;
            color: #a0a0ff;
        }
        
        .neon-text {
            color: #0ff0fc;
            text-shadow: 0 0 5px currentColor;
        }
        
        .neon-border {
            border: 1px solid #bc13fe;
            box-shadow: 0 0 10px #bc13fe;
        }
        
        @media print {
            body {
                background: white;
                color: black;
            }
            
            .receipt {
                border: 1px solid #000;
                box-shadow: none;
                max-width: 100%;
            }
            
            .header h1 {
                -webkit-text-fill-color: black;
                background: none;
            }
            
            .neon-text {
                color: black;
                text-shadow: none;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt">
        <div class="header">
            <h1><i class="fas fa-bolt"></i> ELECTROHUB</h1>
            <p class="neon-text">Toko Elektronik Neon</p>
            <p>Jl. Teknologi No. 123, Cyber City</p>
            <p>Telp: (021) 1234-5678</p>
            <p>www.electrohub.com</p>
        </div>
        
        <div class="order-info">
            <div class="info-row">
                <span class="info-label">No. Pesanan:</span>
                <span class="info-value">{{ $order->order_number }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal:</span>
                <span class="info-value">{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Kasir:</span>
                <span class="info-value">SYSTEM</span>
            </div>
            <div class="info-row">
                <span class="info-label">Status:</span>
                <span class="info-value" style="color: #10b981;">{{ strtoupper($order->status) }}</span>
            </div>
        </div>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th>ITEM</th>
                    <th class="text-center">QTY</th>
                    <th class="text-right">HARGA</th>
                    <th class="text-right">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-right neon-text">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="total-section">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="total-row">
                <span>Biaya Pengiriman:</span>
                <span>Rp 15.000</span>
            </div>
            <div class="total-row grand-total">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($order->total_amount + 15000, 0, ',', '.') }}</span>
            </div>
        </div>
        
        <div class="order-info">
            <div class="info-row">
                <span class="info-label">Nama:</span>
                <span class="info-value">{{ $order->customer_name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Telepon:</span>
                <span class="info-value">{{ $order->customer_phone }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Pembayaran:</span>
                <span class="info-value">{{ strtoupper($order->payment_method) }}</span>
            </div>
        </div>
        
        <div class="footer">
            <p><strong>Terima kasih telah berbelanja di ElectroHub!</strong></p>
            <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
            <p>Simpan struk ini sebagai bukti pembelian</p>
            <p>=== TTD ===</p>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        setTimeout(() => {
            window.close();
        }, 3000);
    </script>
</body>
</html>