<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    /**
     * @var array<int, string>
     */
    private const AVAILABLE_ICONS = [
        'squares-2x2',
        'cake',
        'shopping-bag',
        'sparkles',
        'heart',
        'leaf',
        'home',
        'cube',
        'star',
    ];

    public function index(): Response
    {
        $this->authorize('viewAny', Category::class);

        $categories = Category::query()
            ->with('parent')
            ->withCount('products')
            ->ordered()
            ->paginate(20)
            ->through(fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'icon' => $category->icon ?? 'squares-2x2',
                'parent_name' => $category->parent?->name,
                'products_count' => (int) $category->products_count,
                'sort_order' => (int) $category->sort_order,
                'is_active' => (bool) $category->is_active,
                'edit_url' => route('admin.categories.edit', $category),
                'destroy_url' => route('admin.categories.destroy', $category),
            ]);

        return Inertia::render('Admin/Categories/Index', [
            'categories' => $categories,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Category::class);

        return Inertia::render('Admin/Categories/Create', [
            'parents' => Category::query()
                ->whereNull('parent_id')
                ->ordered()
                ->get(['id', 'name'])
                ->map(fn (Category $parent): array => [
                    'id' => $parent->id,
                    'name' => $parent->name,
                ])->values()->all(),
            'icons' => self::AVAILABLE_ICONS,
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Category::query()->create($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dibuat.');
    }

    public function edit(Category $category): Response
    {
        $this->authorize('update', $category);

        return Inertia::render('Admin/Categories/Edit', [
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'parent_id' => $category->parent_id,
                'description' => $category->description ?? '',
                'icon' => $category->icon ?? 'squares-2x2',
                'sort_order' => (int) $category->sort_order,
                'is_active' => (bool) $category->is_active,
            ],
            'parents' => Category::query()
                ->whereNull('parent_id')
                ->whereKeyNot($category->id)
                ->ordered()
                ->get(['id', 'name'])
                ->map(fn (Category $parent): array => [
                    'id' => $parent->id,
                    'name' => $parent->name,
                ])->values()->all(),
            'icons' => self::AVAILABLE_ICONS,
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();

        if ($data['name'] !== $category->name) {
            $data['slug'] = $this->uniqueSlug($data['name']);
        }

        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? $category->sort_order;

        $category->fill($data)->save();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;

        while (Category::query()->withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.Str::lower(Str::random(4));
        }

        return $slug;
    }
}
