@extends('admin.adminlayout')

@section('title', 'Daftar Galeri')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-2xl font-bold text-gray-800">Daftar Galeri</h2>
    <a href="{{ route($routePrefix . '.create') }}"
       class="inline-flex items-center px-4 py-2 bg-teal-500 hover:bg-teal-600 text-white rounded-lg transition duration-200">
        <i class="bi bi-plus-circle mr-2"></i> Tambah Galeri
    </a>
</div>

{{-- Notifikasi --}}
@if (session('success'))
    <div class="bg-teal-50 border border-teal-200 text-teal-700 px-4 py-3 rounded-lg mb-6">
        {{ session('success') }}
    </div>
@endif

{{-- Grid Galeri --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse ($galeri as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition duration-200 overflow-hidden">
            {{-- Thumbnail --}}
            <div class="relative h-48 bg-gray-100">
                @php
                    $thumb = $item->foto->first()->file ?? null;
                @endphp

                @if ($thumb)
                    <img src="{{ $thumb }}" 
                         alt="Thumbnail Galeri" 
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                        <i class="bi bi-image text-4xl"></i>
                    </div>
                @endif
                
                {{-- Badge Status --}}
                <div class="absolute top-3 left-3">
                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $item->status ? 'bg-teal-100 text-teal-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $item->status ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
            </div>

            {{-- Content --}}
            <div class="p-4">
                <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2">
                    {{ $item->post->judul ?? 'Tanpa Judul' }}
                </h3>
                <div class="flex justify-between items-center text-sm text-gray-500">
                    <span>Posisi: {{ $item->position }}</span>
                    <span>{{ $item->foto->count() }} foto</span>
                </div>
            </div>

            {{-- Actions --}}
            <div class="px-4 py-3 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                <a href="{{ route($routePrefix . '.show', $item->id) }}" 
                   class="text-teal-600 hover:text-teal-700 text-sm font-medium transition duration-200">
                    Lihat Detail
                </a>
                
                <form action="{{ route($routePrefix . '.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Yakin hapus galeri ini?')"
                            class="text-red-500 hover:text-red-700 transition duration-200">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <i class="bi bi-image text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">Belum ada data galeri</p>
        </div>
    @endforelse
</div>
@endsection