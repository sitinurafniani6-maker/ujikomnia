@extends('admin.adminlayout')

@section('title', 'Data')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Daftar Data</h2>
            <p class="text-gray-600 mt-1">Kelola semua data dengan mudah</p>
        </div>
        <a href="{{ route($routePrefix . '.create') }}" 
           class="inline-flex items-center gap-2 bg-teal-500 hover:bg-teal-600 text-white px-4 py-2.5 rounded-xl transition duration-200 font-medium shadow-sm">
            <i class="bi bi-plus-circle"></i>
            Tambah Data
        </a>
    </div>

    <!-- Success Message -->
    @if (session('success'))
    <div class="p-4 rounded-xl bg-teal-50 border border-teal-200 text-teal-700 flex items-center gap-3">
        <i class="bi bi-check-circle text-teal-500 text-lg"></i>
        <div>
            <p class="font-medium">Berhasil!</p>
            <p class="text-sm">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <!-- Table Container -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Table Header -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <h3 class="font-medium text-gray-700">Total Data: {{ $data->count() }}</h3>
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <i class="bi bi-info-circle"></i>
                    <span>Klik aksi untuk mengelola data</span>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="py-4 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            No
                        </th>
                        @foreach ($columns as $col)
                        <th class="py-4 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ ucfirst(str_replace('_', ' ', $col)) }}
                        </th>
                        @endforeach
                        <th class="py-4 px-6 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($data as $index => $item)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-700">
                            {{ $index + 1 }}
                        </td>
                        @foreach ($columns as $col)
                        <td class="py-4 px-6 text-sm text-gray-700 max-w-xs truncate">
                            @if ($col === 'kategori')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $item->kategori->judul ?? '-' }}
                            </span>
                            @elseif ($col === 'petugas')
                            <span class="font-medium text-gray-900">
                                {{ $item->petugas->username ?? '-' }}
                            </span>
                            @elseif ($col === 'status')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $item->status === 'publish' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $item->status }}
                            </span>
                            @else
                            {{ $item->$col }}
                            @endif
                        </td>
                        @endforeach
                        <td class="py-4 px-6 whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route($routePrefix . '.edit', $item->id) }}" 
                                   class="inline-flex items-center gap-1.5 bg-teal-500 hover:bg-teal-600 text-white px-3 py-1.5 rounded-lg text-sm transition duration-200 font-medium">
                                    <i class="bi bi-pencil-square text-xs"></i>
                                    Edit
                                </a>
                                <form action="{{ route($routePrefix . '.destroy', $item->id) }}" method="POST" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="inline-flex items-center gap-1.5 bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-sm transition duration-200 font-medium">
                                        <i class="bi bi-trash text-xs"></i>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ count($columns) + 2 }}" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <i class="bi bi-inbox text-4xl mb-3"></i>
                                <p class="text-lg font-medium text-gray-500">Belum ada data</p>
                                <p class="text-sm mt-1">Mulai dengan menambahkan data baru</p>
                                <a href="{{ route($routePrefix . '.create') }}" 
                                   class="mt-4 inline-flex items-center gap-2 bg-teal-500 hover:bg-teal-600 text-white px-4 py-2 rounded-lg transition duration-200">
                                    <i class="bi bi-plus-circle"></i>
                                    Tambah Data Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection