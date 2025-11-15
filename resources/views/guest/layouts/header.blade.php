{{-- Navbar --}}
<nav id="main-navbar" class="fixed top-0 left-0 w-full z-50 bg-white shadow-sm">
    <div class="container mx-auto px-4 py-3 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">

            {{-- Brand --}}
            <a href="{{ url('/') }}" class="flex items-center space-x-3 group transition-all duration-300 hover:scale-105">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SMKN 4 Bogor" class="w-10 h-12">
                <div>
                    <span class="font-bold text-xl block leading-tight text-gray-900">SMKN 4 Bogor</span>
                    <span class="text-xs opacity-80 block leading-tight text-gray-600">Sekolah Unggulan</span>
                </div>
            </a>

            {{-- Menu Desktop --}}
            <div class="hidden lg:flex items-center space-x-1">
                @php
                    $links = [
                        ['name' => 'Beranda', 'route' => 'guest.home', 'icon' => 'fas fa-home'],
                        ['name' => 'Profil', 'route' => 'guest.profile', 'icon' => 'fas fa-user-graduate'],
                        ['name' => 'Galeri', 'route' => 'guest.galeri.index', 'icon' => 'fas fa-images'],
                        ['name' => 'Berita', 'route' => 'guest.berita.index', 'icon' => 'fas fa-newspaper'],
                    ];
                @endphp

                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}"
                       class="nav-desktop-link relative px-4 py-3 rounded-xl transition-all duration-300 group text-gray-700 hover:bg-teal-50 hover:text-teal-700 {{ request()->routeIs($link['route']) ? 'bg-teal-50 text-teal-700' : '' }}">
                        <div class="relative flex items-center space-x-2">
                            <i class="{{ $link['icon'] }} text-sm"></i>
                            <span class="font-medium tracking-wide">{{ $link['name'] }}</span>
                        </div>
                    </a>
                @endforeach

                {{-- Tombol Auth --}}
                @auth
                    <form action="{{ route('logout') }}" method="POST" class="ml-4">
                        @csrf
                        <button type="submit"
                            class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-xl font-semibold shadow-md transition-all duration-300">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}"
                        class="ml-4 bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white px-5 py-2 rounded-xl font-semibold shadow-md transition-all duration-300">
                        <i class="fas fa-sign-in-alt mr-2"></i> Login
                    </a>
                @endguest
            </div>

            {{-- Tombol Toggle Mobile --}}
            <div class="lg:hidden flex items-center">
                <button id="mobile-menu-btn"
                    class="mobile-menu-btn relative w-10 h-10 flex items-center justify-center transition-all duration-300 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-700">
                    <span class="sr-only">Toggle menu</span>
                    <div class="w-6 h-6 relative">
                        <span class="absolute top-2 left-0 w-6 h-0.5 bg-teal-700 rounded-full transition-all duration-300"></span>
                        <span class="absolute top-1/2 left-0 w-6 h-0.5 bg-teal-700 rounded-full transition-all duration-300 -translate-y-1/2"></span>
                        <span class="absolute bottom-2 left-0 w-6 h-0.5 bg-teal-700 rounded-full transition-all duration-300"></span>
                    </div>
                </button>
            </div>
        </div>
    </div>

    {{-- Menu Mobile Sidebar --}}
    <div id="mobile-sidebar"
        class="mobile-sidebar lg:hidden fixed top-0 right-0 h-full w-80 bg-white shadow-xl transform translate-x-full transition-transform duration-300 z-50">
        <div class="flex justify-between items-center p-6 border-b border-teal-100">
            <h2 class="text-lg font-bold text-teal-800">Menu</h2>
            <button id="close-sidebar" class="p-2 rounded-lg bg-teal-50 hover:bg-teal-100 transition-colors duration-200 text-teal-700">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <ul class="py-4 space-y-2">
            @foreach ($links as $link)
                <li>
                    <a href="{{ route($link['route']) }}"
                        class="mobile-nav-link flex items-center space-x-3 px-6 py-4 transition-all duration-300 group text-gray-700 hover:bg-teal-50 hover:text-teal-700 {{ request()->routeIs($link['route']) ? 'bg-teal-50 text-teal-700 border-r-4 border-teal-500' : '' }}">
                        <i class="{{ $link['icon'] }} w-5 text-center"></i>
                        <span class="font-medium">{{ $link['name'] }}</span>
                        @if(request()->routeIs($link['route']))
                            <i class="fas fa-chevron-right ml-auto text-xs opacity-70"></i>
                        @endif
                    </a>
                </li>
            @endforeach

            {{-- Tombol Auth di Mobile --}}
            <li class="pt-4 mt-4 border-t border-teal-100">
                @auth
                    <form action="{{ route('logout') }}" method="POST" class="mx-4">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center justify-center space-x-2 px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow-lg transition-all duration-300">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}"
                        class="flex items-center justify-center space-x-2 mx-4 px-6 py-3 bg-gradient-to-r from-teal-500 to-teal-600 text-white rounded-xl font-semibold shadow-lg transition-all duration-300 hover:shadow-xl hover:scale-105">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login</span>
                    </a>
                @endguest
            </li>
        </ul>
    </div>

    {{-- Overlay --}}
    <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden"></div>
</nav>

{{-- Script Sidebar --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileSidebar = document.getElementById('mobile-sidebar');
        const closeSidebar = document.getElementById('close-sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');
        const hamburgerLines = document.querySelectorAll('.mobile-menu-btn span');

        function openSidebar() {
            mobileSidebar.classList.remove('translate-x-full');
            sidebarOverlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            hamburgerLines[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
            hamburgerLines[1].style.opacity = '0';
            hamburgerLines[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
        }

        function closeSidebarFunc() {
            mobileSidebar.classList.add('translate-x-full');
            sidebarOverlay.classList.add('hidden');
            document.body.style.overflow = 'auto';
            hamburgerLines[0].style.transform = 'none';
            hamburgerLines[1].style.opacity = '1';
            hamburgerLines[2].style.transform = 'none';
        }

        mobileMenuBtn.addEventListener('click', openSidebar);
        closeSidebar.addEventListener('click', closeSidebarFunc);
        sidebarOverlay.addEventListener('click', closeSidebarFunc);

        mobileNavLinks.forEach(link => {
            link.addEventListener('click', closeSidebarFunc);
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !mobileSidebar.classList.contains('translate-x-full')) {
                closeSidebarFunc();
            }
        });
    });
</script>

<style>
    [x-cloak] { display: none !important; }

    html { scroll-behavior: smooth; }

    #main-navbar { z-index: 9999 !important; }

    .mobile-menu-btn span { transition: all 0.3s ease; }

    main { margin-top: 80px; }

    .mobile-sidebar { transition: transform 0.3s ease; }

    #sidebar-overlay { transition: opacity 0.3s ease; }
</style>