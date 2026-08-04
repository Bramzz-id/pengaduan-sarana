<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col md:flex-row">

    <!-- 1. SIDEBAR NAVIGATION -->
    <aside class="w-full md:w-64 bg-blue-600 text-white md:h-screen md:sticky md:top-0 flex flex-col shadow-xl z-20">
        <!-- Logo / Identitas Aplikasi -->
        <div class="p-6 border-b border-white/10 flex items-center space-x-3">
            <div class="bg-white/20 backdrop-blur-sm p-2 rounded-xl">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                    </path>
                </svg>
            </div>
            <div>
                <h1 class="font-bold text-lg leading-tight">Sarpras Admin</h1>
                <p class="text-white/60 text-xs">Pengelola Aspirasi</p>
            </div>
        </div>

        <!-- Menu Navigasi -->
        <div class="p-4 flex-1 space-y-2 overflow-y-auto">
            <p class="px-3 text-xs font-semibold text-white/40 uppercase tracking-wider mb-2">Menu Utama</p>

            <!-- Dashboard / Reset Filter Link -->
            <a href="/admin"
                class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all {{ !request('status') && !request('tanggal') && !request('kategori') ? 'bg-white text-blue-600 font-semibold shadow-md' : 'hover:bg-white/10 text-white/90' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z">
                    </path>
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- Manajemen Kategori -->
            <a href="{{ route('categories.index') }}"
                class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all hover:bg-white/10 text-white/90">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                    </path>
                </svg>
                <span>Manajemen Kategori</span>
            </a>
        </div>

        <!-- Bagian Bawah / Logout -->
        <div class="p-4 border-t border-white/10">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-red-500 hover:text-white transition-all text-white/80 font-medium text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>


    <!-- 2. MAIN CONTENT AREA -->
    <main class="flex-1 min-w-0 overflow-y-auto">

        <!-- Top Utility Header -->
        <header
            class="bg-white shadow-sm px-6 py-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Halo, {{ Auth::user()->name }}!</h2>
                <p class="text-gray-500 text-xs">Selamat datang di Panel Pengelola Aspirasi Siswa</p>
            </div>
            <div class="text-right text-xs text-gray-400 font-medium hidden sm:block">
                Hari ini: <span class="text-gray-600">{{ date('d M Y') }}</span>
            </div>
        </header>

        <!-- Content Container -->
        <div class="p-6 max-w-7xl mx-auto">

            {{-- Stats cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                {{-- Card 1: Total Aspirasi --}}
                <a href="/admin"
                    class="bg-white rounded-xl shadow-sm p-6 border-2 {{ !request('status') ? 'border-blue-500' : 'border-transparent' }} hover:shadow-md transition-all cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total Aspirasi</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $aspirations->total() }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </a>

                {{-- Card 2: Menunggu --}}
                <a href="/admin?status=Menunggu"
                    class="bg-white rounded-xl shadow-sm p-6 border-2 {{ request('status') == 'Menunggu' ? 'border-yellow-500' : 'border-transparent' }} hover:shadow-md transition-all cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Menunggu</p>
                            <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $countMenunggu }}</p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-lg">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </a>

                {{-- Card 3: Proses --}}
                <a href="/admin?status=Proses"
                    class="bg-white rounded-xl shadow-sm p-6 border-2 {{ request('status') == 'Proses' ? 'border-indigo-500' : 'border-transparent' }} hover:shadow-md transition-all cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Proses</p>
                            <p class="text-3xl font-bold text-indigo-600 mt-1">{{ $countProses }}</p>
                        </div>
                        <div class="bg-indigo-100 p-3 rounded-lg">
                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                </path>
                            </svg>
                        </div>
                    </div>
                </a>

                {{-- Card 4: Selesai --}}
                <a href="/admin?status=Selesai"
                    class="bg-white rounded-xl shadow-sm p-6 border-2 {{ request('status') == 'Selesai' ? 'border-green-500' : 'border-transparent' }} hover:shadow-md transition-all cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Selesai</p>
                            <p class="text-3xl font-bold text-green-600 mt-1">{{ $countSelesai }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-lg">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Filter & Pencarian --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <div class="flex items-center mb-4">
                    <h2 class="text-lg font-semibold text-gray-800">Filter & Pencarian</h2>
                </div>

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
                        <select name="kategori"
                            class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ request('kategori') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status"
                            class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Semua Status</option>
                            <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu
                            </option>
                            <option value="Proses" {{ request('status') == 'Proses' ? 'selected' : '' }}>Proses
                            </option>
                            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai
                            </option>
                        </select>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full bg-purple-700 text-white px-6 py-2.5 rounded-lg hover:bg-purple-900 font-medium shadow-md transition-colors">
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>

            {{-- Table section --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-800">Daftar Aspirasi</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="border-b-2 border-gray-200 bg-gray-50/50">
                            <tr>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    Siswa</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    Kategori</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    Isi Aspirasi</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    Status</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($aspirations as $a)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div
                                                class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-sm mr-3 shadow-inner">
                                                {{ substr($a->user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="font-semibold text-gray-800">{{ $a->user->name }}</div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $a->created_at->format('d M Y') }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex px-3 py-1 text-xs font-semibold rounded-full
                                            {{ $a->category?->name == 'Kebersihan' ? 'bg-blue-100 text-blue-700' : '' }}
                                            {{ $a->category?->name == 'Fasilitas' ? 'bg-purple-100 text-purple-700' : '' }}
                                            {{ $a->category?->name == 'Teknologi' ? 'bg-indigo-100 text-indigo-700' : '' }}
                                            {{ $a->category?->name == 'Olahraga' ? 'bg-orange-100 text-orange-700' : '' }}">
                                            {{ $a->category?->name }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <p class="text-sm text-gray-700 mb-2 max-w-xs md:max-w-md break-words">
                                                {{ $a->deskripsi }}</p>
                                            @if ($a->foto)
                                                <a href="{{ asset('storage/' . $a->foto) }}" target="_blank"
                                                    class="inline-block self-start">
                                                    <img src="{{ asset('storage/' . $a->foto) }}"
                                                        class="w-20 h-16 object-cover rounded-lg border hover:scale-105 transition-transform cursor-zoom-in">
                                                </a>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold w-fit
                                                {{ $a->status == 'Selesai' ? 'bg-green-100 text-green-700' : '' }}
                                                {{ $a->status == 'Proses' ? 'bg-indigo-100 text-indigo-700' : '' }}
                                                {{ $a->status == 'Menunggu' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                                                <span
                                                    class="w-2 h-2 rounded-full mr-2
                                                    {{ $a->status == 'Selesai' ? 'bg-green-500' : '' }}
                                                    {{ $a->status == 'Proses' ? 'bg-indigo-500' : '' }}
                                                    {{ $a->status == 'Menunggu' ? 'bg-yellow-500' : '' }}"></span>
                                                {{ $a->status }}
                                            </span>

                                            @if ($a->foto_perbaikan)
                                                <div class="mt-2">
                                                    <p class="text-[10px] text-gray-400 italic">Bukti Perbaikan:</p>
                                                    <a href="{{ asset('storage/' . $a->foto_perbaikan) }}"
                                                        target="_blank" class="inline-block">
                                                        <img src="{{ asset('storage/' . $a->foto_perbaikan) }}"
                                                            class="w-12 h-12 object-cover rounded border border-green-300">
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <form action="{{ route('admin.status', $a->id) }}" method="POST"
                                            enctype="multipart/form-data" class="space-y-2 min-w-[150px]">
                                            @csrf
                                            <select name="status"
                                                class="w-full border border-gray-300 text-sm p-2 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                                <option value="Menunggu"
                                                    {{ $a->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                                <option value="Proses" {{ $a->status == 'Proses' ? 'selected' : '' }}>
                                                    Proses</option>
                                                <option value="Selesai"
                                                    {{ $a->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                            </select>

                                            <textarea name="komentar" placeholder="Beri tanggapan..." rows="2"
                                                class="w-full border border-gray-300 text-sm p-2 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ $a->komentar }}</textarea>

                                            <div class="mt-1">
                                                <label
                                                    class="block text-[10px] text-gray-500 font-bold uppercase mb-1">Bukti
                                                    Perbaikan (Opsional)</label>
                                                <input type="file" name="foto_perbaikan"
                                                    class="block w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                                            </div>

                                            <button
                                                class="w-full bg-purple-700 hover:bg-purple-900 text-white text-sm font-medium px-4 py-2 rounded-lg shadow-sm transition-colors">
                                                Update Status
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                        <p class="text-gray-500 font-medium">Tidak ada aspirasi ditemukan</p>
                                        <p class="text-gray-400 text-sm mt-1">Coba ubah filter pencarian Anda</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Paginate --}}
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                    {{ $aspirations->links() }}
                </div>
            </div>
        </div>
    </main>

</body>

</html>
