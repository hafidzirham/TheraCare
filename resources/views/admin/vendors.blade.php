@extends('layouts.admin')

@section('title', 'Vendor')
@section('content')

<div class="p-6">

    {{-- HEADER --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Daftar Vendor</h1>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SEARCH + FILTER --}}
    <form method="GET" class="bg-white p-4 rounded-lg shadow flex flex-col sm:flex-row flex-wrap items-start sm:items-end gap-4 mb-6">

        {{-- SEARCH --}}
        <div class="flex flex-col w-full sm:w-auto">
            <label class="text-sm text-gray-700 mb-1">Cari Vendor</label>
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau email..."
                class="px-3 py-2 border rounded-lg w-full sm:w-64 focus:ring focus:ring-blue-200"
            >
        </div>

        {{-- FILTER STATUS --}}
        <div class="flex flex-col w-full sm:w-auto">
            <label class="text-sm text-gray-700 mb-1">Status</label>
            <select name="status" class="px-3 py-2 border rounded-lg w-full sm:w-48">
                <option value="">Semua Status</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Aktif</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <button class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-black w-full sm:w-auto transition">
            Terapkan
        </button>
    </form>

    {{-- SORT FUNCTION --}}
    @php
        function sortLink($label, $column) {
            $isActive = request('sort_by') === $column;
            $nextDir = request('sort_dir') === 'asc' ? 'desc' : 'asc';
            $icon = $isActive ? (request('sort_dir') === 'asc' ? '▲' : '▼') : '';
            $query = http_build_query(array_merge(request()->all(), [
                'sort_by' => $column,
                'sort_dir' => $nextDir,
            ]));

            return '<a href="?' . $query . '" class="flex items-center gap-1 hover:underline whitespace-nowrap">'
                   . $label . ' <span>' . $icon . '</span></a>';
        }
    @endphp

    {{-- TABLE --}}
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full table-auto border-collapse">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 w-12">#</th>
                    <th class="py-3 px-4">{!! sortLink('Nama', 'name') !!}</th>
                    <th class="py-3 px-4">{!! sortLink('Email', 'email') !!}</th>
                    <th class="py-3 px-4">{!! sortLink('Tanggal Daftar', 'created_at') !!}</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-center w-40">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($vendors as $index => $vendor)
                    <tr class="hover:bg-gray-50 border-b">

                        {{-- INDEX --}}
                        <td class="py-3 px-4 text-gray-600">
                            {{ $index + 1 + ($vendors->currentPage() - 1) * $vendors->perPage() }}
                        </td>

                        {{-- NAME --}}
                        <td class="py-3 px-4 font-medium whitespace-nowrap">{{ $vendor->name }}</td>

                        {{-- EMAIL --}}
                        <td class="py-3 px-4 whitespace-nowrap">{{ $vendor->email }}</td>

                        {{-- DATE --}}
                        <td class="py-3 px-4 whitespace-nowrap">
                            {{ $vendor->created_at->format('d-m-Y H:i') }}
                        </td>

                        {{-- STATUS --}}
                        <td class="py-3 px-4 whitespace-nowrap">
                            @if($vendor->vendor_status === 'approved')
                                <span class="text-green-600 font-semibold">Aktif</span>
                            @elseif($vendor->vendor_status === 'pending')
                                <span class="text-yellow-600 font-semibold">Pending</span>
                            @elseif($vendor->vendor_status === 'rejected')
                                <span class="text-red-600 font-semibold">Ditolak</span>
                            @endif
                        </td>

                        {{-- ACTION --}}
                        <td class="py-3 px-4">
                            <div class="flex flex-col sm:flex-row items-center justify-center gap-2">

                                {{-- Jika status pending → tampilkan tombol terima & tolak --}}
                                @if($vendor->vendor_status === 'pending')
                                    <form action="{{ route('admin.vendors.approve', $vendor->id) }}" method="POST" class="w-full sm:w-auto">
                                        @csrf
                                        <button class="px-3 py-1 text-sm bg-green-600 text-white rounded hover:bg-green-700 w-full sm:w-auto transition">
                                            Terima
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.vendors.reject', $vendor->id) }}" method="POST" class="w-full sm:w-auto">
                                        @csrf
                                        <button class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700 w-full sm:w-auto transition">
                                            Tolak
                                        </button>
                                    </form>

                                @else
                                    {{-- Dropdown ubah status --}}
                                    <form action="{{ route('admin.vendors.updateStatus', $vendor->id) }}" method="POST" class="w-full sm:w-auto">
                                        @csrf
                                        @method('PUT')

                                        <select name="vendor_status"
                                            onchange="this.form.submit()"
                                            class="px-2 py-1 border rounded text-sm w-full sm:w-auto">
                                            <option value="approved" {{ $vendor->vendor_status === 'approved' ? 'selected' : '' }}>Aktif</option>
                                            <option value="pending" {{ $vendor->vendor_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="rejected" {{ $vendor->vendor_status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                        </select>
                                    </form>

                                    <form action="{{ route('admin.vendors.destroy', $vendor->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus vendor ini?');"
                                        class="w-full sm:w-auto">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700 w-full sm:w-auto transition">
                                            Hapus
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-gray-500 italic">
                            Vendor tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-6">
        {{ $vendors->links() }}
    </div>

</div>

@endsection
