@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<form method="POST" action="{{ route('register') }}" class="space-y-4 bg-white p-6 rounded-lg shadow">
    @csrf

    <h2 class="text-xl font-bold text-gray-800 mb-4 text-center">Daftar Akun Baru</h2>

    {{-- Nama --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" required
            class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
    </div>

    {{-- Email --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required
            class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
    </div>

    {{-- Password --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" name="password" required
            class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
    </div>

    {{-- Konfirmasi Password --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required
            class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
    </div>

    {{-- Tanggal Lahir --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
        <input type="date" name="birth_date" value="{{ old('birth_date') }}" required
            class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
    </div>

    {{-- Jenis Kelamin - Radio --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>

        <div class="flex items-center gap-6">
            <label class="inline-flex items-center">
                <input type="radio" name="gender" value="male" class="mr-2"
                    {{ old('gender') == 'male' ? 'checked' : '' }} required>
                Laki-laki
            </label>

            <label class="inline-flex items-center">
                <input type="radio" name="gender" value="female" class="mr-2"
                    {{ old('gender') == 'female' ? 'checked' : '' }} required>
                Perempuan
            </label>
        </div>
    </div>

    {{-- Alamat --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Alamat</label>
        <textarea name="address" rows="2" required
            class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('address') }}</textarea>
    </div>

    {{-- Kota --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Kota / Kabupaten</label>
        <select name="city_id" required
            class="w-full mt-1 px-4 py-2 border rounded-lg bg-white focus:ring-2 focus:ring-blue-500">
            <option value="">-- Pilih Kota --</option>

            @foreach($cities as $city)
                <option value="{{ $city->id }}" {{ old('city_id') == $city->id ? 'selected' : '' }}>
                    {{ $city->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Nomor Telepon --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
        <input type="text" name="phone" value="{{ old('phone') }}" required
            class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
    </div>

    <button type="submit"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-medium transition">
        Daftar
    </button>

    <p class="text-sm text-gray-600 text-center mt-4">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login di sini</a>
    </p>

</form>
@endsection
