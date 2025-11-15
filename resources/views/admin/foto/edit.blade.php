@extends('admin.adminlayout')

@section('title', 'Edit Data')

@section('content')
<div class="flex items-center justify-between mb-8">
    <h2 class="text-2xl font-bold text-gray-800">Edit Data</h2>
    <a href="{{ route($routePrefix . '.index') }}" 
       class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition duration-200">
        <i class="bi bi-arrow-left mr-2"></i> Kembali
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <form action="{{ route($routePrefix . '.update', $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($fields as $name => $type)
                <div class="space-y-2">
                    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">{{ ucfirst($name) }}</label>
                    
                    @if ($type === 'textarea')
                        <textarea name="{{ $name }}" id="{{ $name }}" 
                            class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 transition duration-200" 
                            rows="4">{{ old($name, $item->$name) }}</textarea>
                    @elseif ($type === 'file')
                        <input type="file" name="{{ $name }}" id="{{ $name }}" 
                            class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 transition duration-200">
                        @if($item->$name)
                            <p class="text-sm text-gray-500 mt-1">File saat ini: {{ $item->$name }}</p>
                        @endif
                    @else
                        <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" 
                            class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 transition duration-200" 
                            value="{{ old($name, $item->$name) }}">
                    @endif
                    
                    @error($name)
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>

        <div class="pt-6 flex justify-end border-t border-gray-100 mt-6">
            <button type="submit" 
                    class="inline-flex items-center px-6 py-3 bg-teal-500 hover:bg-teal-600 text-white font-medium rounded-lg shadow-sm transition duration-200">
                <i class="bi bi-save mr-2"></i> Update Data
            </button>
        </div>
    </form>
</div>
@endsection