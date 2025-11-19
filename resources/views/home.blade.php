@extends('layouts.customer')

@section('title', 'Beranda')
@section('content')

<div class="p-6 space-y-10">

    {{-- Flash --}}
    @if(session('success'))
        <div class="fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg">
            {{ session('success') }}
        </div>
    @endif


    {{-- Hero --}}
    <div class="relative bg-blue-600 rounded-2xl p-8 text-white flex justify-between items-center overflow-hidden">

        <div class="max-w-lg z-10">
            <h1 class="text-3xl font-bold mb-2">Selamat datang di TheraCare 💊</h1>
            <p class="text-lg opacity-90">Temukan alat kesehatan & obat terpercaya untuk kebutuhanmu.</p>
        </div>

        <div
            class="hidden md:block absolute right-0 top-0 h-full w-1/2 bg-no-repeat bg-contain bg-right"
            style="background-image: url('{{ asset('assets/banner1.png') }}')">
        </div>

    </div>



    {{-- Search Bar --}}
    <div class="flex justify-center mt-6">
        <form action="{{ route('product-search') }}" method="GET" 
            class="flex w-full max-w-2xl shadow-md rounded-2xl overflow-hidden">

            <input type="text" 
                name="q" 
                placeholder="Cari produk kesehatan, vitamin, obat..." 
                class="flex-grow px-4 py-3 border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none"
            />

            <button class="bg-blue-600 text-white px-6 hover:bg-blue-700 transition">
                Cari
            </button>
        </form>
    </div>


    {{-- Category Filter --}}
    <div class="mt-4">
        <div class="flex justify-start md:justify-center gap-3 overflow-x-auto pb-2">
            @foreach($categories as $cat)
                <a href="{{ route('product-search', ['category' => $cat->id]) }}"
                    class="px-4 py-2 rounded-full border border-gray-300 bg-white hover:bg-blue-600 hover:text-white transition whitespace-nowrap shadow-sm text-sm md:text-base">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>


    {{-- Produk Terlaris --}}
    @if($topProducts->count() > 0)
        <h2 class="text-2xl font-semibold text-gray-800 mt-8">Produk Terlaris 🔥</h2>

        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6 mt-4">
            @foreach($topProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @endif


    {{-- Produk Lainnya --}}
    <h2 class="text-2xl font-semibold text-gray-800 mt-12">Produk Lainnya 🛒</h2>

    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6 mt-4">
        @foreach($products as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>


    {{-- Pagination --}}
    <div class="mt-8">
        {{ $products->links() }}
    </div>

</div>
@endsection
