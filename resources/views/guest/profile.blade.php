@extends('guest.layouts.app')

@section('title', 'Profil Sekolah - SMKN 4 Bogor')

@section('content')
{{-- Hero Section --}}
<section class="relative bg-gradient-to-br from-teal-500 to-teal-600 text-white py-16 md:py-24 overflow-hidden">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="absolute top-0 right-0 w-64 h-64 bg-teal-400/20 rounded-full -translate-y-32 translate-x-32"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-teal-300/10 rounded-full translate-y-48 -translate-x-48"></div>
    
    <div class="relative max-w-7xl mx-auto px-4">
        <div class="flex flex-col lg:flex-row items-center gap-12">
            {{-- Foto Kepala Sekolah --}}
            <div class="lg:w-2/5 flex justify-center">
                <div class="relative">
                    <div class="w-72 h-72 rounded-2xl overflow-hidden shadow-2xl border-4 border-white/20">
                        <img src="{{ $profileData['images/kepala-sekola.jpg']->isi ?? asset('images/kepala-sekola.jpg') }}" 
                             alt="Kepala Sekolah SMKN 4 Bogor" 
                             class="w-full h-full object-cover">
                    </div>
                    <div class="absolute -bottom-4 -right-4 bg-teal-500 text-white px-6 py-2 rounded-xl font-semibold shadow-lg">
                        Kepala Sekolah
                    </div>
                </div>
            </div>
            
            {{-- Konten Teks --}}
            <div class="lg:w-3/5 text-center lg:text-left">
                <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                    Profil <span class="text-teal-200">SMKN 4 Bogor</span>
                </h1>
                <div class="mb-8">
                    <h2 class="text-2xl md:text-3xl font-semibold text-teal-100 mb-3">
                        {{ $profileData['nama_kepala_sekolah']->isi ?? 'Drs. Mulya Murprihartono, M.Si' }}
                    </h2>
                    <p class="text-teal-200/80 text-lg">Kepala SMKN 4 Bogor</p>
                </div>
                <p class="text-xl mb-10 leading-relaxed max-w-3xl text-teal-100">
                    {{ $profileData['tagline']->isi ?? 'Sekolah Unggul Berbasis Teknologi, Lingkungan, dan Karakter yang telah menghasilkan lulusan kompeten dan berdaya saing tinggi di dunia kerja sejak tahun 1980.' }}
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#visi-misi"
                       class="inline-flex items-center gap-2 bg-white text-teal-600 font-semibold px-8 py-4 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                       <span>Visi & Misi</span>
                       <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                       </svg>
                    </a>
                    <a href="#sejarah"
                       class="inline-flex items-center gap-2 border-2 border-white text-white font-semibold px-8 py-4 rounded-xl hover:bg-white/10 transition-all duration-300">
                       <span>Sejarah Sekolah</span>
                       <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                       </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Sejarah Sekolah --}}
