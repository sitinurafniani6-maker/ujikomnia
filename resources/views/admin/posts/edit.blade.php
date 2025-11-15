@extends('admin.adminlayout')

@section('title', 'Edit Data')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-lg rounded-2xl p-6">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Edit Data</h2>
        <a href="{{ route($routePrefix . '.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition duration-200">
            <i class="bi bi-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <form action="{{ route($routePrefix . '.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($fields as $name => $type)
                <div class="{{ $type === 'textarea' ? 'md:col-span-2' : '' }}">
                    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ ucfirst(str_replace('_', ' ', $name)) }}
                        @if($type === 'file')
                            <span class="text-xs text-gray-500 ml-1">(Opsional)</span>
                        @endif
                    </label>

                    {{-- Textarea --}}
                    @if ($type === 'textarea')
                        <textarea id="{{ $name }}" name="{{ $name }}" rows="5"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200">{{ old($name, $post->$name) }}</textarea>

                    {{-- File Upload --}}
                    @elseif ($type === 'file')
                        <div class="space-y-3">
                            <input type="file" id="{{ $name }}" name="{{ $name }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200" />
                            
                            @if($post->$name)
                                <div class="mt-2 p-3 bg-gray-50 rounded-lg">
                                    <p class="text-sm text-gray-600 mb-2">File saat ini:</p>
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ asset('storage/' . $post->$name) }}" alt="Thumbnail" class="h-16 w-16 object-cover rounded-md border">
                                        <span class="text-sm text-gray-700 truncate">{{ $post->$name }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>

                    {{-- Select Kategori --}}
                    @elseif ($type === 'select' && $name === 'kategori_id')
                        <select id="{{ $name }}" name="{{ $name }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategori as $kat)
                                <option value="{{ $kat->id }}" {{ old($name, $post->kategori_id) == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->judul }}
                                </option>
                            @endforeach
                        </select>

                    {{-- Select Status --}}
                    @elseif ($type === 'select' && $name === 'status')
                        <select id="{{ $name }}" name="{{ $name }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200">
                            <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="publish" {{ old('status', $post->status) === 'publish' ? 'selected' : '' }}>Publish</option>
                        </select>

                    {{-- Input Umum --}}
                    @else
                        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
                            value="{{ old($name, $post->$name) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200">
                    @endif
                </div>
            @endforeach
        </div>

        <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route($routePrefix . '.index') }}"
               class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition duration-200 font-medium">
               Batal
            </a>
            <button type="submit"
                class="px-6 py-2.5 bg-teal-500 text-white rounded-lg hover:bg-teal-600 transition duration-200 font-medium shadow-sm">
                <i class="bi bi-save mr-2"></i> Update Data
            </button>
        </div>
    </form>
</div>
@endsection