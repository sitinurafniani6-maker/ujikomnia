@extends('guest.layouts.app')

@section('title', 'Galeri - SMKN 4 Bogor')

@section('content')

{{-- Header Section --}}
<section class="bg-gradient-to-br from-teal-500 to-teal-600 py-20 md:py-24 text-white">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-6xl font-bold mb-6">Jelajahi Galeri Kami</h1>
        <p class="text-xl md:text-2xl text-teal-100 max-w-3xl mx-auto leading-relaxed">
            Dokumentasi momen berharga dan kegiatan sekolah SMKN 4 Bogor
        </p>
    </div>
</section>

{{-- Search Section --}}
<section class="py-12 bg-white border-b border-gray-100">
    <div class="max-w-2xl mx-auto px-4">
        <div class="relative">
            <input type="text"
                id="search-input"
                placeholder="Cari album galeri..."
                class="w-full px-6 py-4 pl-12 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all duration-300 shadow-sm hover:shadow-md">
            <svg class="w-5 h-5 absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
    </div>
</section>

{{-- Gallery Grid --}}
<section class="py-16 bg-gray-50/50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="gallery-container">
            @foreach($galeri as $album)
            @php
            $galeryPertama = $album->galery->first();
            $fotoUtama = $galeryPertama ? $galeryPertama->foto->first() : null;
            $totalFoto = $album->galery->sum(function($galery) {
            return $galery->foto->count();
            });
            @endphp

            <div class="gallery-item group"
                data-category="{{ $album->kategori->judul ?? 'all' }}"
                data-title="{{ strtolower($album->judul) }}">
                <a href="{{ route('guest.galeri.show', $album->id) }}" class="block h-full">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 border border-gray-100 h-full flex flex-col">

                        {{-- Image Container --}}
                        <div class="relative overflow-hidden aspect-[4/3] flex-shrink-0">
                            <img src="{{ $fotoUtama ? $fotoUtama->file : asset('images/default-album.jpg') }}"
                                alt="{{ $album->judul }}"
                                class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                                loading="lazy">

                            {{-- Gradient Overlay --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

                            {{-- Photo Count Badge --}}
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm rounded-full px-3 py-2 shadow-lg">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M4 5a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V7a2 2 0 00-2-2h-1.586a1 1 0 01-.707-.293l-1.121-1.121A2 2 0 0011.172 3H8.828a2 2 0 00-1.414.586L6.293 4.707A1 1 0 015.586 5H4zm6 9a3 3 0 100-6 3 3 0 000 6z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm font-bold text-gray-800">{{ $totalFoto }} foto</span>
                                </div>
                            </div>

                            {{-- Category Badge --}}
                            @if($album->kategori)
                            <div class="absolute top-4 left-4">
                                <span class="bg-teal-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                    {{ $album->kategori->judul }}
                                </span>
                            </div>
                            @endif

                            {{-- Hover Action --}}
                            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 opacity-0 group-hover:opacity-100 transition duration-500">
                                <div class="bg-teal-500 text-white px-6 py-3 rounded-full font-semibold shadow-lg transform group-hover:scale-105 transition duration-300">
                                    Lihat Album
                                </div>
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="font-bold text-xl text-gray-800 mb-3 group-hover:text-teal-600 transition duration-300 line-clamp-2 leading-tight flex-grow">
                                {{ $album->judul }}
                            </h3>

                            <p class="text-gray-600 text-sm mb-4 line-clamp-2 leading-relaxed">
                                {{ $album->deskripsi ?? 'Kumpulan foto dokumentasi kegiatan' }}
                            </p>

                            <div class="flex justify-between items-center text-sm text-gray-500 border-t border-gray-100 pt-4 mt-auto">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-gray-600">{{ $album->created_at->format('d M Y') }}</span>
                                </div>
                                <div class="flex items-center space-x-1 text-teal-600 font-semibold group-hover:text-teal-700 transition-colors">
                                    <span>Detail</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                    </div>
                </a>
            </div>
            @endforeach
        </div>

        {{-- Empty State --}}
        @if($galeri->count() === 0)
        <div class="text-center py-20">
            <div class="max-w-md mx-auto">
                <div class="w-24 h-24 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-700 mb-4">Belum Ada Album Galeri</h3>
                <p class="text-gray-500 text-lg">
                    Saat ini belum ada album galeri yang tersedia. Silakan kembali lagi nanti.
                </p>
            </div>
        </div>
        @endif

        {{-- Load More Button --}}
        @if($galeri->count() > 8)
        <div class="text-center mt-16">
            <button id="load-more" class="bg-teal-500 text-white px-8 py-4 rounded-xl font-semibold hover:bg-teal-600 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <span class="flex items-center space-x-3">
                    <span>Muat Lebih Banyak</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </span>
            </button>
        </div>
        @endif
    </div>
</section>

{{-- Styles --}}
<style>
    .gallery-item {
        opacity: 1;
        transform: translateY(0);
        transition: all 0.5s ease;
    }

    .gallery-item.hidden {
        opacity: 0;
        transform: translateY(20px);
        display: none;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .gallery-item {
        animation: fadeInUp 0.6s ease-out;
    }
</style>

{{-- Scripts --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const galleryItems = document.querySelectorAll('.gallery-item');
        const loadMoreBtn = document.getElementById('load-more');
        const searchInput = document.getElementById('search-input');

        // Initially show only 8 items
        let visibleCount = 8;
        galleryItems.forEach((item, index) => {
            if (index >= visibleCount) {
                item.classList.add('hidden');
            }
        });

        // Load More functionality
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', function() {
                const hiddenItems = Array.from(document.querySelectorAll('.gallery-item.hidden'));
                const nextItems = hiddenItems.slice(0, 4);
                
                nextItems.forEach(item => {
                    item.classList.remove('hidden');
                    item.style.animation = 'fadeInUp 0.6s ease-out';
                });

                // Hide load more button if no more items
                if (document.querySelectorAll('.gallery-item.hidden').length === 0) {
                    loadMoreBtn.style.display = 'none';
                }
            });
        }

        // Search functionality
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                
                galleryItems.forEach(item => {
                    const title = item.getAttribute('data-title');
                    const category = item.getAttribute('data-category').toLowerCase();
                    
                    if (title.includes(searchTerm) || category.includes(searchTerm)) {
                        item.classList.remove('hidden');
                    } else {
                        item.classList.add('hidden');
                    }
                });

                // Show load more button when searching
                if (loadMoreBtn) {
                    loadMoreBtn.style.display = 'block';
                }
            });
        }

        // Add animation delay for staggered effect
        galleryItems.forEach((item, index) => {
            item.style.animationDelay = `${index * 0.1}s`;
        });
    });
</script>

@endsection