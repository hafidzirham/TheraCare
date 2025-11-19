@extends('layouts.admin')

@section('title', 'Dashboard')
@section('content')
<div class="px-4 sm:px-6 md:px-8 py-6 md:py-8">

    <h1 class="text-2xl md:text-3xl font-semibold text-gray-800 mb-6 md:mb-8">
        Dashboard Admin
    </h1>

    {{-- STATISTIC CARDS --}}
    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 mb-8 md:mb-10">

        <div class="bg-white p-4 md:p-6 rounded-2xl shadow hover:shadow-md transition">
            <h3 class="text-xs md:text-sm text-gray-500 mb-1 md:mb-2">Total Users</h3>
            <p class="text-xl md:text-3xl font-bold text-blue-600">{{ $totalUsers }}</p>
        </div>

        <div class="bg-white p-4 md:p-6 rounded-2xl shadow hover:shadow-md transition">
            <h3 class="text-xs md:text-sm text-gray-500 mb-1 md:mb-2">Total Orders</h3>
            <p class="text-xl md:text-3xl font-bold text-indigo-600">{{ $totalOrders }}</p>
        </div>

        <div class="bg-white p-4 md:p-6 rounded-2xl shadow hover:shadow-md transition">
            <h3 class="text-xs md:text-sm text-gray-500 mb-1 md:mb-2">Total Vendors</h3>
            <p class="text-xl md:text-3xl font-bold text-green-600">{{ $totalVendors }}</p>
        </div>

        <div class="bg-white p-4 md:p-6 rounded-2xl shadow hover:shadow-md transition">
            <h3 class="text-xs md:text-sm text-gray-500 mb-1 md:mb-2">Total Products</h3>
            <p class="text-xl md:text-3xl font-bold text-pink-600">{{ $totalProducts }}</p>
        </div>

    </div>

    {{-- RECENT ORDERS --}}
    <div class="bg-white rounded-2xl shadow p-4 md:p-6 mb-8 md:mb-10">
        <h2 class="text-base md:text-lg font-semibold text-gray-700 mb-3 md:mb-4">Recent Orders</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs md:text-sm text-gray-600">
                <thead class="border-b bg-gray-50">
                    <tr>
                        <th class="py-2 md:py-3 px-3 md:px-4">Order ID</th>
                        <th class="py-2 md:py-3 px-3 md:px-4">Customer</th>
                        <th class="py-2 md:py-3 px-3 md:px-4">Vendor</th>
                        <th class="py-2 md:py-3 px-3 md:px-4">Total</th>
                        <th class="py-2 md:py-3 px-3 md:px-4">Status</th>
                        <th class="py-2 md:py-3 px-3 md:px-4">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-2 md:py-3 px-3 md:px-4">{{ $order->id }}</td>
                        <td class="py-2 md:py-3 px-3 md:px-4">{{ $order->customer->name ?? 'Unknown' }}</td>
                        <td class="py-2 md:py-3 px-3 md:px-4">{{ $order->vendor->name ?? '-' }}</td>
                        <td class="py-2 md:py-3 px-3 md:px-4">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="py-2 md:py-3 px-3 md:px-4 capitalize">{{ $order->order_status ?? '-' }}</td>
                        <td class="py-2 md:py-3 px-3 md:px-4">{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-gray-400">No recent orders</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- VENDORS TABLE --}}
    <div class="bg-white rounded-2xl shadow p-4 md:p-6">
        <h2 class="text-base md:text-lg font-semibold text-gray-700 mb-3 md:mb-4">Active Vendors</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs md:text-sm text-gray-600">
                <thead class="border-b bg-gray-50">
                    <tr>
                        <th class="py-2 md:py-3 px-3 md:px-4">#</th>
                        <th class="py-2 md:py-3 px-3 md:px-4">Name</th>
                        <th class="py-2 md:py-3 px-3 md:px-4">Email</th>
                        <th class="py-2 md:py-3 px-3 md:px-4">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($vendors as $index => $vendor)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-2 md:py-3 px-3 md:px-4">{{ $index + 1 }}</td>
                        <td class="py-2 md:py-3 px-3 md:px-4">{{ $vendor->name }}</td>
                        <td class="py-2 md:py-3 px-3 md:px-4">{{ $vendor->email }}</td>
                        <td class="py-2 md:py-3 px-3 md:px-4">{{ $vendor->is_active ? 'Active' : 'Inactive' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-4 text-center text-gray-400">No vendors found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
