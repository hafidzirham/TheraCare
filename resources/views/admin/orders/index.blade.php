@extends('layouts.admin')

@section('title', 'Daftar Order')

@section('content')

@php
    function sortLink($label, $field) {
        $currentSort = request('sort_by');
        $currentOrder = request('sort_dir') === 'asc' ? 'asc' : 'desc';
        $newOrder = ($currentSort === $field && $currentOrder === 'asc') ? 'desc' : 'asc';

        $query = array_merge(request()->all(), [
            'sort_by' => $field,
            'sort_dir' => $newOrder
        ]);

        return '<a href="?' . http_build_query($query) . '" class="flex items-center gap-1 whitespace-nowrap">'
            . $label
            . (($currentSort === $field)
                ? ($currentOrder === 'asc' ? ' ▲' : ' ▼')
                : '')
        . '</a>';
    }
@endphp

<div class="p-4 md:p-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-6">
        <h1 class="text-xl md:text-2xl font-semibold text-gray-800">Daftar Order</h1>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- SEARCH + FILTER --}}
    <form 
        method="GET" 
        class="bg-white p-4 rounded-lg shadow flex flex-wrap gap-4 md:items-end mb-6"
    >
        {{-- SEARCH --}}
        <div class="flex flex-col w-full sm:w-auto">
            <label class="text-sm text-gray-700 mb-1">Cari Order</label>
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}"
                placeholder="Cari nama customer/vendor..."
                class="px-3 py-2 border rounded-lg w-full sm:w-64 focus:ring focus:ring-blue-200"
            >
        </div>

        {{-- STATUS --}}
        <div class="flex flex-col w-full sm:w-auto">
            <label class="text-sm text-gray-700 mb-1">Status</label>
            <select name="status" class="px-3 py-2 border rounded-lg w-full sm:w-56">
                <option value="">Semua Status</option>
                @foreach(['tertunda','menunggu_pembayaran','diproses','dalam_perjalanan','selesai','dibatalkan'] as $st)
                    <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_',' ', $st)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-black transition w-full sm:w-auto">
            Terapkan
        </button>
    </form>

    {{-- TABLE --}}
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-sm border-collapse min-w-[950px]">
            <thead class="bg-gray-100 text-gray-700 text-left">
                <tr>
                    <th class="py-3 px-4 border-b w-10">#</th>
                    <th class="py-3 px-4 border-b">{!! sortLink('Tanggal', 'created_at') !!}</th>
                    <th class="py-3 px-4 border-b">Customer</th>
                    <th class="py-3 px-4 border-b">Vendor</th>
                    <th class="py-3 px-4 border-b">Produk</th>
                    <th class="py-3 px-4 border-b">{!! sortLink('Status', 'order_status') !!}</th>
                    <th class="py-3 px-4 border-b text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($orders as $index => $order)
                    <tr class="hover:bg-gray-50">

                        {{-- INDEX --}}
                        <td class="py-3 px-4 border-b">
                            {{ $index + 1 + ($orders->currentPage() - 1) * $orders->perPage() }}
                        </td>

                        {{-- TANGGAL --}}
                        <td class="py-3 px-4 border-b whitespace-nowrap">
                            {{ $order->created_at->format('d M Y H:i') }}
                        </td>

                        {{-- CUSTOMER --}}
                        <td class="py-3 px-4 border-b">
                            {{ $order->customer?->name ?? '-' }}
                        </td>

                        {{-- VENDOR --}}
                        <td class="py-3 px-4 border-b">
                            {{ $order->vendor?->name ?? '-' }}
                        </td>

                        {{-- PRODUK --}}
                        <td class="py-3 px-4 border-b">
                            <div class="line-clamp-2 max-w-[160px] md:max-w-xs">
                                {{ $order->items->pluck('product.name')->join(', ') ?: '-' }}
                            </div>
                        </td>

                        {{-- STATUS DROPDOWN --}}
                        <td class="py-3 px-4 border-b">
                            <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select 
                                    name="status" 
                                    class="border rounded px-2 py-1 text-sm bg-white cursor-pointer w-full md:w-auto"
                                    onchange="this.form.submit()">
                                    @foreach(['tertunda','menunggu_pembayaran','diproses','dalam_perjalanan','selesai','dibatalkan'] as $status)
                                        <option value="{{ $status }}" {{ $order->order_status === $status ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_',' ', $status)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>

                        {{-- ACTION --}}
                        <td class="py-3 px-4 border-b">
                            <div class="flex flex-col sm:flex-row sm:justify-center gap-2">

                                <a href="{{ route('admin.orders.show', $order) }}"
                                    class="px-3 py-1 text-sm bg-blue-500 text-white rounded hover:bg-blue-600 transition text-center">
                                    Lihat
                                </a>

                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus order ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700 transition w-full sm:w-auto">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-gray-500 italic">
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
