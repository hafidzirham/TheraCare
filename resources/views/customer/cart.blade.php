@extends('layouts.customer')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-6xl mx-auto px-4">

        <h2 class="text-2xl font-semibold mb-6">Keranjang Belanja 🛒</h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- LEFT: ITEMS --}}
            <div class="lg:col-span-2 space-y-4">

                {{-- Header --}}
                <div class="bg-white rounded-2xl shadow p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="selectAll" class="h-4 w-4 accent-blue-600">
                        <span class="text-gray-700 font-medium">
                            Pilih Semua ({{ $items->count() }})
                        </span>
                    </div>
                </div>

                {{-- Items --}}
                @forelse ($items as $item)
                    @php
                        $stock = $item->product->stock ?? 0;
                        $reachedMax = $item->quantity >= $stock;
                    @endphp

                <div class="cart-item bg-white rounded-2xl shadow-sm hover:shadow-md transition p-4 flex gap-4 items-center">

                    {{-- Checkbox --}}
                    <input type="checkbox"
                        class="cart-checkbox h-5 w-5 accent-blue-600 mt-1"
                        value="{{ $item->id }}"
                        data-price="{{ $item->product->price }}"
                        data-qty="{{ $item->quantity }}">

                    {{-- Image --}}
                    <img src="{{ asset('storage/' . $item->product->image) }}"
                        class="w-24 h-24 rounded-xl object-cover shadow-sm">

                    <div class="flex-1">

                        {{-- Product name --}}
                        <p class="font-semibold text-gray-900 text-base leading-tight">
                            {{ $item->product->name }}
                        </p>

                        {{-- Price --}}
                        <p class="text-blue-600 font-bold text-lg mt-1">
                            Rp{{ number_format($item->product->price, 0, ',', '.') }}
                        </p>

                        {{-- Stock --}}
                        <p class="text-sm text-gray-500 mt-1">
                            Stok : <span class="font-semibold">{{ $stock }}</span>
                        </p>

                        <div class="flex items-center gap-3 mt-2">
                            <!-- MINUS -->
                            <button 
                                type="button"
                                class="minus w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center 
                                text-xl font-semibold {{ $stock == 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                {{ $stock == 0 ? 'disabled' : '' }}>
                                −
                            </button>

                            <!-- INPUT -->
                            <input type="number"
                                class="qty-input w-14 text-center bg-transparent font-semibold outline-none"
                                min="1"
                                max="{{ $stock }}"
                                value="{{ $item->quantity }}"
                                data-id="{{ $item->id }}">
                                
                            <!-- PLUS -->
                            <button 
                                type="button"
                                class="plus w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center 
                                text-xl font-semibold {{ $reachedMax ? 'opacity-50 cursor-not-allowed' : '' }}"
                                {{ $reachedMax ? 'disabled' : '' }}>
                                +
                            </button>

                        </div>

                    </div>

                    {{-- Delete button --}}
                    <form method="POST" action="{{ route('customer.cart.remove', $item->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 font-medium hover:text-red-600 text-sm">
                            Hapus
                        </button>
                    </form>

                </div>

                @empty
                    <div class="bg-white rounded-2xl shadow p-10 text-center text-gray-500">
                        <img src="{{ asset('assets/cart.png') }}" class="w-32 mx-auto opacity-70 mb-3">
                        Keranjang kamu kosong.
                    </div>
                @endforelse

            </div>

            {{-- RIGHT: SUMMARY --}}
            <div class="bg-white rounded-2xl shadow p-6 h-fit sticky top-20">

                <h3 class="text-xl font-semibold mb-4">Ringkasan Belanja</h3>

                <div class="space-y-2 text-gray-700">
                    <div class="flex justify-between">
                        <span>Jumlah Barang</span>
                        <span id="totalQty">0</span>
                    </div>

                    <div class="flex justify-between font-semibold">
                        <span>Total</span>
                        <span id="totalPrice">Rp0</span>
                    </div>
                </div>

                <hr class="my-4">

                <form id="checkoutForm" action="{{ route('customer.checkout.index') }}" method="GET">
                    {{-- hidden input array akan dibuat via JS --}}
                    <div class="space-y-2">
                        <button id="checkoutBtn"
                            type="submit"
                            class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold transition opacity-40 cursor-not-allowed"
                            disabled>
                            Checkout
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Recommendations --}}
    @if($recommendations->count() > 0)
    <div class="mt-12 max-w-6xl mx-auto px-4">

        <h3 class="text-xl font-semibold mb-4">Rekomendasi Untuk Kamu</h3>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

            @foreach($recommendations as $product)
                <a href="{{ route('product-detail', $product->id) }}"
                class="bg-white rounded-xl shadow hover:shadow-lg transition p-3">

                    <img src="{{ asset('storage/' . $product->image) }}"
                        class="w-full h-36 object-cover rounded-lg">

                    <p class="mt-2 font-semibold text-gray-800 line-clamp-2">
                        {{ $product->name }}
                    </p>

                    <p class="text-blue-600 font-bold mt-1">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </a>
            @endforeach

        </div>
    </div>
    @endif
