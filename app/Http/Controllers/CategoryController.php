<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
  public function index(Request $request)
{
    $search = trim((string) $request->query('q'));

    $categories = Category::query()
        ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
        ->latest()
        ->get();

    return response()->json(['categories' => $categories], 200);
}

    public function show(Category $category)
    {
        return response()->json([
            'category' => $category->load(['books' => fn ($query) => $query->where('quantity', '>', 0)]),
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ]);

        $category = Category::create($data);

        return response()->json([
            'message'  => 'Category created successfully',
            'category' => $category,
        ], 201);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name,' . $category->id],
        ]);

        $category->update($data);

        return response()->json([
            'message'  => 'Category updated successfully',
            'category' => $category,
        ], 200);
    }

    public function destroy(Category $category)
    {
        if ($category->books()->exists()) {
            return response()->json(['message' => 'Cannot delete a category that has books'], 422);
        }

        $category->delete();

        return response()->json([
            'message' => 'Category deleted successfully',
        ], 200);
    }
}
