@extends('admin.adminlayout')

@section('title', 'Dashboard Admin')

@section('content')
    {{-- Header --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-cyan-800">Dashboard Admin</h2>
        <p class="text-cyan-600 mt-2">Kelola konten website galeri sekolah dengan mudah</p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition-all duration-300 border border-cyan-50">
            <div class="w-12 h-12 bg-cyan-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-folder text-xl text-cyan-600"></i>
            </div>
            <h3 class="text-3xl font-bold text-cyan-800">{{ $totalKategori }}</h3>
            <p class="text-cyan-600 font-medium">Kategori</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition-all duration-300 border border-cyan-50">
            <div class="w-12 h-12 bg-cyan-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-images text-xl text-cyan-600"></i>
            </div>
            <h3 class="text-3xl font-bold text-cyan-800">{{ $totalGaleri }}</h3>
            <p class="text-cyan-600 font-medium">Galeri</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition-all duration-300 border border-cyan-50">
            <div class="w-12 h-12 bg-cyan-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-file-text text-xl text-cyan-600"></i>
            </div>
            <h3 class="text-3xl font-bold text-cyan-800">{{ $totalPost }}</h3>
            <p class="text-cyan-600 font-medium">Postingan</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition-all duration-300 border border-cyan-50">
            <div class="w-12 h-12 bg-cyan-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-collection text-xl text-cyan-600"></i>
            </div>
            <h3 class="text-3xl font-bold text-cyan-800">{{ $totalFoto }}</h3>
            <p class="text-cyan-600 font-medium">Foto</p>
        </div>
    </div>

    {{-- Welcome Card --}}
    <div class="bg-gradient-to-r from-cyan-50 to-teal-50 rounded-2xl shadow-lg p-8 border border-cyan-100">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <h5 class="text-xl font-bold text-cyan-800 mb-3">Selamat datang, {{ $petugas->username }}! 👋</h5>
                <p class="text-cyan-700 leading-relaxed mb-6">
                    Gunakan menu di samping untuk mengelola konten website galeri sekolah.
                    Anda dapat menambah, mengedit, atau menghapus kategori, galeri, postingan, dan profil sekolah.
                </p>
                <a href="{{ route('admin.kategori.index') }}" 
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-cyan-500 to-teal-500 hover:from-cyan-600 hover:to-teal-600 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                   <i class="bi bi-gear-fill"></i>
                   Mulai Kelola Konten
                </a>
            </div>
            <div class="hidden md:block ml-6">
                <div class="w-16 h-16 bg-gradient-to-r from-cyan-500 to-teal-500 rounded-2xl flex items-center justify-center">
                    <i class="bi bi-speedometer2 text-2xl text-white"></i>
                </div>
            </div>
        </div>
    </div>
@endsection