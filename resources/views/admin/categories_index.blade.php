<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category - Tambah Kategori</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col md:flex-row">

    <!-- 1. SIDEBAR NAVIGATION (Sama dengan halaman dashboard) -->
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
            <a href="{{ route('admin.index') }}"
                class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all hover:bg-white/10 text-white/90">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z">
                    </path>
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- Manajemen Kategori (Aktif) -->
            <a href="{{ route('categories.index') }}"
                class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all bg-white text-blue-600 font-semibold shadow-md">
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
        <header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Kelola Kategori Aspirasi</h2>
                <p class="text-gray-500 text-xs">Tambah, ubah, atau hapus kategori penyaringan aspirasi siswa</p>
            </div>
        </header>

        <!-- Content Container -->
        <div class="p-6 max-w-7xl mx-auto">

            {{-- Notifikasi / Alerts --}}
            @if (session('success'))
                <div
                    class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 shadow-sm flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div
                    class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 shadow-sm flex items-center">
                    <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Form Tambah Kategori -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 h-fit">
                    <h2 class="text-md font-semibold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Tambah Kategori Baru
                    </h2>
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori</label>
                            <input type="text" name="name"
                                class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                                placeholder="Contoh: Sarana Prasarana" required>
                        </div>
                        <button type="submit"
                            class="w-full bg-purple-700 hover:bg-purple-900 text-white font-medium px-4 py-2.5 rounded-lg shadow-sm transition-colors">
                            Simpan Kategori
                        </button>
                    </form>
                </div>

                <!-- Tabel Daftar Kategori -->
                <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h2 class="text-md font-semibold text-gray-800">Daftar Kategori Tersedia</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th
                                        class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        Nama Kategori</th>
                                    <th
                                        class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        Jumlah Aspirasi</th>
                                    <th
                                        class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($categories as $cat)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                                            {{ $cat->name }}</td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            <span
                                                class="inline-flex px-2.5 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-700">
                                                {{ $cat->aspirations_count }}
                                            </span>
                                        </td>
                                        <td
                                            class="px-6 py-4 text-right whitespace-nowrap text-sm font-medium space-x-3">
                                            <!-- Edit Button -->
                                            <button
                                                onclick="editCategory('{{ $cat->id }}', '{{ $cat->name }}')"
                                                class="text-yellow-600 hover:text-yellow-900 transition-colors font-semibold">
                                                Edit
                                            </button>

                                            <!-- Hapus Form -->
                                            <form action="{{ route('categories.destroy', $cat->id) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-600 hover:text-red-900 transition-colors font-semibold"
                                                    onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Script Sederhana untuk Edit -->
    <script>
        function editCategory(id, name) {
            const newName = prompt("Ubah nama kategori:", name);
            if (newName && newName !== name) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/categories/${id}`;
                form.innerHTML = `
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="name" value="${newName}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>

</html>
