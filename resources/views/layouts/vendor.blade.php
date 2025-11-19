<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Panel - @yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-900 font-inter flex">

    {{-- BACKDROP MOBILE --}}
    <div id="mobileBackdrop"
         class="fixed inset-0 bg-black/40 hidden z-40"></div>

    {{-- SIDEBAR --}}
    <aside id="sidebar"
       class="fixed md:fixed top-0 left-0 w-64 h-screen bg-white shadow-lg z-50
              transform -translate-x-full md:translate-x-0 transition-all duration-300">

        {{-- Sidebar Header --}}
        <div class="p-6 border-b border-gray-200 flex items-center space-x-3">
            <img src="{{ asset('assets/logo.png') }}" 
                class="w-10 h-10 object-contain">
            <h1 class="text-xl font-bold text-blue-600">Vendor Panel</h1>
        </div>

        {{-- Sidebar Menu --}}
        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('vendor.dashboard') }}" class="block px-4 py-2 rounded-lg hover:bg-blue-100">
                Dashboard
            </a>

            <a href="{{ route('vendor.products.index') }}" class="block px-4 py-2 rounded-lg hover:bg-blue-100">
                Product
            </a>

            <a href="{{ route('vendor.orders.index') }}" class="block px-4 py-2 rounded-lg hover:bg-blue-100">
                Orders
            </a>

            <a href="{{ route('vendor.feedbacks.index') }}" class="block px-4 py-2 rounded-lg hover:bg-blue-100">
                Feedbacks
            </a>
        </nav>

        {{-- Logout --}}
        <div class="p-4 border-t border-gray-200">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full text-left px-4 py-2 rounded-lg hover:bg-red-100 text-red-600">
                    Logout
                </button>
            </form>
        </div>
    </aside>


    {{-- MAIN CONTENT --}}
    <main class="flex-1 p-6 md:p-8 ml-0 md:ml-64 w-full transition-all">

        {{-- Header --}}
        <header class="flex justify-between items-center mb-6">

            {{-- Sidebar Toggle (Mobile) --}}
            <button id="toggleSidebar" class="md:hidden p-2">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <h2 class="text-2xl font-semibold">@yield('page-title')</h2>

            <div class="flex items-center space-x-3">
                <span class="text-gray-600 font-medium">
                    {{ Auth::check() ? Auth::user()->name : 'Guest' }}
                </span>

                <div class="w-10 h-10 bg-blue-100 text-blue-600 flex items-center justify-center rounded-full font-semibold">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </header>

        {{-- Content Block --}}
        <div class="bg-white p-6 rounded-xl shadow-sm">
            @yield('content')
        </div>
    </main>


    {{-- SCRIPT --}}
    <script>
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('mobileBackdrop');
        const toggleBtn = document.getElementById('toggleSidebar');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }

        toggleBtn.addEventListener('click', openSidebar);
        backdrop.addEventListener('click', closeSidebar);
    </script>

</body>
</html>
