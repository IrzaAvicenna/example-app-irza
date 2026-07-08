<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /*
    public function index(Request $request) {
        $id = $request->query('id');
        $kategori = $request->input('kategori');
        echo 'ID : ' . $id . '<br>';
        echo 'Kategori : ' . $kategori;
    }*/


    public function sapa($nama) {
        echo 'Hello, Selamat kamu di tangkap ' . $nama;
    }

    public function index() {
        $title = 'Category Dashboard';

        $categories = Category::orderBy('name')->get();
        
        return view('category.index', [
            'title'       => $title,
            'categories'  => $categories
        ]);
    }

    public function create() {
        $title = 'Tambah Category';
        
        return view('category.create', [
            'title'       => $title,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|unique:categories|max:255',
            'description' => 'required',
        ]);

        $validated['slug'] = str($validated['name'])->slug();

        Category::create($validated);

        return redirect('/category')->with('success', 'Category berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect('/category')->with('success', 'Category berhasil dihapus!');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        $title = 'Edit Category';

        return view('category.edit', [
            'title'     => $title,
            'category'  => $category
        ]);
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $validated = $request->validate([
            'name'          => 'required|max:255|unique:categories,name,' . $category->id,
            'description'   => 'required',
            'is_active'     => 'required|boolean'
        ]);

        $validated['slug'] = str($validated['name'])->slug();

        $category->update($validated);

        return redirect('/category')->with('success', 'Category berhasil diperbarui');
    }
}
