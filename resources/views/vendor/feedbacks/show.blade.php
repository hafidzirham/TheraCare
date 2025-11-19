@extends('layouts.vendor')

@section('title', 'Detail Feedback')

@section('content')

<div class="max-w-3xl mx-auto p-6">

    <div class="bg-white shadow rounded-xl p-6">

        <h2 class="text-2xl font-semibold mb-4">Detail Feedback</h2>

        {{-- Customer --}}
        <div class="mb-4">
            <div class="text-gray-500 text-sm">Dari Customer</div>
            <div class="text-lg font-semibold">{{ $feedback->customer->name }}</div>
        </div>

        {{-- Product Info --}}
        <div class="mb-4">
            <div class="text-gray-500 text-sm">Produk yang diberi feedback</div>
            <div class="text-lg font-semibold">
                {{ $feedback->product->name ?? 'Produk tidak ditemukan' }}
            </div>
        </div>

        {{-- Rating --}}
        <div class="mb-4">
            <div class="text-gray-500 text-sm">Rating</div>
            <div class="text-xl">
                @for($i=1; $i<=5; $i++)
                    <span class="{{ $i <= $feedback->rating ? 'text-yellow-400' : 'text-gray-300' }}">
                        ★
                    </span>
                @endfor
            </div>
        </div>

        {{-- Message --}}
        <div class="mb-6">
            <div class="text-gray-500 text-sm mb-1">Komentar</div>
            <div class="p-4 bg-gray-50 rounded-lg border">
                {{ $feedback->message }}
            </div>
        </div>

    </div>

</div>

@endsection
