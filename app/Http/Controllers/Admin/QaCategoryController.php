<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QaCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class QaCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.qa-categories.index', [
            'categories' => QaCategory::withCount('questions')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.qa-categories.form', [
            'category' => new QaCategory(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = QaCategory::uniqueSlug(($data['slug'] ?? null) ?: $data['name']);

        QaCategory::create($data);

        Cache::forget('wedo.sitemap');

        return redirect()->route('admin.qa-categories.index')->with('status', 'Q&A category created.');
    }

    public function edit(QaCategory $qaCategory): View
    {
        return view('admin.qa-categories.form', [
            'category' => $qaCategory,
        ]);
    }

    public function update(Request $request, QaCategory $qaCategory): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = QaCategory::uniqueSlug(($data['slug'] ?? null) ?: $qaCategory->slug ?: $data['name'], $qaCategory->id);

        $qaCategory->update($data);

        Cache::forget('wedo.sitemap');

        return redirect()->route('admin.qa-categories.index')->with('status', 'Q&A category updated.');
    }

    public function destroy(QaCategory $qaCategory): RedirectResponse
    {
        $qaCategory->questions()->update(['qa_category_id' => null]);
        $qaCategory->delete();

        Cache::forget('wedo.sitemap');

        return back()->with('status', 'Q&A category deleted. Its questions are now uncategorised.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:600'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
        ]);

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
