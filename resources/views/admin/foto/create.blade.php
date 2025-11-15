@extends('admin.adminlayout')

@section('title', 'Tambah Foto')

@section('content')
<div class="flex items-center justify-between mb-8">
    <h2 class="text-2xl font-bold text-gray-800">Tambah Foto</h2>
    <a href="{{ route('admin.galeri.show', $galeri->id) }}" 
       class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition duration-200">
        <i class="bi bi-arrow-left mr-2"></i> Kembali ke Galeri
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="mb-6 p-4 bg-teal-50 rounded-lg border border-teal-100">
        <h3 class="font-medium text-teal-800">Galeri: {{ $galeri->post->judul ?? '-' }}</h3>
        <p class="text-sm text-teal-600">Posisi: {{ $galeri->position }} | Status: {{ $galeri->status ? 'Aktif' : 'Nonaktif' }}</p>
    </div>

    <form action="{{ route($routePrefix . '.store', $galeri->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="space-y-2">
            <label for="judul" class="block text-sm font-medium text-gray-700">Judul Foto (opsional)</label>
            <input type="text" name="judul" id="judul" 
                   class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 transition duration-200" 
                   placeholder="Masukkan judul foto..." value="{{ old('judul') }}">
            @error('judul')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-2">
            <label for="files" class="block text-sm font-medium text-gray-700">Pilih Foto</label>
            <input type="file" name="files[]" id="files" multiple
                   class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 transition duration-200">
            <p class="text-xs text-gray-500">Anda dapat memilih multiple file</p>
            @error('files.*')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-4 flex justify-end border-t border-gray-100">
            <button type="submit" 
                    class="inline-flex items-center px-6 py-3 bg-teal-500 hover:bg-teal-600 text-white font-medium rounded-lg shadow-sm transition duration-200">
                <i class="bi bi-cloud-upload mr-2"></i> Upload Foto
            </button>
        </div>
    </form>
</div>
@endsection