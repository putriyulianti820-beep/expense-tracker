<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index', [
            'categories' => Category::withCount('transactions')->orderBy('type', 'desc')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('categories')->where(fn ($q) => $q->where('type', $request->input('type'))),
            ],
            'type' => ['required', Rule::in(['income', 'expense'])],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori dengan jenis tersebut sudah ada.',
            'type.required' => 'Jenis kategori wajib dipilih.',
        ]);

        Category::create($data);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroy(Category $category)
    {
        if ($category->transactions()->exists()) {
            return back()->withErrors(['category' => 'Kategori tidak bisa dihapus karena masih dipakai transaksi.']);
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
