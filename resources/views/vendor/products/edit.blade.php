@extends('layouts.vendor')

@section('content')
<div class="p-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Edit Produk</h1>
        <a href="{{ route('vendor.products.index') }}" 
           class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-black transition">
            Kembali
        </a>
    </div>

    {{-- ALERT ERROR --}}
    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vendor.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6 bg-white p-6 rounded-lg shadow">
        @csrf
        @method('PUT')

        {{-- Nama Produk --}}
        <div>
            <label class="block mb-2 font-medium text-gray-700">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" 
                   class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
        </div>

        {{-- Deskripsi --}}
        <div>
            <label class="block mb-2 font-medium text-gray-700">Deskripsi</label>
            <textarea name="description" rows="4" 
                      class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Harga --}}
            <div>
                <label class="block mb-2 font-medium text-gray-700">Harga</label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-gray-500">Rp</span>
                    <input type="text" name="price" id="price" 
                        value="{{ old('price', number_format($product->price, 0, ',', '.')) }}"
                        class="w-full pl-10 px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
                </div>
            </div>

            {{-- Stok --}}
            <div>
                <label class="block mb-2 font-medium text-gray-700">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0"
                    class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200"
                    oninput="this.value = this.value < 0 ? 0 : this.value">
            </div>
        </div>

        {{-- Kategori --}}
        <div>
            <label class="block mb-2 font-medium text-gray-700">Kategori</label>
            <select name="category_id" class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 text-gray-800">
                <option value="">Pilih Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Gambar Produk --}}
        <div>
            <label class="block mb-2 font-medium text-gray-700">Gambar Produk</label>
            <input type="file" name="images[]" multiple class="w-full px-4 py-2 border rounded-lg">
            <p class="text-sm text-gray-500 mt-1">Bisa upload lebih dari 1 gambar. Gambar lama tidak otomatis terhapus.</p>

            @if($product->image)
                <div class="flex gap-2 mt-2">
                    @foreach(explode(',', $product->image) as $img)
                        <img src="{{ asset('storage/' . $img) }}" class="w-16 h-16 object-cover rounded">
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Variant (opsional) --}}
        <div>
            <label class="block mb-2 font-medium text-gray-700">Variant (opsional)</label>
            <input type="text" name="variant" value="{{ old('variant', $product->variant ?? '') }}" 
                   placeholder="Misal: ukuran, warna" 
                   class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
            <p class="text-sm text-gray-500 mt-1">Boleh dikosongkan</p>
        </div>

        {{-- Submit --}}
        <div class="flex justify-end">
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Update Produk
            </button>
        </div>
    </form>
</div>

<script>
const priceInput = document.getElementById('price');

// Saat fokus, hapus titik agar mudah diedit
priceInput.addEventListener('focus', function() {
    this.value = this.value.replace(/\./g, '');
});

// Saat blur (keluar fokus), format kembali
priceInput.addEventListener('blur', function() {
    if(this.value !== '') {
        this.value = new Intl.NumberFormat('id-ID').format(this.value.replace(/\D/g, ''));
    }
});

// Saat mengetik, tetap format otomatis ribuan
priceInput.addEventListener('input', function() {
    let cursorPosition = this.selectionStart;
    let originalLength = this.value.length;

    let numericValue = this.value.replace(/\D/g,'');
    this.value = new Intl.NumberFormat('id-ID').format(numericValue);

    let newLength = this.value.length;
    this.selectionEnd = cursorPosition + (newLength - originalLength);
});

// Sebelum submit, hapus titik agar database simpan angka murni
document.querySelector('form').addEventListener('submit', function(e){
    priceInput.value = priceInput.value.replace(/\./g,'');
});
</script>

@endsection
