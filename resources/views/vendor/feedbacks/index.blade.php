@extends('layouts.vendor')

@section('title', 'Feedback Pelanggan')

@section('content')

@php
    function sortFeedback($label, $field) {
        $currentSort = request('sort_by');
        $currentDir  = request('sort_dir') === 'asc' ? 'asc' : 'desc';

        $newDir = ($currentSort === $field && $currentDir === 'asc') ? 'desc' : 'asc';

        $query = array_merge(request()->all(), ['sort_by' => $field, 'sort_dir' => $newDir]);

        return '<a href="' . request()->url() . '?' . http_build_query($query) . '" class="flex items-center gap-1">'
            . $label .
            (($currentSort === $field)
                ? ($currentDir === 'asc' ? ' ▲' : ' ▼')
                : '')
        . '</a>';
    }
@endphp

<div class="p-6">

    {{-- Page Title --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Feedback Pelanggan</h1>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search & Filter --}}
    <form method="GET"
          class="bg-white p-4 rounded-lg shadow flex flex-wrap items-end gap-4 mb-6">

        {{-- Search --}}
        <div class="flex flex-col">
            <label class="text-sm text-gray-700 mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nama customer / ID Order..."
                   class="px-3 py-2 border rounded-lg w-64 focus:ring focus:ring-blue-300">
        </div>

        {{-- Filter Rating --}}
        <div class="flex flex-col">
            <label class="text-sm text-gray-700 mb-1">Rating</label>
            <select name="rating" class="px-3 py-2 border rounded-lg w-40">
                <option value="">Semua</option>
                @for($i=5; $i>=1; $i--)
                    <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>
                        {{ $i }} Bintang
                    </option>
                @endfor
            </select>
        </div>

        <button
            class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-black transition">
            Terapkan
        </button>
    </form>

    {{-- DESKTOP TABLE --}}
    <div class="hidden md:block bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full table-auto border-collapse">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 border-b w-14 text-left">#</th>

                    <th class="py-3 px-4 border-b w-40 cursor-pointer">
                        {!! sortFeedback('Tanggal', 'created_at') !!}
                    </th>

                    <th class="py-3 px-4 border-b w-52 cursor-pointer">
                        {!! sortFeedback('Customer', 'customer') !!}
                    </th>

                    <th class="py-3 px-4 border-b w-48">Produk</th>

                    <th class="py-3 px-4 border-b w-36 cursor-pointer">
                        {!! sortFeedback('Rating', 'rating') !!}
                    </th>

                    <th class="py-3 px-4 border-b">Feedback</th>

                    <th class="py-3 px-4 border-b w-32 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($feedbacks as $i => $fb)
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 border-b">
                        {{ $i + 1 + ($feedbacks->currentPage()-1)*$feedbacks->perPage() }}
                    </td>

                    <td class="py-3 px-4 border-b">
                        {{ $fb->created_at->format('d M Y H:i') }}
                    </td>

                    <td class="py-3 px-4 border-b">
                        {{ $fb->customer->name }}
                    </td>

                    <td class="py-3 px-4 border-b">
                        {{ $fb->product->name ?? '-' }}
                    </td>

                    <td class="py-3 px-4 border-b font-semibold">
                        ⭐ {{ $fb->rating }}/5
                    </td>

                    <td class="py-3 px-4 border-b text-gray-700">
                        {{ \Illuminate\Support\Str::limit($fb->message, 60) }}
                    </td>

                    <td class="py-3 px-4 border-b text-center">
                        <a href="{{ route('vendor.feedbacks.show', $fb) }}"
                           class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-4 text-center text-gray-500 italic">
                        Tidak ada feedback ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MOBILE CARD VIEW --}}
    <div class="md:hidden space-y-4">
        @forelse($feedbacks as $i => $fb)
            <div class="bg-white p-4 rounded-lg shadow border">

                {{-- Date & Rating --}}
                <div class="flex justify-between mb-1">
                    <div class="text-sm text-gray-600">
                        {{ $fb->created_at->format('d M Y H:i') }}
                    </div>
                    <div class="font-semibold text-yellow-500">
                        ⭐ {{ $fb->rating }}/5
                    </div>
                </div>

                {{-- Customer --}}
                <div class="text-gray-800 font-semibold">
                    {{ $fb->customer->name }}
                </div>

                {{-- Produk --}}
                <div class="text-sm text-gray-600 mb-2">
                    Produk: 
                    <span class="font-medium">
                        {{ $fb->product->name ?? '-' }}
                    </span>
                </div>

                {{-- Feedback --}}
                <div class="text-gray-700 mb-3">
                    {{ \Illuminate\Support\Str::limit($fb->message, 100) }}
                </div>

                <a href="{{ route('vendor.feedbacks.show', $fb) }}"
                    class="inline-block px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                    Detail
                </a>
            </div>

        @empty
            <div class="text-center text-gray-500 italic">
                Tidak ada feedback ditemukan.
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $feedbacks->links() }}
    </div>

</div>

@endsection
