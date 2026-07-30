<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use App\Models\Feedback;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AspirationController extends Controller
{
    public function indexSiswa(Request $request)
    {
        if (Auth::user()->role !== 'siswa') {
            return redirect('/admin')->with('error', 'Anda tidak memiliki akses ke halaman tersebut!');
        }

        // Ambil ID siswa yang sedang aktif
        $userId = Auth::id();

        // 1. Ambil semua kategori dari database untuk isi dropdown form
        $categories = Category::all();

        // 2. Hitung Statistik (Tanpa Filter) khusus untuk Stats Cards milik siswa ini sendiri
        $countMenunggu = Aspiration::where('user_id', $userId)->where('status', 'Menunggu')->count();
        $countProses   = Aspiration::where('user_id', $userId)->where('status', 'Proses')->count();
        $countSelesai  = Aspiration::where('user_id', $userId)->where('status', 'Selesai')->count();

        // 3. Buat Base Query Utama untuk History (Khusus data milik siswa ini)
        $query = Aspiration::with(['category', 'feedbacks'])->where('user_id', $userId);

        // 4. Proses Filter jika Card Status diklik oleh siswa
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 5. Eksekusi Pagination (Gunakan dengan withQueryString() agar filter tidak hilang saat ganti halaman)
        $aspirations = $query->latest()->paginate(4)->withQueryString();

        // 6. Kirimkan semua variabel yang dibutuhkan ke Blade
        return view('siswa.siswa_dashboard', compact(
            'aspirations',
            'categories',
            'countMenunggu',
            'countProses',
            'countSelesai'
        ));
    }

    public function indexAdmin(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/siswa')->with('error', 'Anda tidak memiliki akses ke halaman tersebut!');
        }

        // 1. Ambil semua kategori untuk mengisi dropdown filter di view
        $categories = Category::all();

        // 2. Hitung Statistik (Tanpa Filter) untuk Stats Cards
        $countMenunggu = Aspiration::where('status', 'Menunggu')->count();
        $countProses = Aspiration::where('status', 'Proses')->count();
        $countSelesai = Aspiration::where('status', 'Selesai')->count();
        $totalAspirasi = Aspiration::count();

        // 3. Query Utama untuk Tabel (Dengan Filter)
        // Gunakan with('category') agar aplikasi tidak lambat (Eager Loading)
        $query = Aspiration::with(['user', 'category']);

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        // UPDATE: Sekarang kita filter berdasarkan category_id
        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 4. Eksekusi Pagination
        $aspirations = $query->latest()->paginate(5)->withQueryString();

        return view('admin.admin_dashboard', compact(
            'aspirations',
            'categories', // Tambahkan ini agar bisa di-looping di view
            'countMenunggu',
            'countProses',
            'countSelesai',
            'totalAspirasi'
        ));
    }

    public function Store(Request $request)
    {
        // dd($request->all());
        // 1. Validasi: Ganti 'kategori' menjadi 'category_id'
        // Tambahkan 'exists:categories,id' untuk memastikan ID yang dikirim benar-benar ada di tabel categories
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'deskripsi'   => 'required',
            'foto'        => 'nullable|image|max:2048'
        ], [
            // Custom pesan error agar lebih ramah bagi siswa
            'category_id.required' => 'Silakan pilih kategori sarana terlebih dahulu.',
            'deskripsi.required'   => 'Mohon isi detail laporan Anda.',
            'deskripsi.min'        => 'Deskripsi minimal harus 10 karakter.',
        ]);

        // 2. Proses Upload Foto
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('aspirasi', 'public');
        }

        // 3. Tambahkan User ID dan set status awal
        $data['user_id'] = Auth::id();
        $data['status']  = 'Menunggu'; // Opsional: Memastikan status terisi otomatis

        // 4. Simpan ke Database
        Aspiration::create($data);

        return back()->with('success', 'Aspirasi berhasil terkirim!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required',
            'komentar' => 'required',
            'foto_perbaikan' => 'nullable|image|max:2048'
        ]);

        $aspi = Aspiration::findOrFail($id);

        if ($request->hasFile('foto_perbaikan')) {
            $path = $request->file('foto_perbaikan')->store('perbaikan', 'public');
            $aspi->foto_perbaikan = $path;
        }

        $aspi->status = $request->status;
        $aspi->save();

        Feedback::updateOrCreate(
            ['aspiration_id' => $id],
            ['komentar' => $request->komentar]
        );

        return back()->with('success', 'Berhasil memperbarui status dan mengirim bukti perbaikan!');
    }

    // ... sisa method update, edit, dan destroy tetap sama ...
    public function update(Request $request, $id)
    {
        $aspi = Aspiration::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $data = $request->validate([
            'kategori' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('aspirasi', 'public');
        }

        $aspi->update($data);
        return redirect('/siswa')->with('success', 'Aspirasi berhasil diperbarui!');
    }

    public function edit($id)
    {
        $aspi = Aspiration::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($aspi->status !== 'Menunggu') {
            return back()->with('error', 'Aspirasi yang sedang diproses tidak bisa diubah!');
        }

        return view('siswa.siswa_edit', compact('aspi'));
    }

    public function destroy($id)
    {
        $aspi = Aspiration::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($aspi->status !== 'Menunggu') {
            return back()->with('error', 'Tidak bisa menghapus aspirasi yang sudah diproses!');
        }

        $aspi->delete();
        return back()->with('success', 'Aspirasi berhasil dihapus!');
    }
}
