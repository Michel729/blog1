<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create(['name' => $request->name]);

        return redirect()->back()->with('success', 'Category added successfully!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete(); // Soft Delete

        return redirect()->back()->with('success', 'Category deleted successfully!');
    }

    // ⬇ عرض الكاتيجوريز المحذوفة
    public function trashed()
    {
        $categories = Category::onlyTrashed()->get();
        return view('admin.categories-trashed', compact('categories'));
    }

    // ⬇ استرجاع كاتيجوري محذوفة
    public function restore($id)
    {
        $category = Category::onlyTrashed()->where('id', $id)->firstOrFail();
        $category->restore();

        return redirect()->back()->with('success', 'Category restored successfully!');
    }

    // ⬇ حذف نهائي من قاعدة البيانات
    public function forceDelete($id)
    {
        $category = Category::onlyTrashed()->where('id', $id)->firstOrFail();
        $category->forceDelete();

        return redirect()->back()->with('success', 'Category permanently deleted!');
    }
}