</div>

{{-- styles --}}
<style>
.qty-input::-webkit-inner-spin-button,
.qty-input::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
.qty-input {
    -moz-appearance: textfield;
}
</style>

{{-- JS --}}
<script>
const formatIDR = n => 'Rp' + n.toLocaleString('id-ID');

function updateSummary() {
    let totalQty = 0;
    let totalPrice = 0;

    document.querySelectorAll('.cart-checkbox:checked').forEach(cb => {
        const itemDiv = cb.closest('.cart-item');
        const qty = parseInt(itemDiv.querySelector('.qty-input').value);
        const price = parseInt(cb.dataset.price);
        totalQty += qty;
        totalPrice += price * qty;
    });

    document.getElementById('totalQty').textContent = totalQty;
    document.getElementById('totalPrice').textContent = formatIDR(totalPrice);

    const btn = document.getElementById('checkoutBtn');
    if (totalQty > 0) {
        btn.disabled = false;
        btn.classList.remove('opacity-40','cursor-not-allowed');
        btn.classList.add('hover:bg-blue-700');
    } else {
        btn.disabled = true;
        btn.classList.add('opacity-40','cursor-not-allowed');
        btn.classList.remove('hover:bg-blue-700');
    }
}

document.querySelectorAll('.cart-checkbox').forEach(cb => cb.addEventListener('change', updateSummary));
document.getElementById('selectAll').addEventListener('change', e => {
    document.querySelectorAll('.cart-checkbox').forEach(cb => cb.checked = e.target.checked);
    updateSummary();
});

document.querySelectorAll(".cart-item").forEach(item => {
    const minus = item.querySelector(".minus");
    const plus = item.querySelector(".plus");
    const input = item.querySelector(".qty-input");
    const maxStock = parseInt(input.getAttribute("max")) || 9999;

    function syncButtons() {
        const val = parseInt(input.value) || 1;
        minus.disabled = val <= 1;
        plus.disabled = val >= maxStock;

        minus.classList.toggle("opacity-50", minus.disabled);
        minus.classList.toggle("cursor-not-allowed", minus.disabled);
        plus.classList.toggle("opacity-50", plus.disabled);
        plus.classList.toggle("cursor-not-allowed", plus.disabled);
    }

    plus.addEventListener("click", () => {
        let val = parseInt(input.value) || 1;
        if (val < maxStock) input.value = val + 1;
        syncButtons();
        updateSummary();
    });

    minus.addEventListener("click", () => {
        let val = parseInt(input.value) || 1;
        if (val > 1) input.value = val - 1;
        syncButtons();
        updateSummary();
    });

    input.addEventListener("input", () => {
        let val = parseInt(input.value);
        if (isNaN(val) || val < 1) val = 1;
        if (val > maxStock) val = maxStock;
        input.value = val;
        syncButtons();
        updateSummary();
    });

    syncButtons();
});

document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const selected = [];
    document.querySelectorAll('.cart-checkbox:checked').forEach(cb => selected.push(cb.value));

    if (selected.length === 0) {
        e.preventDefault();
        alert('Pilih minimal 1 item untuk checkout.');
        return;
    }

    // hapus hidden lama
    document.querySelectorAll('input[name="selected_items[]"]').forEach(el => el.remove());

    // buat input baru
    selected.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name='selected_items[]';
        input.value = id;
        this.appendChild(input);
    });
});
</script>
@endsection
