<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembina\StoreCategoryRequest;
use App\Http\Requests\Pembina\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLogs) {}

    public function index(): View
    {
        $categories = Category::query()
            ->withCount(['materials', 'challenges'])
            ->orderBy('name')
            ->get();

        return view('pembina.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $category = DB::transaction(function () use ($data, $request): Category {
            $category = Category::query()->create([
                'name' => $data['name'],
                'is_active' => $data['is_active'] ?? true,
            ]);

            $this->activityLogs->log($request->user(), 'category_created', $category, ['name' => $category->name]);

            return $category;
        });

        return redirect()
            ->route('pembina.categories.index')
            ->with('status', "Kategori \"{$category->name}\" berhasil ditambahkan.");
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($category, $data, $request): void {
            $category->update([
                'name' => $data['name'],
                'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : $category->is_active,
            ]);
            $this->activityLogs->log($request->user(), 'category_updated', $category, [
                'name' => $category->name,
                'is_active' => $category->is_active,
            ]);
        });

        return redirect()
            ->route('pembina.categories.index')
            ->with('status', "Kategori \"{$category->name}\" berhasil diperbarui.");
    }

    public function toggleActive(Request $request, Category $category): RedirectResponse
    {
        $category = DB::transaction(function () use ($category, $request): Category {
            $category = Category::query()->lockForUpdate()->findOrFail($category->getKey());
            $category->update(['is_active' => ! $category->is_active]);
            $action = $category->is_active ? 'category_activated' : 'category_deactivated';
            $this->activityLogs->log($request->user(), $action, $category, ['name' => $category->name]);

            return $category;
        });

        $label = $category->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('pembina.categories.index')
            ->with('status', "Kategori \"{$category->name}\" berhasil {$label}.");
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        if ($category->materials()->exists() || $category->challenges()->exists()) {
            return redirect()
                ->route('pembina.categories.index')
                ->withErrors(['category' => "Kategori \"{$category->name}\" masih digunakan oleh materi atau challenge. Nonaktifkan saja jika tidak dipakai."]);
        }

        $name = $category->name;
        DB::transaction(function () use ($category, $name, $request): void {
            $category->delete();
            $this->activityLogs->log($request->user(), 'category_deleted', $category, ['name' => $name]);
        });

        return redirect()
            ->route('pembina.categories.index')
            ->with('status', "Kategori \"{$name}\" berhasil dihapus.");
    }
}
