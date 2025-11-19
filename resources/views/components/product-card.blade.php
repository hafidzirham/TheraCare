@props(['product'])

@php
    $vendorCity = $product->vendor->city->name ?? '-';
    $rating = number_format($product->average_rating ?? 0, 1);
    $sold = $product->sold ?? 0;
@endphp

<div class="bg-white rounded-2xl shadow-sm hover:shadow-lg transition overflow-hidden">

    {{-- IMAGE --}}
    <a href="{{ route('product-detail', $product->id) }}" class="block relative">
        @if($product->image && file_exists(storage_path('app/public/' . $product->image)))
            <img src="{{ asset('storage/' . $product->image) }}" 
                 alt="{{ $product->name }}" 
                 class="w-full h-48 object-cover">
        @else
            <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400">
                Tidak ada gambar
            </div>
        @endif

        {{-- Category --}}
        <span class="absolute top-2 right-2 bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full">
            {{ $product->category->name ?? '-' }}
        </span>
    </a>

    {{-- BODY --}}
    <div class="p-4 flex flex-col space-y-2">
        
        {{-- Nama produk --}}
        <a href="{{ route('product-detail', $product->id) }}">
            <h3 class="font-semibold text-gray-800 text-lg line-clamp-2">
                {{ $product->name ?? '-' }}
            </h3>
        </a>

        {{-- Harga --}}
        <p class="text-blue-600 font-bold text-lg">
            Rp{{ number_format($product->price, 0, ',', '.') }}
        </p>

        {{-- Stok --}}
        <p class="text-gray-600 text-sm">
            Stok: <span class="font-semibold">{{ $product->stock }}</span>
        </p>

        {{-- Kota vendor --}}
        <p class="text-gray-500 text-sm">
            Kota: {{ $vendorCity }}
        </p>

        {{-- Rating & Terjual --}}
        <div class="flex items-center text-sm text-gray-500 space-x-2">
            <div class="flex items-center">
                <svg class="w-4 h-4 text-yellow-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.95a1 1 0 0 0 .95.69h4.153c.969 0 1.371 1.24.588 1.81l-3.36 2.442a1 1 0 0 0-.364 1.118l1.287 3.95c.3.921-.755 1.688-1.538 1.118l-3.36-2.442a1 1 0 0 0-1.175 0l-3.36 2.442c-.783.57-1.838-.197-1.538-1.118l1.287-3.95a1 1 0 0 0-.364-1.118L2.07 9.377c-.783-.57-.38-1.81.588-1.81h4.152a1 1 0 0 0 .95-.69l1.287-3.95z"/>
                </svg>
                {{ $rating }}
            </div>

            <div>• Terjual {{ $sold }}</div>
        </div>
    </div>

</div>

<style>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;  
  overflow: hidden;
  min-height: 3rem;
}
</style>
