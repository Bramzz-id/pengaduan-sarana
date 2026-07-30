<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Pengaduan Sarpras</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col md:flex-row">

    <!-- 1. SIDEBAR NAVIGATION -->
    <aside class="w-full md:w-64 bg-blue-600 text-white md:h-screen md:sticky md:top-0 flex flex-col shadow-xl z-20">
        <div class="p-6 border-b border-white/10 flex items-center space-x-3">
            <div class="bg-white/20 backdrop-blur-sm p-2 rounded-xl">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                    </path>
                </svg>
            </div>
            <div>
                <h1 class="font-bold text-lg leading-tight">Sarpras Siswa</h1>
                <p class="text-white/60 text-xs">Layanan Aspirasi</p>
            </div>
        </div>

        <div class="p-4 flex-1 space-y-2 overflow-y-auto">
            <p class="px-3 text-xs font-semibold text-white/40 uppercase tracking-wider mb-2">Menu Utama</p>
            <a href="/dashboard"
                class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all bg-white text-blue-600 font-semibold shadow-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11V11a1 1 0 00-1-1h-3m-6 0a1 1 0 001-1v4a1 1 0 001 1h3m0-5V7a1 1 0 011-1h2a1 1 0 011 1v3m-6 0a1 1 0 001-1v4a1 1 0 001 1h3">
                    </path>
                </svg>
                <span>Dashboard Anda</span>
            </a>
        </div>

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

        <!-- Top Header -->
        <header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Halo, {{ Auth::user()->name }}!</h2>
                <p class="text-gray-500 text-xs">Sampaikan aspirasi Anda untuk perbaikan fasilitas sekolah</p>
            </div>
            <div class="text-right text-xs text-gray-400 font-medium hidden sm:block">
                Hari ini: <span class="text-gray-600">{{ date('d M Y') }}</span>
            </div>
        </header>

        <!-- Content Container -->
        <div class="p-6 max-w-5xl mx-auto space-y-8">

            {{-- Notifikasi Sukses --}}
            @if (session('success'))
                <div
                    class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl shadow-sm flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-600 flex-shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            {{-- STATS CARD (Filter) --}}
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

            <!-- BAGIAN ATAS: FORM PENGADUAN BARU -->
            <section class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-md font-semibold text-gray-800 flex items-center">
                        <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        Buat Pengaduan Baru
                    </h2>
                </div>

                <div class="p-6">
                    <form action="{{ route('aspirasi.store') }}" method="POST" enctype="multipart/form-data"
                        class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @csrf

                        <!-- Kolom Inputs Kiri -->
                        <div class="space-y-4">
                            {{-- Dropdown Kategori --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Sarana</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                            </path>
                                        </svg>
                                    </div>
                                    <select name="category_id"
                                        class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none appearance-none"
                                        required>
                                        <option value="" disabled selected>Pilih Kategori Sarana</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Upload Foto --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Bukti Kerusakan <span
                                        class="text-gray-400 font-normal">(Opsional)</span></label>
                                <input type="file" name="foto"
                                    class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 transition-all cursor-pointer">
                            </div>
                        </div>

                        <!-- Kolom Inputs Kanan + Submit -->
                        <div class="flex flex-col justify-between space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Detail Kerusakan /
                                    Aspirasi</label>
                                <textarea name="deskripsi" rows="3"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none resize-none placeholder-gray-400"
                                    placeholder="Jelaskan lokasi barang, jenis fasilitas, dan detail kerusakan..." required></textarea>
                            </div>

                            <button type="submit"
                                class="w-full bg-purple-700 hover:bg-purple-900 text-white font-semibold py-2.5 rounded-lg shadow-sm flex items-center justify-center space-x-2 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                                <span>Kirim Pengaduan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            <!-- BAGIAN BAWAH: HISTORI PENGADUAN ANDA -->
            <section class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h2 class="text-md font-semibold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Histori Pengaduan Anda
                        </h2>
                    </div>

                    <div class="p-6 space-y-6 bg-gray-50/50">
                        @forelse($aspirations as $aspi)
                            <div
                                class="border border-gray-200 rounded-xl p-5 shadow-sm bg-white transition-all hover:shadow-md">
                                <div
                                    class="flex flex-wrap justify-between items-center gap-2 mb-4 border-b border-gray-100 pb-3">
                                    <div class="flex flex-wrap gap-2">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold
                                            {{ $aspi->status == 'Selesai' ? 'bg-green-100 text-green-700' : '' }}
                                            {{ $aspi->status == 'Proses' ? 'bg-indigo-100 text-indigo-700' : '' }}
                                            {{ $aspi->status == 'Menunggu' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                                            ● {{ $aspi->status }}
                                        </span>
                                        <span
                                            class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                                            {{ $aspi->category?->name ?? 'Tanpa Kategori' }}
                                        </span>
                                    </div>
                                    <span
                                        class="text-xs text-gray-400 font-medium">{{ $aspi->created_at->format('d M Y, H:i') }}</span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="flex flex-col justify-between">
                                        <div>
                                            <p
                                                class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">
                                                Aspirasi Anda:</p>
                                            <p class="text-gray-700 text-sm leading-relaxed break-words">
                                                "{{ $aspi->deskripsi }}"</p>
                                        </div>
                                        @if ($aspi->foto)
                                            <div class="mt-4">
                                                <p class="text-[10px] font-bold text-gray-400 uppercase mb-1.5">Foto
                                                    Bukti:</p>
                                                <a href="{{ asset('storage/' . $aspi->foto) }}" target="_blank"
                                                    class="inline-block">
                                                    <img src="{{ asset('storage/' . $aspi->foto) }}"
                                                        class="w-32 h-24 object-cover rounded-lg border shadow-sm hover:scale-105 transition-all">
                                                </a>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="space-y-3">
                                        @if ($aspi->feedbacks && $aspi->feedbacks->count() > 0)
                                            <div class="p-4 bg-blue-50/70 border-l-4 border-blue-500 rounded-r-lg">
                                                <h4
                                                    class="text-[10px] font-bold text-blue-700 uppercase tracking-wider mb-1">
                                                    Tanggapan Admin:</h4>
                                                @foreach ($aspi->feedbacks as $fb)
                                                    <p class="text-xs text-gray-700 italic leading-relaxed">
                                                        "{{ $fb->komentar }}"</p>
                                                @endforeach
                                            </div>
                                        @else
                                            <div
                                                class="p-4 bg-gray-50 border border-dashed border-gray-200 rounded-lg h-full flex items-center justify-center">
                                                <p class="text-xs text-gray-400 italic">Belum ada tanggapan tertulis
                                                </p>
                                            </div>
                                        @endif

                                        @if ($aspi->foto_perbaikan)
                                            <div class="p-4 bg-green-50/70 border-l-4 border-green-500 rounded-r-lg">
                                                <h4
                                                    class="text-[10px] font-bold text-green-700 uppercase tracking-wider mb-1.5">
                                                    Hasil Perbaikan Realisasi:</h4>
                                                <a href="{{ asset('storage/' . $aspi->foto_perbaikan) }}"
                                                    target="_blank" class="inline-block">
                                                    <img src="{{ asset('storage/' . $aspi->foto_perbaikan) }}"
                                                        class="w-full h-24 object-cover rounded-lg border border-green-200 shadow-sm hover:opacity-90 transition">
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                @if ($aspi->status == 'Menunggu')
                                    <div class="mt-4 pt-3 border-t border-gray-100 flex justify-start gap-2">
                                        <a href="{{ route('aspirasi.edit', $aspi->id) }}"
                                            class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg transition shadow-sm">Edit</a>
                                        <form action="{{ route('aspirasi.destroy', $aspi->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus pengaduan ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-xs font-semibold rounded-lg transition shadow-sm">Hapus</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-12 bg-white rounded-xl border border-gray-200">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                                <p class="text-gray-400 text-sm">Belum ada riwayat laporan yang Anda kirimkan.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        {{ $aspirations->links() }}
                    </div>
                </div>
            </section>

        </div>
    </main>

</body>

</html>