<section id="sejarah" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="relative">
                <div class="bg-teal-500 rounded-2xl p-2 transform rotate-2">
                    <img src="{{ $profileData['foto_gedung']->isi ?? '/images/bangunan.JPG' }}" 
                         alt="Gedung SMKN 4 Bogor"
                         class="rounded-xl w-full h-96 object-cover transform -rotate-2 shadow-2xl">
                </div>
                <div class="absolute -bottom-6 -left-6 bg-teal-100 rounded-xl p-4 shadow-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-teal-500 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-teal-700">Sejak 1980</p>
                            <p class="text-sm text-gray-600">Berdiri & Berkembang</p>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mb-6">
                    Sejarah <span class="text-teal-500">Singkat</span>
                </h2>
                <div class="prose prose-lg text-gray-600 leading-relaxed">
                    {!! $profileData['sejarah']->isi ?? '
                    <p class="mb-6 text-lg">SMKN 4 Bogor berdiri pada tahun 1980 sebagai bagian dari upaya pemerintah dalam meningkatkan mutu pendidikan kejuruan di Kota Bogor. Seiring waktu, sekolah ini berkembang menjadi salah satu SMK unggulan dengan berbagai jurusan yang relevan dengan kebutuhan industri.</p>
                    <p class="text-lg">Berlokasi strategis di tengah kota, SMKN 4 Bogor telah menghasilkan ribuan lulusan kompeten dan berdaya saing tinggi di dunia kerja.</p>
                    ' !!}
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Visi Misi --}}
<section id="visi-misi" class="py-20 bg-gradient-to-br from-teal-50 to-teal-100/50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mb-4">
                Visi & <span class="text-teal-500">Misi</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Pedoman dan arah dalam mewujudkan pendidikan berkualitas
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 gap-8">
            {{-- Visi Card --}}
            <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 bg-teal-500 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">Visi</h3>
                </div>
                <blockquote class="text-xl italic text-teal-700 font-medium leading-relaxed border-l-4 border-teal-500 pl-6">
                    "{{ $profileData['visi']->isi ?? 'Menjadi SMK Unggul yang Berbudaya Lingkungan dan Berdaya Saing Global.' }}"
                </blockquote>
            </div>

            {{-- Misi Card --}}
            <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 bg-teal-500 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">Misi</h3>
                </div>
                <div class="space-y-4">
                    @if(isset($profileData['misi']))
                        {!! $profileData['misi']->isi !!}
                    @else
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3">
                                <div class="w-6 h-6 bg-teal-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                    <div class="w-2 h-2 bg-teal-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-700">Menyelenggarakan pendidikan dan pelatihan berbasis kompetensi sesuai kebutuhan dunia kerja</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="w-6 h-6 bg-teal-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                    <div class="w-2 h-2 bg-teal-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-700">Meningkatkan profesionalisme tenaga pendidik dan kependidikan</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="w-6 h-6 bg-teal-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                    <div class="w-2 h-2 bg-teal-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-700">Membentuk peserta didik berkarakter disiplin, tangguh, dan peduli lingkungan</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="w-6 h-6 bg-teal-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                    <div class="w-2 h-2 bg-teal-500 rounded-full"></div>
                                </div>
                                <span class="text-gray-700">Menjalin kerjasama dengan dunia industri dan lembaga pendidikan tinggi</span>
                            </li>
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Fasilitas Sekolah --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mb-4">
                Fasilitas <span class="text-teal-500">Sekolah</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Sarana dan prasarana yang mendukung proses belajar mengajar
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
            @php
                $fasilitas = [];
                if(isset($profileData['fasilitas'])) {
                    $fasilitas = json_decode($profileData['fasilitas']->isi, true);
                } else {
                    $fasilitas = [
                        ['nama' => 'Bengkel Otomotif', 'icon' => '🔧', 'desc' => 'Bengkel lengkap untuk praktik otomotif'],
                        ['nama' => 'Perpustakaan', 'icon' => '📚', 'desc' => 'Koleksi buku lengkap dan ruang baca nyaman'],
                        ['nama' => 'Masjid Sekolah', 'icon' => '🕌', 'desc' => 'Tempat ibadah yang nyaman dan representatif'],
                        ['nama' => 'Lapangan Olahraga', 'icon' => '⚽', 'desc' => 'Lapangan serbaguna untuk berbagai kegiatan olahraga'],
                    ];
                }
            @endphp
            
            @foreach($fasilitas as $fasilitasItem)
            <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 group">
                <div class="w-20 h-20 bg-teal-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-teal-500 transition-colors duration-300">
                    <span class="text-3xl">{{ $fasilitasItem['icon'] }}</span>
                </div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">{{ $fasilitasItem['nama'] }}</h3>
                <p class="text-gray-600 text-sm mb-3">{{ $fasilitasItem['desc'] ?? 'Fasilitas pendukung pembelajaran' }}</p>
                <div class="w-8 h-1 bg-teal-500 rounded-full mx-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Lokasi Sekolah --}}
<section class="py-20 bg-gradient-to-br from-teal-50 to-teal-100/30">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mb-4">
                Lokasi <span class="text-teal-500">Sekolah</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Temukan kami di lokasi strategis Kota Bogor
            </p>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 items-start">
            {{-- Map Embed --}}
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                <div class="h-96 w-full">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.049839558919!2d106.8246939!3d-6.640733399999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c8b16ee07ef5%3A0x14ab253dd267de49!2sSMK%20Negeri%204%20Bogor%20(Nebrazka)!5e0!3m2!1sid!2sid!4v1762806164085!5m2!1sid!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        class="rounded-2xl">
                    </iframe>
                </div>
                <div class="p-6 border-t border-gray-100">
                    <h3 class="font-bold text-gray-800 text-lg mb-2">SMKN 4 Bogor</h3>
                    <p class="text-gray-600">Jl. Raya Tajur No. 69, Kota Bogor, Jawa Barat</p>
                </div>
            </div>

            {{-- Contact Info --}}
            <div class="space-y-6">
                <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">Informasi Kontak</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 p-4 bg-teal-50 rounded-xl">
                            <div class="w-12 h-12 bg-teal-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Alamat</p>
                                <p class="text-gray-600">Jl. Raya Tajur No. 69, Kota Bogor</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 p-4 bg-teal-50 rounded-xl">
                            <div class="w-12 h-12 bg-teal-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Telepon</p>
                                <p class="text-gray-600">(0251) 8322411</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 p-4 bg-teal-50 rounded-xl">
                            <div class="w-12 h-12 bg-teal-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Email</p>
                                <p class="text-gray-600">info@smkn4bogor.sch.id</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 p-4 bg-teal-50 rounded-xl">
                            <div class="w-12 h-12 bg-teal-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Jam Operasional</p>
                                <p class="text-gray-600">Senin - Jumat: 07:00 - 16:00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-teal-500 rounded-2xl p-6 text-white text-center">
                    <h4 class="font-bold text-lg mb-2">Butuh Informasi Lebih Lanjut?</h4>
                    <p class="mb-4 text-teal-100">Jangan ragu untuk menghubungi kami</p>
                    <a href="tel:+622518322411" 
                       class="inline-flex items-center gap-2 bg-white text-teal-600 px-6 py-3 rounded-xl font-semibold hover:bg-gray-100 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        Hubungi Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection