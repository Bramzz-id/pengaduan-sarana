<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aspirasi - Pengaduan Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-4 md:p-8">
    {{-- 1.FORM SECTION --}}
    <div class="max-w-4xl mx-auto">
        {{-- Judul --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-blue-800">Edit Aspirasi</h1>
            <a href="/siswa"
                class="bg-gray-500 text-white px-4 py-2 rounded text-sm hover:bg-gray-600 transition">Kembali</a>
        </div>

        {{-- Form edit data siswa --}}
        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <h2 class="text-lg font-semibold mb-4 border-b pb-2">Ubah Data Pengaduan</h2>

            <form action="{{ route('aspirasi.update', $aspi->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-4">
                    {{-- Kategori --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori Sarana</label>
                        <select name="kategori" class="w-full border p-2 rounded mt-1 focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="Fasilitas" {{ $aspi->kategori == 'Fasilitas' ? 'selected' : '' }}>Fasilitas
                                Kelas (Meja, Kursi, AC)</option>
                            <option value="Kebersihan" {{ $aspi->kategori == 'Kebersihan' ? 'selected' : '' }}>
                                Kebersihan (Toilet, Kantin, Lingkungan)</option>
                            <option value="Teknologi" {{ $aspi->kategori == 'Teknologi' ? 'selected' : '' }}>Teknologi
                                (WiFi, Lab Komputer, Proyektor)</option>
                            <option value="Olahraga" {{ $aspi->kategori == 'Olahraga' ? 'selected' : '' }}>Sarana
                                Olahraga</option>
                        </select>
                    </div>

                    {{-- Detail Aspirasi --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Detail Kerusakan/Aspirasi</label>
                        <textarea name="deskripsi" rows="3" class="w-full border p-2 rounded mt-1 focus:ring-2 focus:ring-blue-500"
                            placeholder="Jelaskan secara detail..." required>{{ $aspi->deskripsi }}</textarea>
                    </div>

                    {{-- FITUR FOTO --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Foto Bukti (Opsional)</label>

                        {{-- Tampilkan foto lama jika ada --}}
                        @if ($aspi->foto)
                            <div class="mt-2 mb-3">
                                <p class="text-xs text-gray-500 mb-1">Foto saat ini:</p>
                                <a href="{{ asset('storage/' . $aspi->foto) }}" target="_blank" class="inline-block">
                                    <img src="{{ asset('storage/' . $aspi->foto) }}"
                                        class="w-32 h-24 object-cover rounded border">
                                </a>
                            </div>
                        @endif

                        <input type="file" name="foto"
                            class="w-full text-sm text-gray-500 mt-1
                            file:mr-4 file:py-2 file:px-4
                            file:rounded file:border-0
                            file:text-sm file:font-semibold
                            file:bg-blue-50 file:text-blue-700
                            hover:file:bg-blue-100">
                        <p class="text-[10px] text-gray-400 mt-1">*Pilih file baru jika ingin mengganti foto</p>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex gap-2 mt-4">
                        <button type="submit"
                            class="flex-1 bg-blue-600 text-white font-bold py-2 rounded shadow hover:bg-blue-700 transition">Simpan
                            Perubahan</button>
                        <a href="/siswa"
                            class="flex-1 bg-gray-200 text-gray-700 font-bold py-2 rounded shadow text-center hover:bg-gray-300 transition">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
