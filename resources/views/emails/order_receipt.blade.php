<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial; background:#f5f5f5; padding:20px">

<div style="max-width:600px; margin:auto; background:white; padding:20px; border-radius:10px">

    <h2>Ringkasan Pesanan</h2>

    <p><strong>Order ID:</strong> {{ $order->order_code }}</p>
    <p><strong>Tanggal:</strong> {{ $order->order_date }}</p>
    <p><strong>Status:</strong> Selesai</p>

    <hr>

    <h3>Detail Produk</h3>

    @foreach($order->items as $item)
        <div style="margin-bottom:10px">
            <strong>{{ $item->product->name }}</strong> <br>
            Qty: {{ $item->quantity }} <br>
            Harga: Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
        </div>
    @endforeach

    <hr>

    <h3>Total Pembayaran</h3>
    <p style="font-size:18px; font-weight:bold;">
        Rp {{ number_format($order->total_price, 0, ',', '.') }}
    </p>

    <hr>

    <h3>Alamat Pengiriman</h3>
    <p>
        {{ $order->receiver_name }} <br>
        {{ $order->receiver_phone }} <br>
        {{ $order->receiver_address }} <br>
        {{ $order->city->name }}
    </p>

    <br><br>

    <p style="color:#888; font-size:12px;">
        Terima kasih telah berbelanja di {{ $order->vendor->name }}.
    </p>

</div>

</body>
</html>
