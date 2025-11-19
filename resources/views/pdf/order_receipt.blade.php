<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 13px;
            color: #333;
        }

        .container {
            width: 100%;
            padding: 20px;
            border: 1px solid #ccc;
        }

        h2 {
            margin-bottom: 5px;
        }

        h3 {
            margin-top: 20px;
            margin-bottom: 8px;
        }

        .item {
            padding: 8px 0;
            border-bottom: 1px solid #e2e2e2;
        }

        .total {
            font-size: 18px;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            font-size: 11px;
            color: #777;
            text-align: center;
        }

    </style>
</head>
<body>

<div class="container">

    <h2>Ringkasan Pesanan</h2>

    <p><strong>Order ID:</strong> {{ $order->order_code }}</p>
    <p><strong>Tanggal:</strong> {{ $order->order_date }}</p>
    <p><strong>Status:</strong> Selesai</p>

    <h3>Detail Produk</h3>

    @foreach($order->items as $item)
        <div class="item">
            <strong>{{ $item->product->name }}</strong><br>
            Qty: {{ $item->quantity }}<br>
            Harga: Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
        </div>
    @endforeach

    <h3>Total Pembayaran</h3>
    <p class="total">
        Rp {{ number_format($order->total_price, 0, ',', '.') }}
    </p>

    <h3>Alamat Pengiriman</h3>
    <p>
        {{ $order->receiver_name }} <br>
        {{ $order->receiver_phone }} <br>
        {{ $order->receiver_address }} <br>
        {{ $order->city->name }}
    </p>

    <div class="footer">
        Terima kasih telah berbelanja di {{ $order->vendor->name }}.
    </div>

</div>

</body>
</html>
