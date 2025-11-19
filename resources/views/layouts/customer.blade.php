<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Thera Care')</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('assets/logo.png') }}" type="image/png">
    @vite('resources/css/app.css')
</head>

@php
    $isAuthPage = Request::is('login') || Request::is('register') || Request::is('forgot-password');
@endphp

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                <img src="{{ asset('/assets/logo.png') }}"
                    alt="TheraCare Logo"
                    class="w-8 h-8 object-contain">

                <span class="text-2xl font-bold text-blue-600 tracking-tight">
                    Thera<span class="text-gray-800">Care</span>
                </span>
            </a>


            @unless($isAuthPage)
            <div class="hidden md:flex items-center space-x-6">

                <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Beranda</a>

                @guest
                    <a href="{{ route('login') }}" class="hover:text-blue-600 transition">Keranjang</a>
                    <a href="{{ route('login') }}" class="hover:text-blue-600 transition">Pesanan</a>
                    <a href="{{ route('login') }}" class="hover:text-blue-600 transition">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-blue-600 transition">Register</a>
                @else
                    <a href="{{ route('customer.cart') }}" class="hover:text-blue-600 transition">Keranjang</a>
                    <a href="{{ route('customer.orders.index') }}" class="hover:text-blue-600 transition">Pesanan</a>

                    <!-- Profile with Dropdown -->
                    @php
                        $firstName = explode(' ', Auth::user()->name)[0];
                        $initial = strtoupper(substr($firstName, 0, 1));
                    @endphp
                    <div class="relative group">
                        <button class="flex items-center space-x-2 focus:outline-none">
                            <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-semibold">
                                {{ $initial }}
                            </div>
                            <span class="font-medium truncate max-w-[120px]">{{ $firstName }}</span>
                        </button>

                        <!-- Dropdown menu -->
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="{{ route('customer.profile') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest

            </div>
            @endunless

            <!-- Mobile Toggle -->
            <button id="menuToggle" class="md:hidden focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        @unless($isAuthPage)
        <div id="mobileMenu" class="hidden md:hidden px-6 pb-4 space-y-2">

            <a href="{{ route('home') }}" class="block hover:text-blue-600">Beranda</a>

            @guest
                <a href="{{ route('login') }}" class="block hover:text-blue-600">Cart</a>
                <a href="{{ route('login') }}" class="block hover:text-blue-600">Orders</a>
                <a href="{{ route('login') }}" class="block hover:text-blue-600">Login</a>
                <a href="{{ route('register') }}" class="block hover:text-blue-600">Register</a>
            @else
                <a href="{{ route('customer.cart') }}" class="block hover:text-blue-600">Cart</a>
                <a href="{{ route('customer.orders.index') }}" class="block hover:text-blue-600">Orders</a>
                <a href="{{ route('customer.profile') }}" class="block hover:text-blue-600">Profile</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left text-red-600 hover:text-red-700">
                        Logout
                    </button>
                </form>
            @endguest

        </div>
        @endunless
    </nav>

    <!-- FLASH MESSAGES -->
    <div id="flashContainer" class="fixed top-4 right-4 space-y-2 z-50">
        @foreach (['success','error','warning','info'] as $msg)
            @if(session($msg))
                @php
                    $bg = match($msg) {
                        'success' => 'bg-green-500',
                        'error' => 'bg-red-500',
                        'warning' => 'bg-yellow-500',
                        'info' => 'bg-blue-500',
                    };
                @endphp
                <div class="flashMessage {{ $bg }} text-white px-4 py-2 rounded-lg shadow-lg">
                    {{ session($msg) }}
                </div>
            @endif
        @endforeach
    </div>

    <!-- MAIN CONTENT -->
    <main class="flex-grow py-8">
        <div class="max-w-7xl mx-auto px-6">
            @if($isAuthPage)
                <div class="flex justify-center items-center min-h-[70vh]">
                    @yield('content')
                </div>
            @else
                @yield('content')
            @endif
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t text-center text-sm text-gray-500 py-4">
        © {{ date('Y') }} Thera Care. Semua Hak Dilindungi.
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('menuToggle')?.addEventListener('click', () => {
            document.getElementById('mobileMenu')?.classList.toggle('hidden');
        });

        // Flash message auto hide
        const flashMessages = document.querySelectorAll('.flashMessage');
        flashMessages.forEach(msg => {
            setTimeout(() => {
                msg.classList.add('opacity-0', 'transition', 'duration-500');
                setTimeout(() => msg.remove(), 500);
            }, 5000);
        });
    </script>

</body>
</html>
