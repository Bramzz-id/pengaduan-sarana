<!DOCTYPE html>
<html lang="id">

<head>
    <title>Dashboard Siswa - Pengaduan Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen">
    {{-- 1.HEADER --}}
    <div class="bg-blue-600 shadow-lg">
        <div class="max-w-6xl mx-auto px-6 py-6">
            {{-- Navbar --}}
            <div class="flex justify-between items-center">
                {{-- Judul --}}
                <div class="flex items-center space-x-4">
                    <div class="bg-white/20 backdrop-blur-sm p-3 rounded-xl">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white">Halo, {{ Auth::user()->name }}!</h1>
                        <p class="text-white/80 text-sm">Sampaikan aspirasi Anda untuk perbaikan sekolah</p>
                    </div>
                </div>

                {{-- Logout --}}
                <form action="/logout" method="POST">
                    @csrf
                    <button
                        class="flex items-center space-x-2 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white px-5 py-2.5 rounded-lg transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                        <span class="font-semibold">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- 2.SUCCESS ALERT DAN FORM ASPIRASI --}}
    <div class="max-w-6xl mx-auto px-6 py-8">
        {{-- Success Alert --}}
        @if (session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <p class="text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-md mb-8 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-white shadow-md">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-black mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <h2 class="text-lg font-semibold text-black">Buat Pengaduan Baru</h2>
                </div>
            </div>

            <div class="p-6">
                <form action="{{ route('aspirasi.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori Sarana</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                        </path>
                                    </svg>
                                </div>
                                <select name="kategori"
                                    class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 outline-none"
                                    required>
                                    <option value="Fasilitas">Fasilitas Kelas (Meja, Kursi, AC)</option>
                                    <option value="Kebersihan">Kebersihan (Toilet, Kantin, Lingkungan)</option>
                                    <option value="Teknologi">Teknologi (WiFi, Lab Komputer, Proyektor)</option>
                                    <option value="Olahraga">Sarana Olahraga</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Detail
                                Kerusakan/Aspirasi</label>
                            <textarea name="deskripsi" rows="4"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 outline-none resize-none"
                                placeholder="Jelaskan secara detail permasalahan atau aspirasi Anda..." required></textarea>
                        </div>

                        {{-- FITUR TAMBAHAN: Upload Foto Bukti --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Bukti Kerusakan
                                (Opsional)</label>
                            <input type="file" name="foto" accept="image/*"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>

                        <button type="submit"
                            class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3.5 rounded-lg shadow-lg flex items-center justify-center space-x-2 transition-transform hover:scale-[1.01]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            <span>Kirim Pengaduan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- 3.HISTORY SECTION --}}
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-white shadow-md">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-black mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h2 class="text-lg font-semibold text-black">Histori Pengaduan Anda</h2>
                </div>
            </div>

            <div class="space-y-6">
                @forelse($aspirations as $aspi)
                    <div class="border-2 border-gray-100 rounded-xl p-5 shadow-sm bg-white">
                        {{-- Baris Atas: Status & Tanggal --}}
                        <div class="flex justify-between items-center mb-4 border-b pb-3">
                            <div class="flex gap-2">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-bold {{ $aspi->status == 'Selesai' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    ● {{ $aspi->status }}
                                </span>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                    {{ $aspi->kategori }}
                                </span>
                            </div>
                            <span class="text-xs text-gray-400">{{ $aspi->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        {{-- Konten Utama: Menggunakan Flex untuk Kiri (User) dan Kanan (Admin) --}}
                        <div class="flex flex-col md:flex-row gap-6">

                            {{-- Sisi Kiri: Aspirasi Siswa --}}
                            <div class="flex-1">
                                <p class="text-gray-800 font-medium mb-3">"{{ $aspi->deskripsi }}"</p>
                                @if ($aspi->foto)
                                    <div class="mt-2">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Foto Bukti Anda:
                                        </p>
                                        <a href="{{ asset('storage/' . $aspi->foto) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $aspi->foto) }}"
                                                class="w-40 h-28 object-cover rounded-lg border shadow-sm hover:opacity-80 transition">
                                        </a>
                                    </div>
                                @endif
                            </div>

                            {{-- Sisi Kanan: Respon Admin (Hanya muncul jika ada feedback/foto perbaikan) --}}
                            @if (($aspi->feedbacks && $aspi->feedbacks->count() > 0) || $aspi->foto_perbaikan)
                                <div class="flex-1 space-y-3">
                                    @if ($aspi->feedbacks && $aspi->feedbacks->count() > 0)
                                        <div class="p-4 bg-blue-50 border-l-4 border-blue-400 rounded-r-lg">
                                            <h4 class="text-xs font-bold text-blue-700 uppercase mb-1">Tanggapan Admin:
                                            </h4>
                                            @foreach ($aspi->feedbacks as $fb)
                                                <p class="text-sm text-gray-700 italic">"{{ $fb->komentar }}"</p>
                                            @endforeach
                                        </div>
                                    @endif

                                    @if ($aspi->foto_perbaikan)
                                        <div class="p-4 bg-green-50 border-l-4 border-green-400 rounded-r-lg">
                                            <h4 class="text-xs font-bold text-green-700 uppercase mb-1">Hasil
                                                Perbaikan:</h4>
                                            <a href="{{ asset('storage/' . $aspi->foto_perbaikan) }}"
                                                target="_blank">
                                                <img src="{{ asset('storage/' . $aspi->foto_perbaikan) }}"
                                                    class="w-full h-32 object-cover rounded-lg border border-green-200 shadow-sm hover:opacity-80 transition">
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        {{-- Tombol Aksi (Edit/Hapus) --}}
                        @if ($aspi->status == 'Menunggu')
                            <div class="mt-4 pt-4 border-t flex gap-2">
                                <a href="{{ route('aspirasi.edit', $aspi->id) }}"
                                    class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-lg transition">Edit</a>
                                <form action="{{ route('aspirasi.destroy', $aspi->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus pengaduan ini?')">
                                    @csrf @method('DELETE')
                                    <button
                                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-xs font-bold rounded-lg transition">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-10 bg-gray-50 rounded-xl border-2 border-dashed">
                        <p class="text-gray-400">Belum ada histori pengaduan.</p>
                    </div>
                @endforelse
            </div>

            {{-- Paginate --}}
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $aspirations->links() }}
            </div>
        </div>
    </div>
</body>

</html>
