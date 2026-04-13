<!DOCTYPE html>
<html lang="id">
<head>
    <title>Panel Admin - Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen">
    {{-- 1.HEADER --}}
    <div class="bg-blue-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-6">
            {{-- Navbar --}}
            <div class="flex justify-between items-center">

                {{-- Judul --}}
                <div class="flex items-center space-x-4">
                    <div class="bg-white/20 backdrop-blur-sm p-3 rounded-xl">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white">Halo, {{ Auth::user()->name }}!</h1>
                        <p class="text-white/80 text-sm">Panel Pengelola Aspirasi Siswa</p>
                    </div>
                </div>

                {{-- Tombol logout --}}
                <form action="/logout" method="POST">
                    @csrf
                    <button class="flex items-center space-x-2 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white px-5 py-2.5 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span class="font-semibold">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- 2.CONTENT --}}
    <div class="max-w-7xl mx-auto px-6 py-8">
        {{-- Stats cards --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            {{-- Card 1 --}}
            <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Aspirasi</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $aspirations->count() }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Menunggu</p>
                        <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $aspirations->where('status', 'Menunggu')->count() }}</p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-lg">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Card 3 --}}
            <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Proses</p>
                        <p class="text-3xl font-bold text-indigo-600 mt-1">{{ $aspirations->where('status', 'Proses')->count() }}</p>
                    </div>
                    <div class="bg-indigo-100 p-3 rounded-lg">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Card 4 --}}
            <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Selesai</p>
                        <p class="text-3xl font-bold text-green-600 mt-1">{{ $aspirations->where('status', 'Selesai')->count() }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-lg">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            {{-- Judul --}}
            <div class="flex items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Filter & Pencarian</h2>
            </div>

            {{-- Form filter  --}}
            <form action="/admin" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">

                {{-- Tanggal --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                           class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="kategori" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Semua Kategori</option>
                        <option value="Kebersihan" {{ request('kategori') == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                        <option value="Fasilitas" {{ request('kategori') == 'Fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                        <option value="Teknologi" {{ request('kategori') == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                        <option value="Olahraga" {{ request('kategori') == 'Olahraga' ? 'selected' : '' }}>Sarana Olahraga</option>
                    </select>
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Proses" {{ request('status') == 'Proses' ? 'selected' : '' }}>Proses</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-purple-700 text-white px-6 py-2.5 rounded-lg hover:bg-purple-900 font-medium shadow-md">
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </div>

        {{-- Table section --}}
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            {{-- Judul --}}
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-800">Daftar Aspirasi</h2>
            </div>

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full">
                    {{-- Tabel header --}}
                    <thead class="border-b-2 border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Siswa</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Isi Aspirasi</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Tabel body --}}
                    <tbody class="divide-y divide-gray-200">
                        {{-- Tabel data --}}
                        @forelse($aspirations as $a)
                        {{-- Tabel row --}}
                        <tr class="hover:bg-gray-50 transition-colors">
                            {{-- Data nama dan tanggal --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-sm mr-3">
                                        {{ substr($a->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-800">{{ $a->user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $a->created_at->format('d M Y') }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Data kategori --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full
                                    {{ $a->kategori == 'Kebersihan' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $a->kategori == 'Fasilitas' ? 'bg-purple-100 text-purple-700' : '' }}
                                    {{ $a->kategori == 'Teknologi' ? 'bg-indigo-100 text-indigo-700' : '' }}
                                    {{ $a->kategori == 'Olahraga' ? 'bg-orange-100 text-orange-700' : '' }}">
                                    {{ $a->kategori }}
                                </span>
                            </td>

                            {{-- Data deskripsi --}}
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    {{-- Teks deskripsi (misal: "rusak") --}}
                                    <p class="text-sm text-gray-700 mb-2">{{ $a->deskripsi }}</p>

                                    {{-- Foto dari siswa dipindah ke sini (di bawah teks) --}}
                                    @if($a->foto)
                                        <a href="{{ asset('storage/' . $a->foto) }}" target="_blank" class="inline-block">
                                            <img src="{{ asset('storage/' . $a->foto) }}"
                                                class="w-20 h-16 object-cover rounded-lg border hover:scale-105 transition-transform cursor-zoom-in">
                                        </a>
                                    @endif
                                </div>
                            </td>

                            {{-- Data status --}}
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $a->status == 'Selesai' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ $a->status == 'Proses' ? 'bg-indigo-100 text-indigo-700' : '' }}
                                        {{ $a->status == 'Menunggu' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                                        <span class="w-2 h-2 rounded-full mr-2
                                            {{ $a->status == 'Selesai' ? 'bg-green-500' : '' }}
                                            {{ $a->status == 'Proses' ? 'bg-indigo-500' : '' }}
                                            {{ $a->status == 'Menunggu' ? 'bg-yellow-500' : '' }}"></span>
                                        {{ $a->status }}
                                    </span>

                                    {{-- FITUR TAMBAHAN: Foto Bukti Perbaikan dari Admin --}}
                                    @if($a->foto_perbaikan)
                                    <div class="mt-2">
                                        <p class="text-[10px] text-gray-400 italic">Bukti Perbaikan:</p>
                                        <img src="{{ asset('storage/' . $a->foto_perbaikan) }}" class="w-12 h-12 object-cover rounded border border-green-300">
                                    </div>
                                    @endif
                                </div>
                            </td>

                            {{-- Data pilihan status dan tombol update status --}}
                            <td class="px-6 py-4">
                                {{-- Penyesuaian: Menambahkan enctype agar bisa upload file --}}
                                <form action="{{ route('admin.status', $a->id) }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                                    @csrf
                                    <select name="status" class="w-full border border-gray-300 text-sm p-2 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                        <option value="Menunggu" {{ $a->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="Proses" {{ $a->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                                        <option value="Selesai" {{ $a->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    <textarea name="komentar" placeholder="Beri tanggapan..." rows="2"
                                              class="w-full border border-gray-300 text-sm p-2 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ $a->komentar }}</textarea>

                                    {{-- FITUR TAMBAHAN: Input File Foto Perbaikan --}}
                                    <div class="mt-1">
                                        <label class="block text-[10px] text-gray-500 font-bold uppercase mb-1">Bukti Perbaikan (Opsional)</label>
                                        <input type="file" name="foto_perbaikan" class="block w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                                    </div>

                                    <button class="w-full bg-purple-700 hover:bg-purple-900 text-white text-sm font-medium px-4 py-2 rounded-lg shadow-sm">
                                        Update Status
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty

                        {{-- Filter pencarian --}}
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="text-gray-500 font-medium">Tidak ada aspirasi ditemukan</p>
                                <p class="text-gray-400 text-sm mt-1">Coba ubah filter pencarian Anda</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Paginate --}}
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                    {{ $aspirations->links() }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
