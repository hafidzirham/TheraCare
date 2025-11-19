@extends('layouts.customer')

@section('title', 'Ajukan Akun Vendor')

@section('content')
<div class="max-w-2xl mx-auto py-10 px-4 sm:px-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl sm:text-3xl font-semibold text-gray-800">
            Ajukan Akun Vendor
        </h1>

        <a href="{{ route('customer.profile') }}"
           class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-black transition text-sm sm:text-base">
            Kembali
        </a>
    </div>

    {{-- ERROR ALERT --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-xl text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <form 
        action="{{ route('customer.profile.apply.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6 bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-100"
    >
        @csrf

        {{-- NAMA TOKO --}}
        <div>
            <label class="block mb-2 font-medium text-gray-800">Nama Toko</label>

            <input 
                type="text"
                name="vendor_store_name"
                placeholder="Masukkan nama toko"
                value="{{ old('vendor_store_name') }}"
                class="w-full px-4 py-3 rounded-xl bg-gray-100 focus:bg-white
                       focus:ring-2 focus:ring-blue-300 outline-none transition text-gray-800"
            >
        </div>

        {{-- DESKRIPSI --}}
        <div>
            <label class="block mb-2 font-medium text-gray-800">Deskripsi Usaha / Toko</label>

            <textarea
                name="vendor_description"
                rows="5"
                placeholder="Ceritakan tentang bisnis Anda"
                class="w-full px-4 py-3 rounded-xl bg-gray-100 focus:bg-white
                       focus:ring-2 focus:ring-blue-300 outline-none transition text-gray-800"
            >{{ old('vendor_description') }}</textarea>
        </div>

        {{-- DOKUMEN --}}
        <div>
            <label class="block mb-2 font-medium text-gray-800">Dokumen Pendukung (Opsional)</label>

            <input 
                type="file" 
                name="vendor_document"
                class="w-full px-4 py-3 rounded-xl bg-gray-100 file:bg-gray-200 file:border-0 
                       file:px-4 file:py-2 file:rounded-lg file:mr-3 
                       focus:ring-2 focus:ring-blue-300 outline-none transition"
            >

            <p class="text-sm text-gray-500 mt-1">
                Format diterima: PDF / JPG / PNG (maks 2MB)
            </p>
        </div>

        {{-- SUBMIT --}}
        <div class="flex justify-end">
            <button
                class="px-6 py-3 bg-blue-600 text-white rounded-xl
                       hover:bg-blue-700 transition font-semibold shadow-sm"
            >
                Kirim Pengajuan
            </button>
        </div>
    </form>

</div>
@endsection
