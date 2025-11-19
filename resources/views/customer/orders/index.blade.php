@extends('layouts.customer')

@section('title', 'Daftar Pesanan')

@section('content')
<div class="max-w-4xl mx-auto mt-6">

    <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-6 text-gray-900">
        Daftar Pesanan
    </h2>

    @foreach($orders as $order)
    <a href="{{ route('customer.orders.show', $order->id) }}"
        class="block bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition p-5 mb-4">

        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">

            {{-- LEFT --}}
            <div class="flex-1">
                <div class="text-lg font-semibold text-gray-800">
                    #{{ $order->order_code }}
                </div>

                <div class="text-gray-500 text-sm mt-1">
                    {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y, H:i') }}
                </div>

                <div class="text-gray-700 font-medium mt-3 line-clamp-1">
                    {{ $order->items->first()->product->name }}
                    @if($order->items->count() > 1)
                        <span class="text-gray-500 text-sm">
                            +{{ $order->items->count() - 1 }} produk lainnya
                        </span>
                    @endif
                </div>
            </div>

            {{-- RIGHT --}}
            <div class="text-left md:text-right">

                {{-- STATUS CHIP --}}
                <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                    @if($order->order_status == 'tertunda') bg-yellow-100 text-yellow-700
                    @elseif($order->order_status == 'diproses') bg-blue-100 text-blue-700
                    @elseif($order->order_status == 'dalam_perjalanan') bg-purple-100 text-purple-700
                    @elseif($order->order_status == 'selesai') bg-green-100 text-green-700
                    @elseif($order->order_status == 'dibatalkan') bg-red-100 text-red-700
                    @endif">
                    {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                </span>

                {{-- PRICE --}}
                <div class="font-bold mt-2 text-gray-900 text-lg">
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </div>
            </div>

        </div>

    </a>
    @endforeach

    {{-- PAGINATION --}}
    <div class="mt-6">
        {{ $orders->links() }}
    </div>

</div>
@endsection
