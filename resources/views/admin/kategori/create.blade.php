@extends('admin.adminlayout')

@section('title', 'Tambah Data')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Tambah Data Baru</h2>
            <p class="text-gray-600 mt-1">Isi form berikut untuk menambahkan data baru</p>
        </div>
        <a href="{{ route($routePrefix . '.index') }}" 
           class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2.5 rounded-xl transition duration-200 font-medium">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route($routePrefix . '.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($fields as $name => $type)
                <div class="{{ $type === 'textarea' ? 'md:col-span-2' : '' }}">
                    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ ucfirst(str_replace('_', ' ', $name)) }}
                        @if($type === 'file')
                            <span class="text-xs text-gray-500 font-normal">(Opsional)</span>
                        @endif
                    </label>

                    @if ($type === 'textarea')
                    <textarea 
                        name="{{ $name }}" 
                        id="{{ $name }}" 
                        rows="5" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200 resize-none"
                        placeholder="Masukkan {{ str_replace('_', ' ', $name) }}"
                    ></textarea>
                    
                    @elseif ($type === 'file')
                    <div class="space-y-2">
                        <label for="{{ $name }}" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition duration-200">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="bi bi-cloud-arrow-up text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm text-gray-500">Klik untuk upload file</p>
                                <p class="text-xs text-gray-400 mt-1">PNG, JPG, PDF (Max. 5MB)</p>
                            </div>
                            <input type="file" name="{{ $name }}" id="{{ $name }}" class="hidden" />
                        </label>
                    </div>
                    
                    @elseif ($type === 'select' && $name === 'kategori_id')
                    <select name="{{ $name }}" id="{{ $name }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200 bg-white">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategori as $kat)
                        <option value="{{ $kat->id }}">{{ $kat->judul }}</option>
                        @endforeach
                    </select>
                    
                    @elseif ($type === 'select' && $name === 'status')
                    <select name="{{ $name }}" id="{{ $name }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200 bg-white">
                        <option value="draft">Draft</option>
                        <option value="publish">Publish</option>
                    </select>
                    
                    @else
                    <input 
                        type="{{ $type }}" 
                        name="{{ $name }}" 
                        id="{{ $name }}" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200"
                        placeholder="Masukkan {{ str_replace('_', ' ', $name) }}"
                    >
                    @endif

                    @error($name)
                    <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                        <i class="bi bi-exclamation-circle"></i>
                        {{ $message }}
                    </p>
                    @enderror
                </div>
                @endforeach
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-500">
                    Pastikan semua data yang diisi sudah benar
                </p>
                <div class="flex gap-3">
                    <a href="{{ route($routePrefix . '.index') }}" 
                       class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition duration-200 font-medium">
                        Batal
                    </a>
                    <button type="submit" 
                        class="px-6 py-2.5 bg-teal-500 hover:bg-teal-600 text-white rounded-xl transition duration-200 font-medium shadow-sm flex items-center gap-2">
                        <i class="bi bi-save"></i>
                        Simpan Data
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection