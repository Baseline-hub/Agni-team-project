<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index');
    }

    public function data()
    {
        $categories = Category::orderBy('id', 'desc')->get();

        $data = $categories->map(function ($category) {
            return [
                'id'      => $category->id,
                'name'    => $category->name,
                'actions' => '
    <button class="btn btn-sm editBtn me-1"
            style="color: #04beb3; border: 1px solid #04beb3; background-color: transparent;"
            onmouseover="this.style.backgroundColor=\'#04beb3\'; this.style.color=\'#fff\';"
            onmouseout="this.style.backgroundColor=\'transparent\'; this.style.color=\'#04beb3\';"
            data-id="' . $category->id . '"
            data-name="' . htmlspecialchars($category->name, ENT_QUOTES, "UTF-8") . '"
            title="Edit">
        <i class="fa-solid fa-pen-to-square"></i>
    </button>
    <button class="btn btn-sm btn-outline-danger deleteBtn"
            data-id="' . $category->id . '"
            title="Delete">
        <i class="fa-solid fa-trash"></i>
    </button>
',

            ];
        });

        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully!'
        ]);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully!'
        ]);
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully!'
        ]);
    }
}