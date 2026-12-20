<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembina\StoreCategoryRequest;
use App\Http\Requests\Pembina\UpdateCategoryRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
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

        $category = Category::query()->create([
            'name' => $data['name'],
            'is_active' => $data['is_active'] ?? true,
        ]);

        ActivityLog::query()->create([
            'user_id' => $request->user()->id,
            'action' => 'category_created',
            'target_type' => Category::class,
            'target_id' => $category->id,
            'meta' => ['name' => $category->name],
        ]);

        return redirect()
            ->route('pembina.categories.index')
            ->with('status', "Kategori \"{$category->name}\" berhasil ditambahkan.");
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();

        $category->update([
            'name' => $data['name'],
            'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : $category->is_active,
        ]);

        ActivityLog::query()->create([
            'user_id' => $request->user()->id,
            'action' => 'category_updated',
            'target_type' => Category::class,
            'target_id' => $category->id,
            'meta' => ['name' => $category->name, 'is_active' => $category->is_active],
        ]);

        return redirect()
            ->route('pembina.categories.index')
            ->with('status', "Kategori \"{$category->name}\" berhasil diperbarui.");
    }

    public function toggleActive(Request $request, Category $category): RedirectResponse
    {
        $category->update([
            'is_active' => ! $category->is_active,
        ]);

        ActivityLog::query()->create([
            'user_id' => $request->user()->id,
            'action' => $category->is_active ? 'category_activated' : 'category_deactivated',
            'target_type' => Category::class,
            'target_id' => $category->id,
            'meta' => ['name' => $category->name],
        ]);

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
        $id = $category->id;
        $category->delete();

        ActivityLog::query()->create([
            'user_id' => $request->user()->id,
            'action' => 'category_deleted',
            'target_type' => Category::class,
            'target_id' => $id,
            'meta' => ['name' => $name],
        ]);

        return redirect()
            ->route('pembina.categories.index')
            ->with('status', "Kategori \"{$name}\" berhasil dihapus.");
    }
}
