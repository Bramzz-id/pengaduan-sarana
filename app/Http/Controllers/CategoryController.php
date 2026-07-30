<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Aspiration;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('aspirations')->get();
        return view('admin.categories_index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:categories,name|max:50']);
        Category::create(['name' => $request->name]);
        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|max:50|unique:categories,name,' . $id]);
        $category = Category::findOrFail($id);
        $category->update(['name' => $request->name]);
        return back()->with('success', 'Kategori berhasil diubah!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // Proteksi: Cek apakah kategori masih dipakai di tabel aspirasi
        $isUsed = Aspiration::where('category_id', $id)->exists();

        if ($isUsed) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih digunakan dalam aspirasi!');
        }

        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}
