@extends('admin.adminlayout')

@section('title', 'Tambah Galeri')

@section('content')
<div class="flex items-center justify-between mb-8">
    <h2 class="text-2xl font-bold text-gray-800">Tambah Galeri Baru</h2>
    <a href="{{ route($routePrefix . '.index') }}" 
       class="inline-flex items-center px-4 py-2 bg-teal-500 hover:bg-teal-600 text-white rounded-lg transition duration-200">
        <i class="bi bi-arrow-left mr-2"></i> Kembali
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <form action="{{ route($routePrefix . '.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Pilihan Post --}}
            <div class="space-y-2">
                <label for="post_id" class="block text-sm font-medium text-gray-700">Pilih Post</label>
                <select name="post_id" id="post_id" required
                        class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 transition duration-200">
                    <option value="">-- Pilih Post --</option>
                    @foreach ($posts as $post)
                        <option value="{{ $post->id }}">{{ $post->judul }}</option>
                    @endforeach
                </select>
                @error('post_id')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Posisi --}}
            <div class="space-y-2">
                <label for="position" class="block text-sm font-medium text-gray-700">Posisi</label>
                <input type="number" name="position" id="position" placeholder="Contoh: 1, 2, 3"
                       class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 transition duration-200 placeholder-gray-400">
                @error('position')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Status --}}
        <div class="space-y-2">
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" id="status"
                    class="w-full md:w-1/2 rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 transition duration-200">
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
            @error('status')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol Simpan --}}
        <div class="pt-4 flex justify-end border-t border-gray-100">
            <button type="submit"
                    class="inline-flex items-center px-6 py-3 bg-teal-500 hover:bg-teal-600 text-white font-medium rounded-lg shadow-sm transition duration-200">
                <i class="bi bi-save mr-2"></i> Simpan Galeri
            </button>
        </div>
    </form>
</div>
@endsection