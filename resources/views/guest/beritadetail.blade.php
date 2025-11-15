@extends('guest.layouts.app')

@section('title', $post->judul . ' - SMKN 4 Bogor')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-teal-50/30 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Back Button -->
        <div class="mb-8">
            <a href="{{ route('guest.berita.index') }}"
                class="inline-flex items-center gap-2 text-teal-600 font-semibold hover:text-teal-700 transition-colors group">
                <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Berita
            </a>
        </div>

        <!-- Main Content -->
        <article class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Article Header -->
            <div class="p-8 border-b border-gray-100">
                <div class="flex flex-wrap items-center gap-4 mb-4">
                    <span class="bg-teal-100 text-teal-700 px-4 py-2 rounded-full text-sm font-semibold">
                        {{ $post->kategori->judul ?? 'Umum' }}
                    </span>
                    <div class="flex items-center gap-4 text-gray-500 text-sm">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>{{ $post->created_at->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ $post->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
                
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6 leading-tight">
                    {{ $post->judul }}
                </h1>

                <div class="flex items-center gap-4 text-gray-600">
                    <div class="w-10 h-10 bg-teal-500 rounded-full flex items-center justify-center text-white font-semibold">
                        {{ substr($post->petugas->username ?? 'A', 0, 1) }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">{{ $post->petugas->username ?? 'Admin' }}</p>
                        <p class="text-sm text-gray-500">Penulis</p>
                    </div>
                </div>
            </div>

            <!-- Featured Image -->
            @if(!empty($post->gambar))
            <div class="relative h-80 md:h-96">
                <img src="{{ $post->gambar }}"
                    alt="{{ $post->judul }}"
                    class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
            </div>
            @endif

            <!-- Article Content -->
            <div class="p-8">
                <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                    {!! $post->isi !!}
                </div>

                <!-- Like Section -->
                <div class="mt-12 pt-8 border-t border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Sukai Berita Ini?</h3>
                    @auth('web')
                    <button id="likeBtn"
                        data-post-id="{{ $post->id }}"
                        class="inline-flex items-center gap-3 px-6 py-3 bg-teal-500 hover:bg-teal-600 text-white font-semibold rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6 heart-icon {{ auth()->user()->likes->where('post_id', $post->id)->count() ? 'fill-white' : '' }}"
                            fill="{{ auth()->user()->likes->where('post_id', $post->id)->count() ? 'currentColor' : 'none' }}"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <span id="likeCount">{{ $post->likes->count() }}</span> Suka
                    </button>
                    @else
                    <div class="bg-teal-50 border border-teal-100 rounded-xl p-4">
                        <p class="text-gray-600">
                            <a href="{{ route('login') }}" class="text-teal-600 font-semibold hover:text-teal-700">Login</a> 
                            untuk menyukai berita ini.
                        </p>
                    </div>
                    @endauth
                </div>
            </div>
        </article>

        <!-- Comments Section -->
        <div class="mt-12 bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 bg-teal-500 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">Komentar</h3>
                    <p class="text-gray-600">Bagikan pendapat Anda tentang berita ini</p>
                </div>
            </div>

            @if($post->comments->count())
            <div class="space-y-6 mb-8">
                @foreach($post->comments as $comment)
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-100">
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-10 h-10 bg-teal-500 rounded-full flex items-center justify-center text-white font-semibold">
                            {{ substr($comment->user->name ?? 'A', 0, 1) }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $comment->user->name ?? 'Anonim' }}</p>
                            <p class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <p class="text-gray-700 leading-relaxed">{{ $comment->isi }}</p>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <p class="text-gray-500 text-lg">Belum ada komentar. Jadilah yang pertama!</p>
            </div>
            @endif

            <!-- Comment Form -->
            @auth('web')
            <form action="{{ route('guest.berita.comment', $post->id) }}" method="POST" class="mt-8">
                @csrf
                <div class="mb-4">
                    <textarea name="isi"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition duration-300 resize-none"
                        rows="4" 
                        placeholder="Tulis komentar Anda di sini..." 
                        required></textarea>
                </div>
                <button type="submit"
                    class="bg-teal-500 text-white px-8 py-3 rounded-xl font-semibold hover:bg-teal-600 transition-all duration-300 transform hover:scale-105 shadow-lg">
                    Kirim Komentar
                </button>
            </form>
            @else
            <div class="bg-teal-50 border border-teal-100 rounded-xl p-6 text-center">
                <p class="text-gray-600 mb-4">Silakan login untuk menulis komentar</p>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-teal-600 font-semibold hover:text-teal-700">
                    <span>Login Sekarang</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
            @endauth
        </div>
    </div>
</div>

{{-- AJAX script untuk like --}}
@auth('web')
<script>
    document.getElementById('likeBtn')?.addEventListener('click', function() {
        const postId = this.dataset.postId;
        const likeBtn = this;
        
        fetch(`/berita/${postId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
            })
            .then(res => res.json())
            .then(data => {
                const likeCount = document.getElementById('likeCount');
                const heartIcon = document.querySelector('.heart-icon');
                let count = parseInt(likeCount.innerText);

                if (data.status === 'liked') {
                    likeCount.innerText = count + 1;
                    heartIcon.classList.add('fill-white');
                    likeBtn.classList.add('scale-110');
                    setTimeout(() => likeBtn.classList.remove('scale-110'), 200);
                } else {
                    likeCount.innerText = count - 1;
                    heartIcon.classList.remove('fill-white');
                }
            })
            .catch(error => console.error('Error:', error));
    });
</script>
@endauth
@endsection