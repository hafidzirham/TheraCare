@extends('layouts.customer')

@section('title', $product->name)
@section('content')

<style>
    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    input[type=number] { -moz-appearance: textfield; }
</style>

<div class="max-w-6xl mx-auto p-4 sm:p-6 space-y-6">

    {{-- Breadcrumb --}}
    <nav class="text-xs sm:text-sm text-gray-500">
        <a href="{{ route('home') }}" class="hover:underline">Beranda</a> /
        <a href="{{ route('product-detail', $product) }}" class="hover:underline">Produk</a> /
        <span class="text-gray-700">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">

        {{-- Gambar Produk --}}
        <div class="bg-white rounded-2xl shadow overflow-hidden">
            @if($product->image && file_exists(public_path('storage/' . $product->image)))
                <img src="{{ asset('storage/' . $product->image) }}"
                     alt="{{ $product->name }}"
                     class="w-full h-64 sm:h-80 md:h-[420px] object-cover">
            @else
                <div class="w-full h-64 sm:h-80 md:h-[420px] bg-gray-100 flex items-center justify-center text-gray-400">
                    Tidak ada gambar
                </div>
            @endif
        </div>

        {{-- Detail Produk --}}
        <div class="flex flex-col space-y-4">

            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $product->name }}</h1>

            <p class="text-2xl sm:text-3xl font-semibold text-blue-600 tracking-tight">
                Rp{{ number_format($product->price, 0, ',', '.') }}
            </p>

            {{-- Tag info --}}
            <div class="flex flex-wrap gap-2 text-gray-500 text-xs sm:text-sm mt-1">
                <span class="px-3 py-1 bg-gray-100 rounded-full">{{ $product->category->category_name ?? '-' }}</span>
                <span class="px-3 py-1 bg-gray-100 rounded-full">Vendor: {{ $product->vendor->name ?? '-' }}</span>
                <span class="px-3 py-1 bg-gray-100 rounded-full">Kota: {{ $product->vendor->city->name ?? '-' }}</span>
            </div>

            {{-- Deskripsi --}}
            <div class="text-gray-600 mt-4 space-y-1">
                <h2 class="font-semibold text-gray-800 text-lg">Deskripsi Produk</h2>
                <p class="whitespace-pre-line leading-relaxed text-sm sm:text-base">
                    {{ $product->description }}
                </p>
            </div>

            {{-- Stock --}}
            @if($product->stock > 0)
            <div class="mt-4 space-y-4">

                {{-- Quantity --}}
                <div class="flex items-center gap-3 sm:gap-4 flex-wrap">
                    <span class="text-gray-700 font-medium text-sm sm:text-base">Jumlah</span>

                    <div class="flex items-center rounded-xl border border-gray-300 overflow-hidden shadow-sm">
                        <button type="button" onclick="changeQty(-1)"
                            class="px-4 sm:px-5 py-2 bg-gray-50 hover:bg-gray-100 transition text-lg font-semibold">
                            -
                        </button>

                        <input id="quantity" type="number"
                               value="1" min="1" max="{{ $product->stock }}"
                               class="w-14 sm:w-20 text-center text-lg font-semibold text-gray-800 focus:outline-none border-x border-gray-300" />

                        <button type="button" onclick="changeQty(1)"
                            class="px-4 sm:px-5 py-2 bg-gray-50 hover:bg-gray-100 transition text-lg font-semibold">
                            +
                        </button>
                    </div>

                    <span class="text-xs sm:text-sm text-gray-500">
                        Tersisa {{ $product->stock }}
                    </span>
                </div>

                {{-- Tombol --}}
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">

                    {{-- Keranjang --}}
                    <form action="{{ route('customer.cart.add') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" id="qtyCart" value="1">

                        <button type="submit"
                            class="w-full border border-blue-600 text-blue-600 py-3 rounded-xl 
                                   transition font-semibold text-base sm:text-lg hover:bg-blue-50 shadow-sm">
                            + Keranjang
                        </button>
                    </form>

                    {{-- Beli Sekarang --}}
                    <form action="{{ route('customer.checkout.buynow.form', $product->id) }}" method="GET" class="flex-1">
                        @csrf
                        <input type="hidden" name="quantity" id="qtyBuyNow" value="1">

                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl 
                                   transition font-semibold text-base sm:text-lg shadow">
                            Beli Sekarang
                        </button>
                    </form>

                </div>
            </div>

            @else
                <button class="bg-gray-400 text-white px-6 py-3 rounded-xl cursor-not-allowed mt-2 text-lg w-full">
                    Stok Habis
                </button>
            @endif
        </div>
    </div>

    {{-- Ulasan --}}
    @if($product->feedback->count() > 0)
    <div class="mt-10 bg-white rounded-2xl shadow p-4 sm:p-6">
        <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-4 sm:mb-6">Ulasan Pelanggan</h2>

        <div class="space-y-4 sm:space-y-5">

            @foreach($product->feedback as $fb)
            <div class="flex items-start gap-3 sm:gap-4 p-3 sm:p-4 border border-gray-200 rounded-xl hover:shadow-md transition">

                {{-- Avatar --}}
                @php
                    $fullName = $fb->customer->name ?? '';
                    $initial = strtoupper(substr($fullName, 0, 1));
                    if (strlen($fullName) <= 2) {
                        $censoredName = $fullName[0] . '*';
                    } else {
                        $censoredName = substr($fullName, 0, 1) . str_repeat('*', strlen($fullName) - 2) . substr($fullName, -1);
                    }
                @endphp

                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-blue-100 text-blue-700 
                            flex items-center justify-center font-bold text-base sm:text-lg">
                    {{ $initial }}
                </div>

                <div class="flex-1 space-y-1">

                    <p class="font-semibold text-gray-800 text-xs sm:text-sm">{{ $censoredName }}</p>

                    {{-- Rating --}}
                    @if(!empty($fb->rating))
                    <div class="flex items-center text-yellow-500 text-xs sm:text-sm">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $fb->rating)
                                <span>★</span>
                            @else
                                <span class="text-gray-300">★</span>
                            @endif
                        @endfor
                    </div>
                    @endif

                    {{-- Pesan --}}
                    <p class="text-gray-600 text-xs sm:text-sm leading-relaxed">
                        {{ $fb->message }}
                    </p>

                    <p class="text-[10px] sm:text-xs text-gray-400">
                        {{ $fb->created_at->format('d M Y') }}
                    </p>
                </div>
            </div>
            @endforeach

        </div>
    </div>
    @endif
</div>

<script>
function changeQty(delta) {
    const input = document.getElementById('quantity');
    let val = parseInt(input.value) || 1;
    const maxStock = {{ $product->stock }};

    val += delta;
    if (val < 1) val = 1;
    if (val > maxStock) val = maxStock;

    input.value = val;
    syncQty(val);
}

function syncQty(val) {
    document.getElementById('qtyCart').value = val;
    document.getElementById('qtyBuyNow').value = val;
}

document.getElementById('quantity').addEventListener('input', function () {
    const maxStock = {{ $product->stock }};
    let val = parseInt(this.value) || 1;

    if (val < 1) val = 1;
    if (val > maxStock) val = maxStock;

    this.value = val;
    syncQty(val);
});
</script>

@endsection
