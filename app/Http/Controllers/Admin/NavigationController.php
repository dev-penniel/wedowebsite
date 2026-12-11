<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavigationItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NavigationController extends Controller
{
    public const LOCATIONS = [
        'header' => 'Header',
        'footer_services' => 'Footer — Services',
        'footer_academy' => 'Footer — Academy',
        'footer_company' => 'Footer — Company',
    ];

    public function index(): View
    {
        return view('admin.navigation', [
            'items' => NavigationItem::orderBy('location')->orderBy('sort_order')->orderBy('id')->get()->groupBy('location'),
            'locations' => self::LOCATIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        NavigationItem::create($data);

        return back()->with('status', 'Navigation item added.');
    }

    public function update(Request $request, NavigationItem $navigation): RedirectResponse
    {
        $data = $this->validated($request);

        $navigation->update($data);

        return back()->with('status', 'Navigation item updated.');
    }

    public function destroy(NavigationItem $navigation): RedirectResponse
    {
        $navigation->delete();

        return back()->with('status', 'Navigation item removed.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'url' => ['required', 'string', 'max:2048'],
            'location' => ['required', 'in:'.implode(',', array_keys(self::LOCATIONS))],
            'target' => ['nullable', 'in:_blank,_self'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
        ]);

        $data['target'] = $data['target'] ?: null;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
