@extends('layouts.customer')

@section('title', 'Ringkasan Pesanan - ' . $order->order_code)

@section('content')
<div class="max-w-3xl mx-auto mt-4 sm:mt-8 bg-white p-4 sm:p-6 rounded-xl shadow">

    {{-- HEADER --}}
    <h2 class="text-xl sm:text-2xl font-bold mb-4">Ringkasan Pesanan</h2>

    {{-- ORDER INFO --}}
    <div class="border-b pb-4 mb-4 text-sm sm:text-base">
        <div class="text-base sm:text-lg font-semibold">
            Order #{{ $order->order_code }}
        </div>

        <div class="text-gray-600">
            Tanggal: {{ $order->order_date }}
        </div>

        <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs sm:text-sm
            @if($order->order_status == 'tertunda') bg-yellow-100 text-yellow-700
            @elseif($order->order_status == 'menunggu_pembayaran') bg-blue-100 text-blue-700
            @elseif($order->order_status == 'diproses') bg-purple-100 text-purple-700
            @elseif($order->order_status == 'dalam_perjalanan') bg-orange-100 text-orange-700
            @elseif($order->order_status == 'selesai') bg-green-100 text-green-700
            @elseif($order->order_status == 'dibatalkan') bg-red-100 text-red-700
            @endif">
            {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
        </span>
    </div>

    {{-- ITEMS --}}
    <h3 class="text-lg font-bold mb-2">Detail Produk</h3>

    <div class="space-y-3 mb-6">
        @foreach($order->items as $item)
        <div class="flex justify-between border-b pb-3 text-sm sm:text-base">
            <div>
                <div class="font-medium">{{ $item->product->name }}</div>
                <div class="text-gray-500 text-xs sm:text-sm">Qty: {{ $item->quantity }}</div>
            </div>

            <div class="font-semibold">
                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
            </div>
        </div>
        @endforeach
    </div>

    {{-- TOTAL --}}
    <div class="border-t pt-4 mt-4 flex justify-between text-lg font-bold">
        <span>Total</span>
        <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
    </div>

    {{-- SHIPPING --}}
    <h3 class="text-lg font-bold mt-6 mb-2">Alamat Pengiriman</h3>

    <div class="text-gray-700 leading-relaxed text-sm sm:text-base">
        {{ $order->receiver_name ?: $order->customer->name }} <br>
        {{ $order->receiver_phone ?: $order->customer->phone }} <br>
        {{ $order->receiver_address ?: $order->customer->address }} <br>
        {{ $order->city->name ?? ($order->customer->city->name ?? '-') }}
    </div>

    {{-- VENDOR SIGN --}}
    <div class="mt-10 text-right">
        <div class="text-xs sm:text-sm text-gray-500">Signed by</div>
        <div class="font-semibold text-base sm:text-lg mt-1">
            {{ $order->vendor->name }}
        </div>
    </div>

    {{-- CANCEL BUTTON --}}
    @if(!in_array($order->order_status, ['dalam_perjalanan','selesai','dibatalkan']))
    <form action="{{ route('customer.orders.cancel', $order->id) }}" method="POST" class="mt-6">
        @csrf
        <button
            onclick="return confirm('Batalkan pesanan ini?')"
            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg w-full sm:w-auto text-sm sm:text-base">
            Batalkan Pesanan
        </button>
    </form>
    @endif


    {{-- FEEDBACK SECTION --}}
    @if($order->order_status == 'selesai')
    <div class="mt-12 pt-8 border-t">

        <h3 class="text-xl font-semibold mb-4">Feedback</h3>

        {{-- Jika feedback sudah ada --}}
        @if($order->feedback)
            <div class="bg-gray-50 p-4 rounded-xl border">
                <div class="flex items-center gap-1 mb-2 text-yellow-500">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $order->feedback->rating) ★ @else ☆ @endif
                    @endfor
                </div>

                <div class="text-gray-700 whitespace-pre-line">
                    {{ $order->feedback->message }}
                </div>

                <div class="text-sm text-gray-400 mt-2">
                    Diberikan pada {{ $order->feedback->created_at->format('d M Y') }}
                </div>
            </div>

        {{-- Jika belum ada feedback --}}
        @else
            <form action="{{ route('customer.orders.feedback.store', $order->id) }}"
                method="POST"
                class="space-y-4 bg-gray-50 p-5 border rounded-xl">
                @csrf

                <label class="font-medium">Rating</label>
                <div class="flex gap-2 text-2xl cursor-pointer">
                    @for($i = 1; $i <= 5; $i++)
                    <label>
                        <input type="radio" name="rating" value="{{ $i }}" class="hidden">
                        <span class="star text-gray-400 hover:text-yellow-500">★</span>
                    </label>
                    @endfor
                </div>

                <label class="font-medium">Komentar</label>
                <textarea name="message" class="w-full border rounded-lg p-3" rows="4"
                        placeholder="Bagaimana pengalaman Anda?"></textarea>

                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Kirim Feedback
                </button>
            </form>

            <script>
                document.querySelectorAll('input[name="rating"]').forEach((radio, idx) => {
                    radio.addEventListener('change', () => {
                        document.querySelectorAll('.star').forEach((s, i) => {
                            s.classList.toggle('text-yellow-500', i <= idx);
                            s.classList.toggle('text-gray-400', i > idx);
                        });
                    });
                });
            </script>

        @endif

    </div>
    @endif

</div>
@endsection
