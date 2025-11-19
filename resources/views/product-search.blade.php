@extends('layouts.customer')

@section('title', 'Pencarian Produk')
@section('content')

<div class="p-6 space-y-8">

    {{-- Search Bar --}}
    <div class="flex justify-center">
        <form action="{{ route('product-search') }}" method="GET"
            class="flex w-full max-w-2xl shadow-md rounded-2xl overflow-hidden">

            <input type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari produk kesehatan, vitamin, obat..."
                class="flex-grow px-4 py-3 border border-gray-300 
                       focus:ring-2 focus:ring-blue-400 
                       focus:outline-none text-base sm:text-lg" />

            @if($category)
                <input type="hidden" name="category" value="{{ $category }}">
            @endif

            <button class="bg-blue-600 text-white px-4 sm:px-6 text-base sm:text-lg hover:bg-blue-700 transition">
                Cari
            </button>
        </form>
    </div>

    
    {{-- Title --}}
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800 text-center sm:text-left">
        @if($search && !$category)
            Hasil Pencarian <span class="text-blue-600">"{{ $search }}"</span>
        @elseif($category && !$search)
            Kategori: 
            <span class="text-blue-600">
                {{ $categories->where('id', $category)->first()->name ?? '' }}
            </span>
        @elseif($category && $search)
            Hasil Pencarian 
            <span class="text-blue-600">"{{ $search }}"</span> 
            pada Kategori 
            <span class="text-blue-600">
                {{ $categories->where('id', $category)->first()->name ?? '' }}
            </span>
        @else
            Semua Produk
        @endif
    </h1>


    {{-- Categories --}}
    <div class="flex gap-3 overflow-x-auto pb-2">

        {{-- Reset --}}
        <a href="{{ route('product-search') }}"
            class="px-4 py-2 rounded-full border shadow-sm whitespace-nowrap text-sm sm:text-base
                   {{ $category ? 'bg-white text-gray-700' : 'bg-blue-600 text-white' }}">
            Semua
        </a>

        @foreach($categories as $cat)
            <a href="{{ route('product-search', ['category' => $cat->id, 'q' => $search]) }}"
                class="px-4 py-2 rounded-full border shadow-sm whitespace-nowrap text-sm sm:text-base
                       hover:bg-blue-600 hover:text-white transition
                       {{ $category == $cat->id ? 'bg-blue-600 text-white' : 'bg-white text-gray-700' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>


    {{-- Products --}}
    @if($products->count() == 0)
        <p class="text-gray-500 text-center mt-10">Tidak ada produk ditemukan.</p>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif

</div>

@endsection
