<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfferCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfferCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.offer-categories.index', [
            'categories' => OfferCategory::withCount('offers')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.offer-categories.form', [
            'category' => new OfferCategory(['is_active' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = OfferCategory::uniqueSlug(($data['slug'] ?? null) ?: $data['name']);

        OfferCategory::create($data);

        return redirect()->route('admin.offer-categories.index')->with('status', 'Offer category created.');
    }

    public function edit(OfferCategory $offerCategory): View
    {
        return view('admin.offer-categories.form', [
            'category' => $offerCategory,
        ]);
    }

    public function update(Request $request, OfferCategory $offerCategory): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = OfferCategory::uniqueSlug(($data['slug'] ?? null) ?: $offerCategory->slug ?: $data['name'], $offerCategory->id);

        $offerCategory->update($data);

        return redirect()->route('admin.offer-categories.index')->with('status', 'Offer category updated.');
    }

    public function destroy(OfferCategory $offerCategory): RedirectResponse
    {
        $offerCategory->offers()->update(['offer_category_id' => null]);
        $offerCategory->delete();

        return back()->with('status', 'Offer category deleted. Its offers are now uncategorised.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:600'],
            'is_active' => ['boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
