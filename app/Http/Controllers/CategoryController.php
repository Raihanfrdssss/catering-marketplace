<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories', ['categories' => Category::orderBy('name')->paginate(20)]);
    }

    public function store(CategoryRequest $request, CategoryService $service): RedirectResponse
    {
        $service->save($request->user(), $request->validated());

        return redirect()->route('admin.categories')->with('status', 'Kategori dibuat.');
    }

    public function update(CategoryRequest $request, Category $category, CategoryService $service): RedirectResponse
    {
        $service->save($request->user(), $request->validated(), $category);

        return redirect()->route('admin.categories')->with('status', 'Kategori diperbarui.');
    }
}
