@extends('guest.layouts.app')

@section('title', $post->judul ?? 'Detail Galeri')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-teal-50/30 py-8">
    <div class="max-w-7xl mx-auto px-4">
        
        {{-- Main Content Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- Gallery Slider Section --}}
            <div class="lg:col-span-2">
                {{-- Slider Container --}}
                <div class="relative group bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="relative aspect-[4/3] w-full">
                        <div id="slider" class="w-full h-full relative">
                            @foreach($post->galery as $galeri)
                                @foreach($galeri->foto as $foto)
                                    <img src="{{ $foto->file }}" 
                                        class="absolute top-0 left-0 w-full h-full object-cover opacity-0 transition-opacity duration-700 ease-in-out"
                                        alt="{{ $foto->judul ?? 'Foto Album' }}"
                                        loading="lazy">
                                @endforeach
                            @endforeach
                        </div>

                        {{-- Navigation Buttons --}}
                        <button id="prev" class="hidden group-hover:flex absolute left-4 top-1/2 -translate-y-1/2 bg-white/90 text-teal-600 rounded-full p-3 backdrop-blur-sm hover:bg-white hover:scale-110 transition-all duration-300 shadow-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <button id="next" class="hidden group-hover:flex absolute right-4 top-1/2 -translate-y-1/2 bg-white/90 text-teal-600 rounded-full p-3 backdrop-blur-sm hover:bg-white hover:scale-110 transition-all duration-300 shadow-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        {{-- Photo Counter --}}
                        <div class="absolute bottom-4 left-4 bg-black/60 text-white px-3 py-2 rounded-full text-sm font-medium backdrop-blur-sm">
                            <span id="current-slide">1</span> / <span id="total-slides">{{ $post->galery->sum(fn($galeri) => $galeri->foto->count()) }}</span>
                        </div>
                    </div>
                </div>

                {{-- Post Details --}}
                <div class="mt-8 bg-white rounded-2xl shadow-lg p-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $post->judul }}</h1>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        {{ $post->deskripsi ?? 'Tidak ada deskripsi yang tersedia.' }}
                    </p>
                    
                    {{-- Meta Information --}}
                    <div class="flex items-center gap-6 mt-6 pt-6 border-t border-gray-100">
                        <div class="flex items-center gap-2 text-gray-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>{{ $post->created_at->format('d M Y') }}</span>
                        </div>
                        @if($post->kategori)
                        <div class="flex items-center gap-2 text-teal-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                            <span>{{ $post->kategori->judul }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Sidebar - Interactions --}}
            <div class="space-y-6">
                {{-- Like Section --}}
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Suka Galeri Ini?</h3>
                    @auth
                    <button id="like-btn" 
                        data-id="{{ $post->id }}" 
                        class="w-full flex items-center justify-center gap-3 px-6 py-4 bg-gradient-to-r from-teal-500 to-teal-600 text-white rounded-xl font-semibold hover:from-teal-600 hover:to-teal-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                        </svg>
                        <span>Suka</span>
                        <span id="like-count" class="bg-white/20 px-2 py-1 rounded-full text-sm">{{ $post->likes->count() }}</span>
                    </button>
                    @else
                    <div class="text-center p-4 bg-teal-50 rounded-xl border border-teal-100">
                        <p class="text-gray-600 mb-2">Silakan login untuk menyukai galeri</p>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-teal-600 font-semibold hover:text-teal-700 transition-colors">
                            Login Sekarang
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                    @endauth
                </div>

                {{-- Comments Section --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    {{-- Comments Header --}}
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            <svg class="w-6 h-6 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            Komentar
                            <span class="bg-teal-100 text-teal-600 px-2 py-1 rounded-full text-sm font-medium">
                                {{ $post->comments->count() }}
                            </span>
                        </h3>
                    </div>

                    {{-- Comments List --}}
                    <div class="max-h-96 overflow-y-auto p-6 space-y-4">
                        @forelse($post->comments as $comment)
                            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-8 h-8 bg-teal-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                        {{ substr($comment->user->name ?? 'G', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $comment->user->name ?? 'Guest' }}</p>
                                        <p class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <p class="text-gray-700 text-sm leading-relaxed">{{ $comment->isi }}</p>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                <p class="text-gray-500">Belum ada komentar. Jadilah yang pertama!</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Comment Form --}}
                    @auth
                    <div class="p-6 border-t border-gray-100">
                        <form action="{{ route('guest.galeri.comment', $post->id) }}" method="POST">
                            @csrf
                            <textarea name="isi" rows="3" 
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition duration-300 resize-none"
                                placeholder="Tulis komentar Anda..."></textarea>
                            <button type="submit" 
                                class="w-full mt-3 bg-teal-500 text-white py-3 rounded-xl font-semibold hover:bg-teal-600 transition duration-300 transform hover:scale-105">
                                Kirim Komentar
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="p-6 border-t border-gray-100 text-center bg-teal-50">
                        <p class="text-gray-600 mb-2">Silakan login untuk berkomentar</p>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-teal-600 font-semibold hover:text-teal-700 transition-colors">
                            Login untuk Berkomentar
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Slider Script --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const images = document.querySelectorAll('#slider img');
    const currentSlideEl = document.getElementById('current-slide');
    const totalSlidesEl = document.getElementById('total-slides');
    let current = 0;
    const intervalTime = 5000;
    let slideInterval;

    // Initialize slider
    function initSlider() {
        totalSlidesEl.textContent = images.length;
        
        if (images.length > 0) {
            images[current].classList.add('opacity-100');
            currentSlideEl.textContent = current + 1;
            slideInterval = setInterval(nextSlide, intervalTime);
        }
    }

    function showSlide(index) {
        images.forEach(img => img.classList.remove('opacity-100'));
        images[index].classList.add('opacity-100');
        currentSlideEl.textContent = index + 1;
    }

    function nextSlide() {
        current = (current + 1) % images.length;
        showSlide(current);
    }

    function prevSlide() {
        current = (current - 1 + images.length) % images.length;
        showSlide(current);
    }

    function resetInterval() {
        clearInterval(slideInterval);
        slideInterval = setInterval(nextSlide, intervalTime);
    }

    // Event listeners
    document.getElementById('next')?.addEventListener('click', () => {
        nextSlide();
        resetInterval();
    });

    document.getElementById('prev')?.addEventListener('click', () => {
        prevSlide();
        resetInterval();
    });

    // Like functionality
    const likeBtn = document.getElementById('like-btn');
    if (likeBtn) {
        likeBtn.addEventListener('click', async () => {
            const postId = likeBtn.dataset.id;
            const url = `/galeri/${postId}/like`;
            const likeCount = document.getElementById('like-count');

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                });

                const data = await response.json();
                let count = parseInt(likeCount.textContent);

                if (data.status === 'liked') {
                    likeCount.textContent = count + 1;
                    likeBtn.classList.add('scale-110');
                    setTimeout(() => likeBtn.classList.remove('scale-110'), 200);
                } else if (data.status === 'unliked') {
                    likeCount.textContent = count - 1;
                }
            } catch (error) {
                console.error('Error:', error);
            }
        });
    }

    // Initialize slider
    initSlider();
});
</script>
@endsection