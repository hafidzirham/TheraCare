@extends('layouts.vendor')

@section('title', 'Daftar Produk')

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
        <h1 class="text-2xl font-semibold text-gray-800">Daftar Produk</h1>

        <a href="{{ route('vendor.products.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Tambah Produk
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- SEARCH + FILTER --}}
    <form method="GET" class="bg-white p-4 rounded-lg shadow flex flex-wrap items-end gap-4 mb-6">

        {{-- SEARCH --}}
        <div class="flex flex-col">
            <label class="text-sm text-gray-700 mb-1">Cari Produk</label>
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}"
                placeholder="Cari nama produk..."
                class="px-3 py-2 border rounded-lg w-64 focus:ring focus:ring-blue-300"
            >
        </div>

        {{-- CATEGORY FILTER --}}
        <div class="flex flex-col">
            <label class="text-sm text-gray-700 mb-1">Kategori</label>
            <select name="category" class="px-3 py-2 border rounded-lg w-56">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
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
                    <th class="py-3 px-4 border-b w-28">Gambar</th>

                    <th class="py-3 px-4 border-b text-left cursor-pointer">
                        {!! sortLink('Nama Produk', 'name') !!}
                    </th>

                    <th class="py-3 px-4 border-b text-left cursor-pointer">
                        {!! sortLink('Kategori', 'category_name') !!}
                    </th>

                    <th class="py-3 px-4 border-b text-left cursor-pointer">
                        {!! sortLink('Harga', 'price') !!}
                    </th>

                    <th class="py-3 px-4 border-b text-left cursor-pointer">
                        {!! sortLink('Stok', 'stock') !!}
                    </th>

                    <th class="py-3 px-4 border-b w-28 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($products as $product)
                <tr class="hover:bg-gray-50">

                    {{-- GAMBAR --}}
                    <td class="py-3 px-4 border-b">
                        @php $images = $product->image ? explode(',', $product->image) : []; @endphp

                        @if(!empty($images))
                            <img src="{{ asset('storage/' . $images[0]) }}"
                                 class="w-20 h-20 object-cover rounded mx-auto">
                        @else
                            <span class="text-gray-500 italic block text-center">Tidak ada</span>
                        @endif
                    </td>

                    {{-- NAMA --}}
                    <td class="py-3 px-4 border-b">
                        {{ $product->name }}
                    </td>

                    {{-- KATEGORI --}}
                    <td class="py-3 px-4 border-b">
                        {{ $product->category->name ?? '-' }}
                    </td>

                    {{-- HARGA --}}
                    <td class="py-3 px-4 border-b">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </td>

                    {{-- STOK --}}
                    <td class="py-3 px-4 border-b">
                        @if ($product->stock == 0)
                            <span class="text-red-600 font-semibold">Habis</span>
                        @else
                            {{ $product->stock }}
                        @endif
                    </td>

                    {{-- ACTION --}}
                    <td class="py-3 px-4 border-b text-center">
                        <div class="flex justify-center gap-2">

                            <a href="{{ route('vendor.products.edit', $product->id) }}"
                               class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">
                                Edit
                            </a>

                            <form action="{{ route('vendor.products.destroy', $product->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="6" class="py-4 text-center text-gray-500 italic">
                        Produk tidak ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>

@endsection
