@extends('admin.adminlayout')

@section('title', 'Tambah Data')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-lg rounded-2xl p-6">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Data Baru</h2>
        <a href="{{ route($routePrefix . '.index') }}"
            class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition duration-200">
            <i class="bi bi-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <form action="{{ route($routePrefix . '.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($fields as $name => $type)
            <div class="{{ $type === 'textarea' ? 'md:col-span-2' : '' }}">
                <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ ucfirst(str_replace('_', ' ', $name)) }}
                    @if($type === 'file')
                        <span class="text-xs text-gray-500 ml-1">(Opsional)</span>
                    @endif
                </label>

                @if ($type === 'textarea')
                <textarea id="{{ $name }}" name="{{ $name }}" rows="5"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200"
                    placeholder="Masukkan {{ str_replace('_', ' ', $name) }}"></textarea>
                
                @elseif ($type === 'file')
                <div class="flex items-center justify-center w-full">
                    <label for="{{ $name }}" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition duration-200">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <i class="bi bi-cloud-arrow-up text-2xl text-gray-400 mb-2"></i>
                            <p class="text-sm text-gray-500">Klik untuk upload file</p>
                        </div>
                        <input id="{{ $name }}" name="{{ $name }}" type="file" class="hidden" />
                    </label>
                </div>
                
                @elseif ($type === 'select' && $name === 'kategori_id')
                <select id="kategori_id" name="kategori_id"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategori as $kat)
                    <option value="{{ $kat->id }}">{{ $kat->judul }}</option>
                    @endforeach
                </select>

                @elseif ($type === 'select' && $name === 'status')
                <select id="status" name="status"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200">
                    <option value="draft">Draft</option>
                    <option value="publish">Publish</option>
                </select>
                
                @else
                <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition duration-200"
                    placeholder="Masukkan {{ str_replace('_', ' ', $name) }}">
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
                <i class="bi bi-save mr-2"></i> Simpan Data
            </button>
        </div>
    </form>
</div>
@endsection