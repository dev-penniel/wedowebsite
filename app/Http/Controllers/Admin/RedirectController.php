<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class RedirectController extends Controller
{
    public function index(): View
    {
        return view('admin.redirects', [
            'redirects' => Redirect::orderByDesc('hits')->orderBy('from_path')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['from_path'] = $this->normalise($data['from_path']);

        Redirect::create($data);
        $this->flush();

        return back()->with('status', 'Redirect added.');
    }

    public function update(Request $request, Redirect $redirect): RedirectResponse
    {
        $data = $this->validated($request, $redirect);
        $data['from_path'] = $this->normalise($data['from_path']);

        $redirect->update($data);
        $this->flush();

        return back()->with('status', 'Redirect updated.');
    }

    public function destroy(Redirect $redirect): RedirectResponse
    {
        $redirect->delete();
        $this->flush();

        return back()->with('status', 'Redirect deleted.');
    }

    protected function validated(Request $request, ?Redirect $redirect = null): array
    {
        $data = $request->validate([
            'from_path' => ['required', 'string', 'max:2048'],
            'to_path' => ['required', 'string', 'max:2048'],
            'status_code' => ['required', 'integer', 'in:301,302,307,308'],
            'is_active' => ['boolean'],
        ]);

        $data['status_code'] = (int) $data['status_code'];
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    protected function normalise(string $path): string
    {
        return '/'.ltrim(trim($path), '/');
    }

    protected function flush(): void
    {
        Cache::forget('wedo.redirects');
    }
}
