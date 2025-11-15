@extends('guest.layouts.app')

@section('title', 'Beranda - SMKN 4 Bogor')

@section('content')
{{-- Hero Section --}}

<div class="hero relative text-center text-white py-16 md:py-28"
    style="background: url('/images/herosection.JPG') center/cover no-repeat;">
    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>

    <div class="relative max-w-3xl mx-auto px-4">
        <h1 class="text-3xl md:text-5xl font-bold mb-4">Selamat Datang di <br> SMKN 4 Bogor</h1>
        <p class="text-base md:text-xl mb-8">Mewujudkan Pendidikan Berkualitas, Berkarakter, dan Berwawasan Lingkungan</p>
    </div>
</div>

{{-- Tentang Sekolah --}}
<section id="tentang" class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mb-6">
                    Tentang <span class="text-teal-500">SMKN 4 Bogor</span>
                </h2>
                <div class="space-y-4 text-gray-600 leading-relaxed">
                    <p class="text-lg">
                        SMKN 4 Bogor merupakan salah satu sekolah menengah kejuruan terkemuka di Kota Bogor 
                        yang telah berdiri sejak tahun 1980. Kami berkomitmen untuk menghasilkan lulusan 
                        yang kompeten, berkarakter kuat, dan siap bersaing di dunia kerja.
                    </p>
                    <p class="text-lg">
                        Dengan fasilitas yang lengkap dan tenaga pengajar yang profesional, kami menyelenggarakan 
                        pendidikan berbasis kompetensi yang mengintegrasikan pengetahuan, keterampilan, dan 
                        sikap kerja sesuai dengan perkembangan industri.
                    </p>
                    <blockquote class="border-l-4 border-teal-500 pl-4 italic text-teal-700 font-medium">
                        "Menjadi SMK Unggul yang Berbudaya Lingkungan dan Berdaya Saing Global"
                    </blockquote>
                </div>
            </div>
            <div class="relative">
                <div class="bg-teal-500 rounded-2xl p-1 transform rotate-2">
                    <img src="/images/kepala-sekola.jpg" alt="Kepala Sekolah" 
                         class="rounded-xl w-full h-80 object-cover transform -rotate-2 shadow-lg">
                </div>
                <div class="absolute -bottom-6 -left-6 bg-teal-100 rounded-lg p-4 shadow-lg">
                    <p class="font-semibold text-teal-700">Drs. Mulya Muprihartono</p>
                    <p class="text-sm text-gray-600">Pimpinan SMKN 4 Bogor</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Jurusan Unggulan --}}
<section class="py-16 md:py-24 bg-gradient-to-br from-teal-50 to-teal-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mb-4">
                Jurusan <span class="text-teal-500">Unggulan</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Program keahlian yang dirancang untuk mempersiapkan siswa menghadapi tantangan industri modern
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @php
                $jurusan = [
                    ['img'=>'/images/tpfl.png','nama'=>'Teknik Pengelasan & Fabrikasi Logam'],
                    ['img'=>'/images/TO.png','nama'=>'Teknik Otomotif'],
                    ['img'=>'/images/tjkt.png','nama'=>'Teknik Jaringan Komputer'],
                    ['img'=>'/images/PPLG.png','nama'=>'Pengembangan Perangkat Lunak & Gim'],
                ];
            @endphp
            
            @foreach($jurusan as $j)
            <div class="bg-white rounded-2xl p-6 text-center shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="bg-teal-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <img src="{{ $j['img'] }}" alt="{{ $j['nama'] }}" 
                         class="w-12 h-12 object-contain" loading="lazy">
                </div>
                <h3 class="font-semibold text-gray-800 text-lg mb-2">{{ $j['nama'] }}</h3>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Galeri Terbaru --}}
<section class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mb-4">
                Galeri <span class="text-teal-500">Terbaru</span>
            </h2>
            <p class="text-xl text-gray-600">Momen berharga dalam kegiatan sekolah</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            @forelse($fotoTerbaru as $post)
                @php
                    $thumbnail = optional($post->galery->first()?->foto->first())->file;
                @endphp

                <div class="group relative bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                    @if($thumbnail)
                        <img src="{{ $thumbnail }}" alt="{{ $post->judul }}" 
                             class="w-full h-48 object-cover group-hover:scale-110 transition duration-500" loading="lazy">
                    @else
                        <img src="{{ asset('images/no-image.jpg') }}" alt="Tidak ada gambar" 
                             class="w-full h-48 object-cover" loading="lazy">
                    @endif
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                        <span class="text-white font-semibold">Lihat Detail</span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 text-sm line-clamp-2">{{ $post->judul }}</h3>
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center py-12">
                    <div class="text-gray-400 text-6xl mb-4">📷</div>
                    <p class="text-gray-500 text-lg">Belum ada foto yang diunggah.</p>
                </div>
            @endforelse
        </div>

        <div class="text-center">
            <a href="{{ route('guest.galeri.index') }}" 
               class="inline-flex items-center gap-2 bg-teal-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-teal-600 transition-all duration-300 transform hover:scale-105">
                Lihat Semua Galeri
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- Berita Terbaru --}}
<section class="py-16 md:py-24 bg-gradient-to-br from-gray-50 to-teal-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mb-4">
                Berita <span class="text-teal-500">Terbaru</span>
            </h2>
            <p class="text-xl text-gray-600">Informasi terkini seputar kegiatan sekolah</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 mb-12">
            @forelse($beritaTerbaru as $berita)
                <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2">
                            <a href="{{ route('guest.berita.show', $berita->id) }}" class="hover:text-teal-500 transition-colors">
                                {{ $berita->judul }}
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4 line-clamp-3 leading-relaxed">
                            {{ Str::limit(strip_tags($berita->isi), 120) }}
                        </p>
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <span>Oleh {{ $berita->petugas->username ?? 'Admin' }}</span>
                            <a href="{{ route('guest.berita.show', $berita->id) }}" class="text-teal-500 font-semibold hover:text-teal-600">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-2 text-center py-12">
                    <div class="text-gray-400 text-6xl mb-4">📰</div>
                    <p class="text-gray-500 text-lg">Belum ada berita terbaru.</p>
                </div>
            @endforelse
        </div>

        <div class="text-center">
            <a href="{{ route('guest.berita.index') }}"
               class="inline-flex items-center gap-2 bg-teal-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-teal-600 transition-all duration-300 transform hover:scale-105">
                Lihat Semua Berita
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>
@endsection