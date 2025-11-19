@extends('layouts.customer')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">  {{-- Tambah px-4 biar mobile tidak mentok kiri kanan --}}

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-gray-900 tracking-tight">
                Profil Saya
            </h1>
            <p class="text-gray-500 mt-1 text-sm md:text-base">
                Kelola informasi akun Anda
            </p>
        </div>

        {{-- AJUKAN VENDOR --}}
        <div class="text-left md:text-right">
            <a 
                href="{{ route('customer.profile.apply') }}"
                class="inline-block px-5 py-2.5 md:px-6 md:py-3 bg-gray-900 text-white rounded-xl 
                       hover:bg-black transition font-medium shadow-sm text-sm md:text-base"
            >
                Ajukan Vendor
            </a>
        </div>
    </div>

    {{-- ALERT --}}
    @if (session('success'))
        <div class="mb-5 bg-green-100 text-green-700 px-4 py-3 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- CARD --}}
    <form 
        action="{{ route('customer.profile.update') }}" 
        method="POST"
        class="bg-white rounded-2xl shadow-sm p-6 md:p-8 space-y-6"
    >
        @csrf

        {{-- NAMA --}}
        <div>
            <label class="block mb-1 text-gray-700 font-medium">Nama</label>
            <input 
                type="text" 
                name="name" 
                value="{{ $user->name }}" 
                class="w-full bg-gray-100 rounded-xl px-4 py-3 outline-none 
                       focus:bg-white focus:ring-2 focus:ring-blue-300 transition"
            >
        </div>

        {{-- TANGGAL LAHIR --}}
        <div>
            <label class="block mb-1 text-gray-700 font-medium">Tanggal Lahir</label>
            <input 
                type="date" 
                name="birth_date" 
                value="{{ $user->birth_date }}" 
                class="w-full bg-gray-100 rounded-xl px-4 py-3 outline-none 
                       focus:bg-white focus:ring-2 focus:ring-blue-300 transition"
            >
        </div>

        {{-- GENDER --}}
        <div>
            <label class="block mb-1 text-gray-700 font-medium">Jenis Kelamin</label>
            <select 
                name="gender"
                class="w-full bg-gray-100 rounded-xl px-4 py-3 outline-none 
                       focus:bg-white focus:ring-2 focus:ring-blue-300 transition"
            >
                <option value="male"   {{ $user->gender == 'male' ? 'selected' : '' }}>Laki-laki</option>
                <option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        {{-- ALAMAT --}}
        <div>
            <label class="block mb-1 text-gray-700 font-medium">Alamat</label>
            <textarea 
                name="address" 
                rows="3"
                class="w-full bg-gray-100 rounded-xl px-4 py-3 outline-none 
                       focus:bg-white focus:ring-2 focus:ring-blue-300 transition"
            >{{ $user->address }}</textarea>
        </div>

        {{-- KOTA --}}
        <div>
            <label class="block mb-1 text-gray-700 font-medium">Kota</label>
            <select 
                name="city_id"
                class="w-full bg-gray-100 rounded-xl px-4 py-3 outline-none 
                       focus:bg-white focus:ring-2 focus:ring-blue-300 transition"
            >
                @foreach ($cities as $city)
                    <option value="{{ $city->id }}" {{ $user->city_id == $city->id ? 'selected':'' }}>
                        {{ $city->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- PHONE --}}
        <div>
            <label class="block mb-1 text-gray-700 font-medium">Nomor HP</label>
            <input 
                type="text" 
                name="phone" 
                value="{{ $user->phone }}"
                class="w-full bg-gray-100 rounded-xl px-4 py-3 outline-none
                       focus:bg-white focus:ring-2 focus:ring-blue-300 transition"
            >
        </div>

        {{-- SAVE BUTTON --}}
        <div class="flex justify-end pt-4">
            <button 
                class="px-6 py-3 bg-blue-600 text-white rounded-xl 
                       hover:bg-blue-700 transition font-medium w-full md:w-auto"
            >
                Simpan Perubahan
            </button>
        </div>
    </form>

    <div class="py-6"></div>

</div>
@endsection
