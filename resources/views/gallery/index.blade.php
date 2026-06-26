@extends('layouts.dashboard')
@section('title', 'Gallery')
@section('page_title', 'Gallery')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Data Gallery</h2>
        @if (auth()->user()->role === 'Admin')
            <a href="{{ route('gallery.create') }}"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah
            </a>
        @endif
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul..."
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
            </div>
            <div>
                <select name="kategori"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-emerald-500 dark:bg-gray-700 dark:text-white text-gray-900 dark:text-white">
                    <option value="">Semua Kategori</option>
                    <option value="Panen" {{ request('kategori') == 'Panen' ? 'selected' : '' }}>Panen</option>
                    <option value="Kebun" {{ request('kategori') == 'Kebun' ? 'selected' : '' }}>Kebun</option>
                    <option value="Kegiatan" {{ request('kategori') == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i
                        class="fas fa-search"></i></button>
                <a href="{{ route('gallery.index') }}"
                    class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg font-medium transition-colors"><i
                        class="fas fa-refresh"></i></a>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($galleries as $gallery)
            <div class="group relative bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <div class="aspect-square bg-gray-200 dark:bg-gray-700">
                    <img src="{{ Storage::url($gallery->gambar) }}" alt="{{ $gallery->judul }}"
                        class="w-full h-full object-cover"
                        onerror="this.src='https://via.placeholder.com/400?text=Gallery'">
                </div>
                <div
                    class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <span
                            class="px-2 py-1 bg-emerald-600 text-white text-xs rounded-full">{{ $gallery->kategori }}</span>
                        <h3 class="text-white font-semibold mt-2">{{ $gallery->judul }}</h3>
                    </div>
                </div>
                <div class="absolute top-2 right-2 flex space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    <a href="{{ route('gallery.show', $gallery->id) }}"
                        class="p-2 bg-white rounded-full text-blue-600 hover:bg-blue-50"><i class="fas fa-eye"></i></a>
                    @if (auth()->user()->role === 'Admin')
                        <a href="{{ route('gallery.edit', $gallery->id) }}"
                            class="p-2 bg-white rounded-full text-emerald-600 hover:bg-emerald-50"><i
                                class="fas fa-edit"></i></a>
                        <form action="{{ route('gallery.destroy', $gallery->id) }}" method="POST"
                            class="inline form-delete">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 bg-white rounded-full text-red-600 hover:bg-red-50"><i
                                    class="fas fa-trash"></i></button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-4 text-center py-12 text-gray-500 dark:text-gray-400">Belum ada gallery</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $galleries->links() }}</div>
@endsection
