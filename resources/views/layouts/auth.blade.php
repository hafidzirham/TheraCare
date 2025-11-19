<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Thera Care')</title>
    @vite('resources/css/app.css')
</head>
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

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Beranda</a>

                <!-- Guest links -->
                <a href="{{ route('login') }}" class="hover:text-blue-600 transition">Login</a>
                <a href="{{ route('register') }}" class="hover:text-blue-600 transition">Register</a>
            </div>

            <!-- Mobile Button -->
            <button id="menuToggle" class="md:hidden focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden px-6 pb-4 space-y-2">
            <a href="{{ route('home') }}" class="block hover:text-blue-600">Beranda</a>
            <a href="{{ route('login') }}" class="block hover:text-blue-600">Login</a>
            <a href="{{ route('register') }}" class="block hover:text-blue-600">Register</a>
        </div>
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

    <!-- CONTENT -->
    <main class="flex-grow py-8">
        <div class="max-w-md mx-auto px-6">
            @yield('content')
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

        // Auto fade out flash messages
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
