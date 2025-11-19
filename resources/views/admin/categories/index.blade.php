@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')

<div class="p-6">

    {{-- HEADER --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Daftar Kategori</h1>

        <a href="{{ route('admin.categories.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition w-full sm:w-auto text-center">
            + Tambah Kategori
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SEARCH --}}
    <form method="GET" class="bg-white p-4 rounded-lg shadow flex flex-col sm:flex-row sm:flex-wrap items-start sm:items-end gap-4 mb-6">
        <div class="flex flex-col w-full sm:w-auto">
            <label class="text-sm text-gray-700 mb-1">Cari Kategori</label>
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}"
                placeholder="Cari nama kategori..."
                class="px-3 py-2 border rounded-lg w-full sm:w-64 focus:ring focus:ring-blue-200"
            >
        </div>

        <button class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-black transition w-full sm:w-auto">
            Terapkan
        </button>
    </form>

    {{-- TABLE --}}
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full table-auto border-collapse">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 border-b w-12">#</th>
                    <th class="py-3 px-4 border-b">Nama Kategori</th>
                    <th class="py-3 px-4 border-b text-center w-32">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($categories as $index => $category)
                    <tr class="hover:bg-gray-50">

                        {{-- Index --}}
                        <td class="py-3 px-4 border-b text-gray-600">
                            {{ $index + 1 + ($categories->currentPage() - 1) * $categories->perPage() }}
                        </td>

                        {{-- Nama --}}
                        <td class="py-3 px-4 border-b font-medium">
                            {{ $category->name }}
                        </td>

                        {{-- ACTION --}}
                        <td class="py-3 px-4 border-b">
                            <div class="flex flex-col sm:flex-row items-center justify-center gap-2">

                                {{-- EDIT --}}
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                    class="px-3 py-1 text-sm bg-yellow-500 text-white rounded hover:bg-yellow-600 transition w-full sm:w-auto text-center">
                                    Edit
                                </a>

                                {{-- DELETE --}}
                                <form 
                                    action="{{ route('admin.categories.destroy', $category) }}" 
                                    method="POST"
                                    class="w-full sm:w-auto"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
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
                        <td colspan="3" class="py-4 text-center text-gray-500 italic">
                            Belum ada kategori ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-6">
        {{ $categories->links() }}
    </div>

</div>

@endsection
