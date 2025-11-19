@extends('layouts.customer')

@section('title', 'Checkout')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-6xl mx-auto px-4">

        {{-- Heading --}}
        <h2 class="text-2xl font-semibold mb-6">Checkout 🧾</h2>

        {{-- ============ FORM ACTION DIBEDAKAN CART / BUY NOW ============ --}}
        @if($buyNowProduct)
            <form method="POST" action="{{ route('customer.checkout.buynow.process', $buyNowProduct->id) }}" id="checkoutForm"
                  class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @else
            <form method="POST" action="{{ route('customer.checkout.store') }}" id="checkoutForm"
                  class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @endif
            @csrf

            {{-- ==== FIX: quantity wajib dikirim saat Buy Now ==== --}}
            @if($buyNowProduct)
                <input type="hidden" name="quantity" value="{{ $quantity }}">
            @endif
            {{-- ======================== END FIX ======================== --}}

            {{-- ======================== KIRI ======================== --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- Produk Dipesan --}}
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold mb-4">Produk Dipesan</h3>

                    <div class="divide-y divide-gray-100">
                        @if($buyNowProduct)
                            <div class="flex items-center justify-between py-3">
                                {{-- LEFT --}}
                                <div class="flex items-center gap-4">
                                    @if ($buyNowProduct->image)
                                        <img src="{{ asset('storage/'.$buyNowProduct->image) }}"
                                             class="w-14 h-14 rounded-xl object-cover">
                                    @else
                                        <div class="w-14 h-14 bg-gray-200 rounded-xl"></div>
                                    @endif

                                    <div>
                                        <p class="font-medium text-gray-800">{{ $buyNowProduct->name }}</p>
                                        <p class="text-gray-500 text-sm">
                                            Rp{{ number_format($buyNowProduct->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                {{-- RIGHT --}}
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">x{{ $quantity ?? 1 }}</p>
                                    <p class="font-semibold text-gray-800">
                                        Rp{{ number_format($buyNowProduct->price * ($quantity ?? 1), 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @else
                            @foreach ($items as $item)
                                <div class="flex items-center justify-between py-3">
                                    {{-- LEFT --}}
                                    <div class="flex items-center gap-4">
                                        @if ($item->product && $item->product->image)
                                            <img src="{{ asset('storage/'.$item->product->image) }}"
                                                 class="w-14 h-14 rounded-xl object-cover">
                                        @else
                                            <div class="w-14 h-14 bg-gray-200 rounded-xl"></div>
                                        @endif

                                        <div>
                                            <p class="font-medium text-gray-800">{{ $item->product->name }}</p>
                                            <p class="text-gray-500 text-sm">
                                                Rp{{ number_format($item->product->price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>

                                    {{-- RIGHT --}}
                                    <div class="text-right">
                                        <p class="text-sm text-gray-500">x{{ $item->quantity }}</p>
                                        <p class="font-semibold text-gray-800">
                                            Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <input type="hidden" name="selected_items[]" value="{{ $item->id }}">
                                </div>
                            @endforeach
                        @endif
                    </div>

                    {{-- ================= Group Toko / Vendor ================= --}}
                    @php
                        $userCityId = auth()->user()->city_id;

                        if($buyNowProduct) {
                            $vendorsGrouped = collect([$buyNowProduct]);
                        } else {
                            $vendorsGrouped = $items->groupBy(fn($item) => $item->product->vendor_id);
                        }
                    @endphp

                    <div class="mt-4 text-sm text-gray-500">
                        @foreach($vendorsGrouped as $vendorId => $vendorItems)
                            @php
                                if($buyNowProduct) {
                                    $vendor = $buyNowProduct->vendor;
                                } else {
                                    $vendor = $vendorItems->first()->product->vendor;
                                }
                                $canCOD = $vendor->city_id == $userCityId;
                            @endphp
                            <div>
                                📦 {{ $vendor->name }} - Dikirim dari: {{ $vendor->city->name }}
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Alamat Pengiriman --}}
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold mb-4">Alamat Pengiriman 📦</h3>
                    {{-- Nama Penerima --}}
                    <label class="block mb-2 font-medium text-gray-700">Nama Penerima</label>
                    <input type="text" name="receiver_name" id="receiver_name"
                        class="w-full border border-gray-200 rounded-xl p-3 text-gray-700
                                focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        value="{{ auth()->user()->name }}"
                        required>
                    
                    {{-- Nomor telp --}}
                    <label class="block mb-2 font-medium text-gray-700">No. Telepon</label>
                    <input type="text" name="receiver_phone" id="receiver_phone"
                        class="w-full border border-gray-200 rounded-xl p-3 text-gray-700
                                focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        value="{{ auth()->user()->phone }}"
                        required>


                    {{-- Kota --}}
                    <label class="block mb-2 font-medium text-gray-700">Kota</label>
                    <select name="city_id" id="city_id"
                            class="w-full border border-gray-200 rounded-xl p-3 text-gray-700
                                   focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}"
                                {{ $city->id == auth()->user()->city_id ? 'selected' : '' }}>
                                {{ $city->name }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Alamat --}}
                    <textarea name="address" id="address"
                        class="w-full border border-gray-200 rounded-xl p-3 text-gray-700
                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition mt-4"
                        rows="3"
                        placeholder="Masukkan alamat pengiriman..."
                        required>{{ auth()->user()->address ?? '' }}</textarea>

                    <p class="text-sm text-gray-500 mt-2">
                        Pastikan alamat benar agar pesanan sampai dengan lancar.
                    </p>
                </div>

                {{-- Metode Pembayaran --}}
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold mb-4">Metode Pembayaran 💳</h3>

                    <div class="space-y-4">
                        {{-- COD --}}
                        <label class="flex items-start gap-3 cursor-pointer relative" id="codLabel" title="">
                            <input type="radio" name="payment_method" value="cod"
                                   id="codRadio"
                                   class="accent-blue-600 h-4 w-4 mt-1" required>
                            <div id="codText">
                                <p class="font-medium">Cash on Delivery (COD)</p>
                                <p class="text-sm">Bayar saat barang diterima.</p>
                            </div>
                        </label>

                        {{-- Transfer / Debit --}}
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="radio" name="payment_method" value="debit"
                                   class="accent-blue-600 h-4 w-4 mt-1" required>
                            <div>
                                <p class="font-medium text-gray-800">Transfer / Debit</p>
                                <p class="text-sm text-gray-500">Pembayaran via transfer bank.</p>
                            </div>
                        </label>
                    </div>
                </div>

            </div>

            {{-- ======================== KANAN ======================== --}}
            <div class="bg-white rounded-2xl shadow p-6 h-fit sticky top-20">
                <h3 class="text-xl font-semibold mb-4">Ringkasan Pembayaran</h3>

                @php
                    if($buyNowProduct) {
                        $total = $buyNowProduct->price * ($quantity ?? 1);
                        $totalQuantity = $quantity ?? 1;
                    } else {
                        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);
                        $totalQuantity = $items->sum('quantity');
                    }
                @endphp

                <div class="space-y-2 text-gray-600">
                    <div class="flex justify-between">
                        <span>Jumlah Barang</span>
                        <span>{{ $totalQuantity }}</span>
                    </div>

                    <div class="flex justify-between font-medium text-gray-800">
                        <span>Total Pembayaran</span>
                        <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <hr class="my-4">

                <input type="hidden" name="total" value="{{ $total }}">

                <button type="submit"
                        class="w-full bg-blue-600 text-white py-3 rounded-xl
                               hover:bg-blue-700 font-medium transition">
                    Buat Pesanan
                </button>
            </div>

        </form>
    </div>
</div>


<script>
    document.getElementById('checkoutForm').addEventListener('submit', (event) => {
        const address = document.getElementById('address').value.trim();
        if (!address) {
            alert('Alamat pengiriman wajib diisi.');
            event.preventDefault();
        }
    });

    // ================= COD otomatis =================
    const citySelect = document.getElementById('city_id');
    const codRadio = document.getElementById('codRadio');
    const codLabel = document.getElementById('codLabel');
    const codText = document.getElementById('codText');

    const vendors = @json(
        ($buyNowProduct ? [
            ['vendor_name' => $buyNowProduct->vendor->name, 'city_id' => $buyNowProduct->vendor->city_id]
        ] : $items->map(fn($i) => [
            'vendor_name' => $i->product->vendor->name,
            'city_id' => $i->product->vendor->city_id
        ])->unique())
    );

    function updateCOD() {
        const selectedCityId = parseInt(citySelect.value);
        const canCOD = vendors.every(v => v.city_id === selectedCityId);

        codRadio.disabled = !canCOD;
        codText.classList.toggle('text-gray-400', !canCOD);
        codLabel.title = canCOD
            ? 'COD tersedia untuk semua vendor.'
            : 'COD hanya tersedia jika semua vendor berada di kota yang sama dengan alamat pengiriman.';

        if (canCOD) codRadio.checked = true;
    }

    updateCOD();
    citySelect.addEventListener('change', updateCOD);
</script>
@endsection
