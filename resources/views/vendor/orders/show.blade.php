@extends('layouts.vendor')

@section('title', 'Detail Pesanan')

@section('content')

<div class="p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">
            Detail Pesanan #{{ $order->order_code }}
        </h1>

        <a href="{{ route('vendor.orders.index') }}"
            class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-black transition">
            ← Kembali
        </a>
    </div>

    {{-- CARD WRAPPER --}}
    <div class="bg-white shadow-lg rounded-xl p-6 space-y-6">

        {{-- TOP SUMMARY --}}
        <div class="flex justify-between items-start">

            <div>
                <p class="text-sm text-gray-500">Tanggal Pesanan</p>
                <p class="font-semibold text-gray-800">
                    {{ $order->created_at->format('d M Y H:i') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status</p>

                @php
                    $statusColor = [
                        'tertunda' => 'bg-yellow-100 text-yellow-700',
                        'menunggu_pembayaran' => 'bg-blue-100 text-blue-700',
                        'diproses' => 'bg-purple-100 text-purple-700',
                        'dalam_perjalanan' => 'bg-orange-100 text-orange-700',
                        'selesai' => 'bg-green-100 text-green-700',
                        'dibatalkan' => 'bg-red-100 text-red-700',
                    ];
                @endphp

                <span class="px-2 py-1 rounded text-sm {{ $statusColor[$order->order_status] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                </span>
            </div>

        </div>

        <hr>

        {{-- CUSTOMER INFO --}}
        <div>
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Informasi Pemesan</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <p class="text-sm text-gray-500">Nama Penerima</p>
                    <p class="font-medium">{{ $order->receiver_name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Telepon</p>
                    <p class="font-medium">{{ $order->receiver_phone }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Alamat</p>
                    <p class="font-medium">{{ $order->receiver_address }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Kota</p>
                    <p class="font-medium">{{ $order->city?->name }}</p>
                </div>

            </div>
        </div>

        <hr>

        {{-- LIST PRODUK --}}
        <div>
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Daftar Produk</h2>

            <div class="border rounded-lg overflow-hidden">

                <table class="w-full text-left">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3 w-24">Jumlah</th>
                            <th class="px-4 py-3 w-32">Harga</th>
                            <th class="px-4 py-3 w-32">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($order->items as $item)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-3">
                                {{ $item->product->name }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $item->quantity }}
                            </td>
                            <td class="px-4 py-3">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 font-semibold">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>

        </div>

        <hr>

        {{-- TOTAL --}}
        <div class="flex justify-end">
            <div class="text-right">
                <p class="text-gray-600 text-sm">Total Pembayaran</p>
                <p class="text-2xl font-bold text-gray-900">
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </p>
                <p class="text-gray-500 text-sm mt-1">
                    Metode: {{ strtoupper($order->payment_method) }}
                </p>
            </div>
        </div>

        <hr>

        {{-- SIGNATURE --}}
        <div class="mt-6 pt-6">
            <p class="text-gray-500 text-sm">Ditandatangani oleh Vendor</p>

            <div class="mt-2 italic text-gray-800 font-semibold text-xl">
                — {{ $order->vendor?->name ?? 'Vendor' }}
            </div>
        </div>

        {{-- ACTIONS --}}
        <div class="text-right mt-6">
            @if(!in_array($order->order_status, ['selesai', 'dibatalkan']))
                <form action="{{ route('vendor.orders.updateStatus', $order) }}" method="POST" class="inline-block">
                    @csrf
                    <select name="status" class="border px-3 py-2 rounded text-sm" onchange="this.form.submit()">
                        @foreach(['menunggu_pembayaran','diproses','dalam_perjalanan','selesai','dibatalkan'] as $st)
                            <option value="{{ $st }}" {{ $order->order_status === $st ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_',' ', $st)) }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>

    </div>
</div>

@endsection
