@extends('layouts.auth')

@section('title', 'Login')

@section('content')

<div class="mt-32 flex justify-center px-4"> 
    {{-- mt-32 = jarak dari navbar, bisa dinaikkan/diturunkan --}}
    
    <form method="POST" action="{{ route('login') }}"
        class="w-full max-w-sm space-y-4 bg-white p-6 rounded-lg shadow">
        @csrf

        <h2 class="text-xl font-bold text-gray-800 mb-4 text-center">Login Akun</h2>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none @error('email') border-red-500 @enderror">
            @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input id="password" type="password" name="password" required
                class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none @error('password') border-red-500 @enderror">
            @error('password')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg transition">
            Login
        </button>

        <p class="text-sm text-gray-600 text-center mt-4">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Daftar Sekarang</a>
        </p>

    </form>

</div>

@endsection
