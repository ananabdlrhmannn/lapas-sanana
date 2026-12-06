<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::withCount('news')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:60']);
        $slug = Str::slug($data['name']);
        $request->merge(['slug' => $slug])->validate(['slug' => 'unique:categories,slug'], ['slug.unique' => 'Kategori sudah ada.']);
        Category::create(['name' => $data['name'], 'slug' => $slug]);

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate(['name' => 'required|string|max:60']);
        $slug = Str::slug($data['name']);
        $request->merge(['slug' => $slug])->validate(['slug' => Rule::unique('categories', 'slug')->ignore($category->id)], ['slug.unique' => 'Kategori sudah ada.']);
        $category->update(['name' => $data['name'], 'slug' => $slug]);

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        $category->delete(); // berita terkait otomatis menjadi tanpa kategori

        return back()->with('success', 'Kategori dihapus.');
    }
}
