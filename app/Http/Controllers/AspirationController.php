<?php

namespace App\Http\Controllers;
use App\Models\Aspiration;
use App\Models\Feedback;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AspirationController extends Controller
{
    public function indexSiswa() {
        if (Auth::user()->role !== 'siswa') {
            return redirect('/admin')->with('error', 'Anda tidak memiliki akses ke halaman tersebut!');
        }
        $aspirations = Aspiration::where('user_id', Auth::id())->latest()->paginate(4);
        return view('siswa.siswa_dashboard', compact('aspirations'));
    }

    public function indexAdmin(Request $request) {
        if (Auth::user()->role !== 'admin') {
            return redirect('/siswa')->with('error', 'Anda tidak memiliki akses ke halaman tersebut!');
        }
        $query = Aspiration::query();
        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $aspirations = $query->latest()->paginate(5);
        return view('admin.admin_dashboard', compact('aspirations'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'kategori' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('aspirasi', 'public');
        }
        $data['user_id'] = Auth::id();
        Aspiration::create($data);
        return back()->with('success', 'Aspirasi terkirim!');
    }

    public function updateStatus(Request $request, $id) {
         $request->validate([
            'status' => 'required',
            'komentar' => 'required',
            'foto_perbaikan' => 'nullable|image|max:2048',
        ]);
        $aspi = Aspiration::findOrFail($id);

        if ($request->hasFile('foto_perbaikan')) {
            $path = $request->file('foto_perbaikan')->store('perbaikan', 'public');
            $aspi->foto_perbaikan = $path;
        }
        $aspi->status = $request->status;
        $aspi->save();

        Feedback::create([
            'aspiration_id' => $id,
            'komentar' => $request->komentar
        ]);

        return back()->with('success', 'Berhasil memperbarui status dan mengirim bukti perbaikan!');
    }

    public function update(Request $request,$id) {
        $data = $request->validate([
            'kategori' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|max:2048',
        ]);
        $aspi = Aspiration::findOrFail($id);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('aspirasi', 'public');
        }
        $aspi->update($data);
        return redirect('/siswa')->with('success', 'Aspirasi berhasil diperbarui!');
    }

    public function edit($id) {
        $aspi = Aspiration::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        if ($aspi->status !== 'Menunggu') {
            return back()->with('error', 'Aspirasi yang sedang diproses tidak bisa diubah!');
        }
        return view('siswa.siswa_edit', compact('aspi'));
    }

    public function destroy($id) {
        $aspi = Aspiration::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        if ($aspi->status !== 'Menunggu') {
            return back()->with('error', 'Tidak bisa menghapus aspirasi yang sudah diproses!');
        }
        $aspi->delete();
        return back()->with('success', 'Aspirasi berhasil dihapus!');
    }
}
