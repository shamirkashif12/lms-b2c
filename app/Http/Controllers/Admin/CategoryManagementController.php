<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryManagementController extends Controller
{
    public function index()
    {
        return view('admin.categories', [
            'categories' => Category::withCount('courses')->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ]);

        Category::create($data);

        return back()->with('success', 'Category created successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->courses()->exists()) {
            return back()->withErrors('Cannot delete category with courses.');
        }

        $category->delete();

        return back()->with('success', 'Category deleted successfully.');
    }
}
