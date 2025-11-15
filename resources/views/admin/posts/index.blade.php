@extends('admin.adminlayout')

@section('title', 'Daftar Data')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Daftar Data</h2>
            <p class="text-gray-600 mt-1">Kelola data dengan mudah dan efisien</p>
        </div>
        <a href="{{ route($routePrefix . '.create') }}" 
           class="inline-flex items-center px-4 py-2.5 bg-teal-500 text-white rounded-lg hover:bg-teal-600 transition duration-200 shadow-sm font-medium">
            <i class="bi bi-plus-circle mr-2"></i> Tambah Data
        </a>
    </div>

    <!-- Alert Success -->
    @if (session('success'))
        <div class="p-4 rounded-lg bg-teal-50 border border-teal-200 text-teal-700 flex items-center">
            <i class="bi bi-check-circle mr-3 text-teal-500"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Table Container -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            No
                        </th>
                        @foreach ($columns as $col)
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                {{ ucfirst($col) }}
                            </th>
                        @endforeach
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($posts as $index => $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $index + 1 }}
                            </td>
                            @foreach ($columns as $col)
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    @if ($col === 'kategori')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $item->kategori->judul ?? '-' }}
                                        </span>
                                    @elseif ($col === 'petugas')
                                        <span class="font-medium text-gray-900">
                                            {{ $item->petugas->username ?? '-' }}
                                        </span>
                                    @else
                                        {{ $item->$col }}
                                    @endif
                                </td>
                            @endforeach
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex justify-center space-x-2">
                                    <a href="{{ route($routePrefix . '.edit', $item->id) }}" 
                                       class="inline-flex items-center px-3 py-1.5 text-sm bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition duration-200">
                                        <i class="bi bi-pencil-square mr-1"></i> Edit
                                    </a>
                                    <form action="{{ route($routePrefix . '.destroy', $item->id) }}" method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center px-3 py-1.5 text-sm bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition duration-200">
                                            <i class="bi bi-trash mr-1"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) + 2 }}" 
                                class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <i class="bi bi-inbox text-4xl mb-3"></i>
                                    <p class="text-lg font-medium">Belum ada data</p>
                                    <p class="text-sm mt-1">Mulai dengan menambahkan data baru</p>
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