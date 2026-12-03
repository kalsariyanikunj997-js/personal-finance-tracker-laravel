<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = $request->user()
            ->categories()
            ->withCount(['transactions', 'budgets'])
            ->orderBy('name')
            ->get()
            ->groupBy('type');

        return view('categories.index', [
            'incomeCategories' => $categories->get(Category::TYPE_INCOME, collect()),
            'expenseCategories' => $categories->get(Category::TYPE_EXPENSE, collect()),
        ]);
    }

    public function create(Request $request): View
    {
        $type = $request->query('type');

        if (! in_array($type, [Category::TYPE_INCOME, Category::TYPE_EXPENSE], true)) {
            $type = Category::TYPE_EXPENSE;
        }

        return view('categories.create', ['type' => $type]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $request->user()->categories()->create($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('status', 'Category added.');
    }

    public function edit(Category $category): View
    {
        $this->authorize('update', $category);

        return view('categories.edit', ['category' => $category]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $this->authorize('update', $category);

        $category->update($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('status', 'Category renamed.');
    }

    public function confirmDelete(Category $category): View
    {
        $this->authorize('delete', $category);

        $category->loadCount(['transactions', 'budgets']);

        return view('categories.delete', ['category' => $category]);
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        if ($category->isInUse()) {
            return back()->withErrors([
                'category' => 'This category is used by transactions or budgets and cannot be deleted.',
            ]);
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('status', 'Category deleted.');
    }
}