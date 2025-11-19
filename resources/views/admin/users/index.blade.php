@extends('layouts.admin')

@section('title', 'Pengguna')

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

        return '<a href="?' . http_build_query($query) . '" class="flex items-center gap-1">'
                . $label .
                (($currentSort === $field)
                    ? ($currentOrder === 'asc' ? ' ▲' : ' ▼')
                    : ''
                )
            . '</a>';
    }
@endphp

<div class="p-4 md:p-6">

    {{-- HEADER --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-xl md:text-2xl font-semibold text-gray-800">Daftar Pengguna</h1>

        <a href="{{ route('admin.users.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            + Tambah User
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

    {{-- SEARCH + ROLE FILTER --}}
    <form method="GET" class="bg-white p-4 rounded-lg shadow flex flex-col md:flex-row flex-wrap items-end gap-4 mb-6">

        {{-- Search --}}
        <div class="flex flex-col w-full md:w-auto">
            <label class="text-sm text-gray-700 mb-1">Cari Pengguna</label>
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}"
                placeholder="Cari nama atau email..."
                class="px-3 py-2 border rounded-lg w-full md:w-64 focus:ring focus:ring-blue-200"
            >
        </div>

        {{-- Role --}}
        <div class="flex flex-col w-full md:w-auto">
            <label class="text-sm text-gray-700 mb-1">Filter Role</label>
            <select 
                name="role"
                class="px-3 py-2 border rounded-lg w-full md:w-40 focus:ring focus:ring-blue-200"
            >
                <option value="all" {{ request('role') === 'all' ? 'selected' : '' }}>Semua</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="vendor" {{ request('role') === 'vendor' ? 'selected' : '' }}>Vendor</option>
                <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer</option>
            </select>
        </div>

        <button class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-black transition w-full md:w-auto">
            Terapkan
        </button>
    </form>

    {{-- TABLE --}}
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full table-auto border-collapse min-w-[640px]">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 border-b w-12">#</th>

                    <th class="py-3 px-4 border-b cursor-pointer">
                        {!! sortLink('Nama', 'name') !!}
                    </th>

                    <th class="py-3 px-4 border-b cursor-pointer">
                        {!! sortLink('Email', 'email') !!}
                    </th>

                    <th class="py-3 px-4 border-b cursor-pointer">
                        {!! sortLink('Role', 'role') !!}
                    </th>

                    <th class="py-3 px-4 border-b text-center w-32">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $index => $user)
                    <tr class="hover:bg-gray-50">

                        <td class="py-3 px-4 border-b text-gray-600">
                            {{ $index + 1 + ($users->currentPage() - 1) * $users->perPage() }}
                        </td>

                        <td class="py-3 px-4 border-b">
                            {{ $user->name }}
                        </td>

                        <td class="py-3 px-4 border-b">
                            {{ $user->email }}
                        </td>

                        <td class="py-3 px-4 border-b capitalize">
                            {{ $user->role }}
                        </td>

                        <td class="py-3 px-4 border-b">
                            <div class="flex items-center justify-center gap-2">

                                <a href="{{ route('admin.users.edit', $user) }}"
                                    class="px-3 py-1 text-sm bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">
                                    Edit
                                </a>

                                <form action="{{ route('admin.users.destroy', $user) }}" 
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700 transition">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-gray-500 italic">
                            Tidak ada pengguna ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $users->links() }}
    </div>

</div>
@endsection
