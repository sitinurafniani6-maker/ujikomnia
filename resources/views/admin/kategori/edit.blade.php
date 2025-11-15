@extends('admin.adminlayout')

@section('title', 'Edit Data')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Edit Data</h2>
            <p class="text-gray-600 mt-1">Perbarui data yang sudah ada</p>
        </div>
        <a href="{{ route($routePrefix . '.index') }}" 
           class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2.5 rounded-xl transition duration-200 font-medium">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route($routePrefix . '.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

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
                    >{{ old($name, $item->$name) }}</textarea>
                    
                    @elseif ($type === 'file')
                    <div class="space-y-3">
                        <input 
                            type="file" 
                            name="{{ $name }}" 
                            id="{{ $name }}" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100"
                        >
                        
                        @if($item->$name)
                        <div class="p-3 bg-gray-50 rounded-xl border border-gray-200">
                            <p class="text-sm text-gray-600 mb-2 flex items-center gap-2">
                                <i class="bi bi-file-earmark"></i>
                                File saat ini:
                            </p>
                            <div class="flex items-center gap-3">
                                @if(in_array(pathinfo($item->$name, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif']))
                                <img src="{{ asset('storage/' . $item->$name) }}" alt="Preview" class="w-12 h-12 rounded-lg object-cover border">
                                @else
                                <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-file-earmark-text text-teal-600"></i>
                                </div>
                                @endif
                                <span class="text-sm text-gray-700 font-medium">{{ $item->$name }}</span>
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    @elseif ($type === 'select' && $name === 'kategori_id')
                    <select name="{{ $name }}" id="{{ $name }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200 bg-white">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategori as $kat)
                        <option value="{{ $kat->id }}" {{ old($name, $item->kategori_id) == $kat->id ? 'selected' : '' }}>
                            {{ $kat->judul }}
                        </option>
                        @endforeach
                    </select>
                    
                    @elseif ($type === 'select' && $name === 'status')
                    <select name="{{ $name }}" id="{{ $name }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200 bg-white">
                        <option value="draft" {{ old('status', $item->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="publish" {{ old('status', $item->status) === 'publish' ? 'selected' : '' }}>Publish</option>
                    </select>
                    
                    @else
                    <input 
                        type="{{ $type }}" 
                        name="{{ $name }}" 
                        id="{{ $name }}" 
                        value="{{ old($name, $item->$name) }}" 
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
                    Terakhir diupdate: {{ $item->updated_at->format('d M Y H:i') }}
                </p>
                <div class="flex gap-3">
                    <a href="{{ route($routePrefix . '.index') }}" 
                       class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition duration-200 font-medium">
                        Batal
                    </a>
                    <button type="submit" 
                        class="px-6 py-2.5 bg-teal-500 hover:bg-teal-600 text-white rounded-xl transition duration-200 font-medium shadow-sm flex items-center gap-2">
                        <i class="bi bi-check-circle"></i>
                        Update Data
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection