@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white shadow rounded-lg">
    <h2 class="text-xl font-semibold mb-4">Edit Kategori</h2>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf
        @method('PUT')

        <div class="space-y-4">

            <!-- Nama Kategori -->
            <div>
                <label class="block text-sm text-gray-700 font-medium mb-1">Nama Kategori</label>
                <input type="text" name="name"
                       class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-blue-200 focus:border-blue-400"
                       placeholder="Masukkan nama kategori"
                       value="{{ old('name', $category->name) }}" required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Parent Category (Opsional) -->
            <div>
                <label class="block text-sm text-gray-700 font-medium mb-1">Induk Kategori (Opsional)</label>
                <select name="parent_id"
                        class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-blue-200 focus:border-blue-400">
                    <option value="">-- Tidak ada Induk --</option>

                    @foreach(\App\Models\Category::whereNull('parent_id')->where('id', '!=', $category->id)->get() as $parent)
                        <option value="{{ $parent->id }}" 
                            {{ $category->parent_id == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('admin.categories.index') }}" 
                   class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 transition">
                    Batal
                </a>

                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                    Perbarui
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
