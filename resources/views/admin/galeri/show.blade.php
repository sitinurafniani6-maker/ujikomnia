@extends('admin.adminlayout')

@section('title', 'Detail Galeri')

@section('content')
<div class="flex items-center justify-between mb-8">
    <h2 class="text-2xl font-bold text-gray-800">Detail Galeri</h2>
    <div class="flex space-x-3">
        <a href="{{ route('admin.galeri.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition duration-200">
            <i class="bi bi-arrow-left mr-2"></i> Kembali
        </a>
        <a href="{{ route('admin.foto.create', $galeri->id) }}"
           class="inline-flex items-center px-4 py-2 bg-teal-500 hover:bg-teal-600 text-white rounded-lg transition duration-200">
            <i class="bi bi-plus-circle mr-2"></i> Tambah Foto
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="space-y-1">
            <h3 class="text-lg font-semibold text-gray-800">Informasi Galeri</h3>
            <p class="text-sm text-gray-600">Nama Post: <span class="font-medium">{{ $galeri->post->judul ?? '-' }}</span></p>
            <p class="text-sm text-gray-600">Posisi: <span class="font-medium">{{ $galeri->position }}</span></p>
            <p class="text-sm text-gray-600">Status: 
                <span class="font-medium {{ $galeri->status ? 'text-teal-600' : 'text-red-600' }}">
                    {{ $galeri->status ? 'Aktif' : 'Nonaktif' }}
                </span>
            </p>
        </div>
        
        <div class="md:col-span-2">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Daftar Foto ({{ $galeri->foto->count() }})</h3>
            
            @if($galeri->foto->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    @foreach($galeri->foto as $foto)
                        <div class="relative group bg-gray-50 rounded-lg overflow-hidden border border-gray-200">
                            <img src="{{ $foto->file }}" 
                                 alt="{{ $foto->judul ?? 'Foto Galeri' }}" 
                                 class="w-full h-32 object-cover group-hover:scale-105 transition duration-200">
                            
                            <div class="p-2">
                                <p class="text-xs text-gray-600 truncate">{{ $foto->judul ?? 'Tanpa judul' }}</p>
                            </div>

                            <form action="{{ route('admin.foto.destroy', $foto->id) }}" method="POST"
                                  class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition duration-200">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Yakin hapus foto ini?')"
                                        class="bg-white/90 hover:bg-red-50 text-red-500 hover:text-red-700 p-1.5 rounded-full transition duration-200">
                                    <i class="bi bi-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="bi bi-image text-3xl mb-2"></i>
                    <p>Belum ada foto di galeri ini</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection