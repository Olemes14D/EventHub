<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the categories.
     */
    public function index(Request $request)
    {
        $query = Category::with('parent', 'children');

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by parent category
        if ($request->has('parent_id')) {
            $query->where('parent_id', $request->parent_id);
        }

        // Order by name
        $query->orderBy('name');

        $categories = $query->paginate(20);
        $parentCategories = Category::whereNull('parent_id')->get();

        return view('admin.categories.index', compact('categories', 'parentCategories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        $parentCategories = Category::whereNull('parent_id')->orderBy('name')->get();
        return view('admin.categories.create', compact('parentCategories'));
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        // Generate slug from name
        $validated['slug'] = Str::slug($validated['name']);

        // Ensure slug is unique
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Category::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        $category = Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    /**
     * Display the specified category.
     */
    public function show(Category $category)
    {
        $category->load(['parent', 'children', 'events' => function($query) {
            $query->where('status', 'published')->latest()->take(10);
        }]);

        $eventsCount = $category->events()->where('status', 'published')->count();

        return view('admin.categories.show', compact('category', 'eventsCount'));
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category)
    {
        $parentCategories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('name')
            ->get();

        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category->id)
            ],
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'parent_id' => [
                'nullable',
                'exists:categories,id',
                function ($attribute, $value, $fail) use ($category) {
                    // Prevent setting parent to itself or its children
                    if ($value == $category->id) {
                        $fail('Une catégorie ne peut pas être son propre parent.');
                    }

                    if ($value && $this->isDescendant($category, $value)) {
                        $fail('Une catégorie ne peut pas avoir comme parent une de ses sous-catégories.');
                    }
                },
            ],
        ]);

        // Update slug if name changed
        if ($validated['name'] !== $category->name) {
            $newSlug = Str::slug($validated['name']);
            $originalSlug = $newSlug;
            $counter = 1;

            while (Category::where('slug', $newSlug)->where('id', '!=', $category->id)->exists()) {
                $newSlug = $originalSlug . '-' . $counter;
                $counter++;
            }

            $validated['slug'] = $newSlug;
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie mise à jour avec succès.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category)
    {
        // Check if category has events
        $eventsCount = $category->events()->count();
        if ($eventsCount > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', "Impossible de supprimer cette catégorie car elle contient {$eventsCount} événement(s).");
        }

        // Check if category has child categories
        $childrenCount = $category->children()->count();
        if ($childrenCount > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', "Impossible de supprimer cette catégorie car elle contient {$childrenCount} sous-catégorie(s).");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }

    /**
     * Get categories for API (AJAX requests)
     */
    public function apiIndex(Request $request)
    {
        $query = Category::query();

        // Filter by parent
        if ($request->has('parent_id')) {
            $query->where('parent_id', $request->parent_id);
        } else {
            $query->whereNull('parent_id');
        }

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories = $query->orderBy('name')->get(['id', 'name', 'slug', 'color', 'icon']);

        return response()->json($categories);
    }

    /**
     * Get category tree for select dropdown
     */
    public function getTree()
    {
        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return response()->json($this->buildCategoryTree($categories));
    }

    /**
     * Toggle category status (if you have a status field)
     */
    public function toggleStatus(Category $category)
    {
        // This assumes you might add a status field later
        $category->update([
            'status' => $category->status === 'active' ? 'inactive' : 'active'
        ]);

        return response()->json([
            'success' => true,
            'status' => $category->status,
            'message' => 'Statut de la catégorie mis à jour.'
        ]);
    }

    /**
     * Bulk delete categories
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id'
        ]);

        $deleted = 0;
        $errors = [];

        foreach ($request->categories as $categoryId) {
            $category = Category::find($categoryId);

            if ($category->events()->count() > 0 || $category->children()->count() > 0) {
                $errors[] = "La catégorie '{$category->name}' ne peut pas être supprimée car elle contient des événements ou des sous-catégories.";
                continue;
            }

            $category->delete();
            $deleted++;
        }

        $message = $deleted > 0 ? "{$deleted} catégorie(s) supprimée(s) avec succès." : "Aucune catégorie supprimée.";

        if (!empty($errors)) {
            $message .= ' Erreurs: ' . implode(' ', $errors);
        }

        return redirect()->route('admin.categories.index')->with('success', $message);
    }

    /**
     * Check if a category is descendant of another
     */
    private function isDescendant(Category $category, $potentialParentId)
    {
        $children = $category->children()->pluck('id')->toArray();

        if (in_array($potentialParentId, $children)) {
            return true;
        }

        foreach ($children as $childId) {
            $child = Category::find($childId);
            if ($this->isDescendant($child, $potentialParentId)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Build category tree for JSON response
     */
    private function buildCategoryTree($categories)
    {
        $tree = [];

        foreach ($categories as $category) {
            $item = [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'color' => $category->color,
                'icon' => $category->icon,
            ];

            if ($category->children->isNotEmpty()) {
                $item['children'] = $this->buildCategoryTree($category->children);
            }

            $tree[] = $item;
        }

        return $tree;
    }
}
