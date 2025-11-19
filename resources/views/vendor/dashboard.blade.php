@extends('layouts.vendor')

@section('title', 'Dashboard')
@section('content')
<div class="p-4 md:p-8">
    <h1 class="text-2xl md:text-3xl font-semibold text-gray-800 mb-6 md:mb-8">
        Dashboard Vendor
    </h1>

    <!-- Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-6 mb-8 md:mb-10">
        <div class="bg-white p-5 md:p-6 rounded-2xl shadow hover:shadow-md transition">
            <h3 class="text-xs md:text-sm text-gray-500 mb-2">Total Produk</h3>
            <p class="text-2xl md:text-3xl font-bold text-green-600">{{ $products }}</p>
        </div>

        <div class="bg-white p-5 md:p-6 rounded-2xl shadow hover:shadow-md transition">
            <h3 class="text-xs md:text-sm text-gray-500 mb-2">Total Pesanan</h3>
            <p class="text-2xl md:text-3xl font-bold text-indigo-600">{{ $orders }}</p>
        </div>

        <div class="bg-white p-5 md:p-6 rounded-2xl shadow hover:shadow-md transition">
            <h3 class="text-xs md:text-sm text-gray-500 mb-2">Rating Toko</h3>
            <p class="text-2xl md:text-3xl font-bold text-yellow-500">
                {{ $averageRating ? number_format($averageRating, 1) : '-' }}/5
            </p>
        </div>
    </div>


    <!-- Pesanan Terbaru -->
    <div class="bg-white rounded-2xl shadow p-5 md:p-6">
        <h2 class="text-base md:text-lg font-semibold text-gray-700 mb-4">
            Pesanan Terbaru
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm text-gray-600">
                <thead class="border-b bg-gray-50">
                    <tr>
                        <th class="py-3 px-4">Order ID</th>
                        <th class="py-3 px-4">Nama Pelanggan</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">{{ $order->id }}</td>
                            <td class="py-3 px-4">{{ $order->customer?->name ?? 'Unknown' }}</td>
                            <td class="py-3 px-4">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 capitalize">{{ $order->order_status ?? '-' }}</td>
                            <td class="py-3 px-4">{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-gray-400">
                                Tidak ada pesanan terbaru
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
