<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom CSS -->
    <style>
        .sidebar-transition {
            transition: all 0.3s ease;
        }
        
        .sidebar-overlay {
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        .active-menu {
            background-color: rgba(255, 255, 255, 0.15);
            color: #14b8a6;
            border-left: 4px solid #14b8a6;
        }
        
        .hover-menu:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #14b8a6;
        }
        
        @media (max-width: 768px) {
            .sidebar-mobile {
                transform: translateX(-100%);
            }
            
            .sidebar-mobile.active {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <div class="flex min-h-screen">
        <!-- Mobile Sidebar Overlay -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden md:hidden"></div>

        <!-- Sidebar -->
        <aside id="sidebar" 
            class="w-64 bg-gradient-to-b from-teal-600 to-teal-800 text-white flex flex-col justify-between fixed md:relative z-40 sidebar-transition sidebar-mobile md:sidebar-mobile-active">
            <div>
                <!-- Header -->
                <div class="p-6 border-b border-white/10 flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold">Admin Panel</h1>
                        <p class="text-sm opacity-80 mt-1">{{ auth('petugas')->user()->username ?? 'Admin' }}</p>
                    </div>
                    <!-- Close button for mobile -->
                    <button id="closeSidebar" class="md:hidden text-white">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Menu -->
                <nav class="mt-6 space-y-2 px-3">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg transition sidebar-transition 
                        {{ request()->routeIs('admin.dashboard') ? 'active-menu' : 'hover-menu' }}">
                        <i class="fas fa-home w-5 text-center"></i> 
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.kategori.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg transition sidebar-transition 
                        {{ request()->routeIs('admin.kategori.*') ? 'active-menu' : 'hover-menu' }}">
                        <i class="fas fa-folder w-5 text-center"></i> 
                        <span>Kategori</span>
                    </a>
                    <a href="{{ route('admin.galeri.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg transition sidebar-transition 
                        {{ request()->routeIs('admin.galeri.*') ? 'active-menu' : 'hover-menu' }}">
                        <i class="fas fa-images w-5 text-center"></i> 
                        <span>Galeri</span>
                    </a>
                    <a href="{{ route('admin.posts.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg transition sidebar-transition 
                        {{ request()->routeIs('admin.posts.*') ? 'active-menu' : 'hover-menu' }}">
                        <i class="fas fa-file-alt w-5 text-center"></i> 
                        <span>Postingan</span>
                    </a>
                </nav>
            </div>

            <!-- Footer / Logout -->
            <div class="p-4 border-t border-white/10">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" 
                        class="w-full flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white py-3 rounded-lg transition sidebar-transition hover:text-teal-200">
                        <i class="fas fa-sign-out-alt"></i> 
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm z-20">
                <div class="flex items-center justify-between p-4">
                    <!-- Mobile menu button -->
                    <button id="openSidebar" class="md:hidden text-gray-600 hover:text-teal-600">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <!-- Search and User Info -->
                    <div class="flex items-center space-x-4 ml-auto">
                        <!-- Search Bar -->
                        <div class="hidden md:block relative">
                            <input type="text" placeholder="Search..." 
                                class="pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent w-64">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        
                        <!-- Notifications -->
                        <button class="relative p-2 text-gray-600 hover:text-teal-600">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute top-0 right-0 bg-red-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center">3</span>
                        </button>
                        
                        <!-- User Profile -->
                        <div class="flex items-center space-x-2">
                            <div class="w-10 h-10 bg-teal-500 rounded-full flex items-center justify-center text-white font-bold">
                                {{ substr(auth('petugas')->user()->username ?? 'A', 0, 1) }}
                            </div>
                            <span class="hidden md:block font-medium">{{ auth('petugas')->user()->username ?? 'Admin' }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 p-4 md:p-6 transition-all duration-300 bg-gray-50">
                <!-- Breadcrumb -->
                <div class="mb-6">
                    <nav class="flex" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-3">
                            <li class="inline-flex items-center">
                                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-teal-600">
                                    <i class="fas fa-home mr-2"></i>
                                    Dashboard
                                </a>
                            </li>
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                </div>
                
                <!-- Page Content -->
                @yield('content')
            </main>
        </div>
    </div>

    <!-- JavaScript for Sidebar Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const openSidebarBtn = document.getElementById('openSidebar');
            const closeSidebarBtn = document.getElementById('closeSidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            
            // Open sidebar on mobile
            openSidebarBtn.addEventListener('click', function() {
                sidebar.classList.add('active');
                sidebarOverlay.classList.remove('hidden');
            });
            
            // Close sidebar on mobile
            closeSidebarBtn.addEventListener('click', function() {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.add('hidden');
            });
            
            // Close sidebar when clicking on overlay
            sidebarOverlay.addEventListener('click', function() {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.add('hidden');
            });
            
            // Close sidebar when window is resized to desktop size
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768) {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.add('hidden');
                }
            });
        });
    </script>

</body>
</html>