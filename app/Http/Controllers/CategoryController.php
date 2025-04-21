<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($request->all());

        return redirect()->route('category.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $Category)
    {
        return view('user.category.edit', compact('Category'));
    }

    public function update(Request $request, Category $Category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $Category->update($request->all());

        return redirect()->route('category.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $Category)
    {
        $Category->delete();

        return redirect()->route('category.index')->with('success', 'Category deleted successfully.');
    }

}
