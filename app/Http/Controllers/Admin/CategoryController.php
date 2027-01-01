<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories', [
            'categories' => Category::withCount('books')->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return back()->with('success', 'تمت إضافة التصنيف.');
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return back()->with('success', 'تم تعديل التصنيف.');
    }

    public function destroy(Category $category)
    {
        // ما في foreign key بقاعدة البيانات، فمنمنع حذف تصنيف فيه كتب
        if ($category->books()->exists()) {
            return back()->withErrors(['name' => 'لا يمكن حذف تصنيف يحتوي على كتب.']);
        }

        $category->delete();

        return back()->with('success', 'تم حذف التصنيف.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category)],
        ], [
            'name.required' => 'أدخل اسم التصنيف.',
            'name.unique'   => 'هذا التصنيف موجود مسبقاً.',
        ]);
    }
}
