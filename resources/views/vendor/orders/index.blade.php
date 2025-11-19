@extends('layouts.vendor')

@section('title', 'Daftar Pesanan')

@section('content')

@php
    function sortLink($label, $field) {
        $currentSort = request('sort');
        $currentOrder = request('order') === 'asc' ? 'asc' : 'desc';

        $newOrder = ($currentSort === $field && $currentOrder === 'asc') ? 'desc' : 'asc';

        $query = array_merge(request()->all(), ['sort' => $field, 'order' => $newOrder]);

        return '<a href="' . request()->url() . '?' . http_build_query($query) . '" class="flex items-center gap-1">'
                . $label .
                (($currentSort === $field)
                    ? ($currentOrder === 'asc' ? ' ▲' : ' ▼')
                    : ''
                )
            . '</a>';
    }
@endphp


<div class="p-6">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Daftar Pesanan</h1>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- SEARCH + FILTER --}}
    <form method="GET" class="bg-white p-4 rounded-lg shadow flex flex-wrap items-end gap-4 mb-6">
        <div class="flex flex-col">
            <label class="text-sm text-gray-700 mb-1">Cari Pesanan</label>
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}"
                placeholder="Cari ID / Nama Pemesan..."
                class="px-3 py-2 border rounded-lg w-64 focus:ring focus:ring-blue-300"
            >
        </div>

        <div class="flex flex-col">
            <label class="text-sm text-gray-700 mb-1">Status</label>
            <select name="status" class="px-3 py-2 border rounded-lg w-56">
                <option value="">Semua Status</option>
                @foreach(['tertunda','menunggu_pembayaran','diproses','dalam_perjalanan','selesai','dibatalkan'] as $st)
                    <option value="{{ $st }}" {{ request('status')==$st ? 'selected':'' }}>
                        {{ ucfirst(str_replace('_',' ', $st)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-black transition">
            Terapkan
        </button>
    </form>

    {{-- TABLE --}}
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full table-auto border-collapse">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 border-b text-left w-12">#</th>

                    {{-- TANGGAL sortable --}}
                    <th class="py-3 px-4 border-b w-36 cursor-pointer">
                        {!! sortLink('Tanggal', 'created_at') !!}
                    </th>

                    {{-- CUSTOMER sortable --}}
                    <th class="py-3 px-4 border-b w-48 cursor-pointer">
                        {!! sortLink('Customer', 'customer') !!}
                    </th>

                    {{-- PRODUK sortable --}}
                    <th class="py-3 px-4 border-b w-64 cursor-pointer">
                        {!! sortLink('Produk', 'product') !!}
                    </th>

                    {{-- STATUS sortable --}}
                    <th class="py-3 px-4 border-b w-40 cursor-pointer">
                        {!! sortLink('Status', 'order_status') !!}
                    </th>

                    <th class="py-3 px-4 border-b w-28 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($orders as $index => $order)
                    <tr class="hover:bg-gray-50">
                        {{-- Index --}}
                        <td class="py-3 px-4 border-b text-gray-600">
                            {{ $index + 1 + ($orders->currentPage() - 1) * $orders->perPage() }}
                        </td>

                        {{-- TANGGAL --}}
                        <td class="py-3 px-4 border-b">
                            {{ $order->created_at->format('d M Y H:i') }}
                        </td>

                        {{-- CUSTOMER --}}
                        <td class="py-3 px-4 border-b">
                            {{ $order->customer?->name ?? '-' }}
                        </td>

                        {{-- PRODUK --}}
                        <td class="py-3 px-4 border-b">
                            {{ $order->items->pluck('product.name')->join(', ') ?: '-' }}
                        </td>

                        {{-- STATUS --}}
                        <td class="py-3 px-4 border-b">

                            {{-- COD (tertunda) --}}
                            @if($order->order_status === 'tertunda')
                                <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-700 text-sm rounded">
                                    Menunggu Konfirmasi COD
                                </span>

                            @else
                                <form action="{{ route('vendor.orders.updateStatus', $order) }}" method="POST">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()"
                                            class="border rounded px-2 py-1 text-sm">
                                        @foreach(['menunggu_pembayaran','diproses','dalam_perjalanan','selesai','dibatalkan'] as $status)
                                            <option value="{{ $status }}" {{ $order->order_status === $status ? 'selected' : '' }}>
                                                {{ ucfirst(str_replace('_',' ', $status)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            @endif

                        </td>

                        {{-- ACTION --}}
                        <td class="py-3 px-4 border-b text-center">

                            <a href="{{ route('vendor.orders.show', $order) }}"
                                class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                                Lihat
                            </a>

                            @if($order->order_status === 'tertunda')

                                {{-- Terima --}}
                                <form action="{{ route('vendor.orders.updateStatus', $order) }}" 
                                      method="POST" class="inline-block mt-1">
                                    @csrf
                                    <input type="hidden" name="status" value="diproses">
                                    <button type="submit"
                                            class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 transition">
                                        Terima
                                    </button>
                                </form>

                                {{-- Tolak --}}
                                <form action="{{ route('vendor.orders.updateStatus', $order) }}" method="POST"
                                      class="inline-block mt-1"
                                      onsubmit="return confirm('Yakin ingin menolak order ini?');">
                                    @csrf
                                    <input type="hidden" name="status" value="dibatalkan">
                                    <button type="submit"
                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                        Tolak
                                    </button>
                                </form>

                            @endif

                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-gray-500 italic">
                            Tidak ada order ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>

@endsection