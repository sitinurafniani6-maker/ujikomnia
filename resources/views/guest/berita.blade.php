@extends('guest.layouts.app')

@section('title', 'Berita Terbaru - SMKN 4 Bogor')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-teal-50/30 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header Section -->
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-6xl font-bold text-gray-800 mb-6">
                Berita <span class="text-teal-500">Terbaru</span>
            </h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Informasi terkini seputar kegiatan, prestasi, dan perkembangan SMKN 4 Bogor
            </p>
        </div>

        @if($berita->count())
            <!-- Featured News -->
            @php $featured = $berita->first() @endphp
            <div class="mb-16">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-500">
                    <div class="grid lg:grid-cols-2 gap-8">
                        <div class="relative h-80 lg:h-96">
                            <img 
                                src="{{ $featured->gambar ?? asset('images/default-news.jpg') }}" 
                                alt="{{ $featured->judul }}"
                                class="w-full h-full object-cover"
                            >
                            <div class="absolute top-6 left-6">
                                <span class="bg-teal-500 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                                    Featured
                                </span>
                            </div>
                            <div class="absolute bottom-6 left-6">
                                <span class="bg-white/90 backdrop-blur-sm text-gray-800 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $featured->kategori->judul ?? 'Umum' }}
                                </span>
                            </div>
                        </div>
                        <div class="p-8 flex flex-col justify-center">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="flex items-center gap-2 text-gray-500">
                                    <svg class="w-5 h-5 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>{{ $featured->created_at->format('d M Y') }}</span>
                                </div>
                                <div class="flex items-center gap-2 text-gray-500">
                                    <svg class="w-5 h-5 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>{{ $featured->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <h2 class="text-3xl font-bold text-gray-800 mb-4 leading-tight">
                                {{ $featured->judul }}
                            </h2>
                            <p class="text-gray-600 mb-6 text-lg leading-relaxed line-clamp-3">
                                {{ Str::limit(strip_tags($featured->isi), 200, '...') }}
                            </p>
                            <div class="flex items-center justify-between mt-auto">
                                <a 
                                    href="{{ route('guest.berita.show', $featured->id) }}" 
                                    class="inline-flex items-center gap-2 bg-teal-500 hover:bg-teal-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg"
                                >
                                    <span>Baca Selengkapnya</span>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </a>
                                <div class="flex items-center text-gray-500">
                                    <svg class="w-5 h-5 mr-2 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span class="font-medium">{{ rand(100, 1000) }} views</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- News Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                @foreach($berita->skip(1) as $item)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 group">
                        <div class="relative h-48 overflow-hidden">
                            <img 
                                src="{{ $item->gambar ?? asset('images/default-news.jpg') }}" 
                                alt="{{ $item->judul }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                            >
                            <div class="absolute top-4 left-4">
                                <span class="bg-teal-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                    {{ $item->kategori->judul ?? 'Umum' }}
                                </span>
                            </div>
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <span class="text-white font-semibold">Baca Selengkapnya</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-gray-500 text-sm mb-3">
                                <svg class="w-4 h-4 mr-2 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $item->created_at->format('d M Y') }}
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2 leading-tight group-hover:text-teal-600 transition-colors">
                                {{ $item->judul }}
                            </h3>
                            <p class="text-gray-600 mb-4 line-clamp-3 leading-relaxed text-sm">
                                {{ Str::limit(strip_tags($item->isi), 120, '...') }}
                            </p>
                            <a 
                                href="{{ route('guest.berita.show', $item->id) }}" 
                                class="inline-flex items-center text-teal-600 font-semibold hover:text-teal-700 transition-colors group"
                            >
                                <span>Baca Selengkapnya</span>
                                <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Load More Button -->
            <div class="text-center">
                <button class="bg-teal-500 text-white px-8 py-4 rounded-xl font-semibold hover:bg-teal-600 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                    <span class="flex items-center gap-2">
                        <span>Muat Lebih Banyak</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                        </svg>
                    </span>
                </button>
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-20">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9m0 0v12m0 0h6m-6 0H9"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-700 mb-4">Belum Ada Berita</h3>
                    <p class="text-gray-500 text-lg mb-8">
                        Saat ini belum ada berita yang tersedia. Silakan kembali lagi nanti untuk update berita terbaru.
                    </p>
                    <a href="{{ route('guest.berita.index') }}" class="inline-flex items-center gap-2 text-teal-600 font-semibold hover:text-teal-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Refresh Halaman
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection