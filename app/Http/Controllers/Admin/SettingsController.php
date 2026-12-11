<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MediaService;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(string $group): View
    {
        $definition = config('wedo.settings.'.$group);

        abort_unless($definition, 404);

        return view('admin.settings', [
            'group' => $group,
            'definition' => $definition,
            'values' => app(Settings::class)->group($group),
        ]);
    }

    public function update(Request $request, string $group, Settings $settings, MediaService $media): RedirectResponse
    {
        $definition = config('wedo.settings.'.$group);

        abort_unless($definition, 404);

        $values = [];
        $inputs = (array) $request->input('settings', []);
        $uploads = $request->file('uploads', []);

        foreach ($definition['fields'] as $field) {
            $key = $field['key'];
            $type = $field['type'] ?? 'text';

            if ($type === 'toggle') {
                $values[$key] = filter_var($inputs[$key] ?? false, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';

                continue;
            }

            $upload = $uploads[$key] ?? null;

            if ($upload instanceof \Illuminate\Http\UploadedFile) {
                $request->validate(['uploads.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,webp,gif,svg,avif']]);
                $values[$key] = $media->store($upload, $request->user()->id)->path;

                continue;
            }

            $input = $inputs[$key] ?? null;

            if ($type === 'number') {
                $values[$key] = (string) max(0, (int) $input);

                continue;
            }

            $values[$key] = is_string($input) ? $input : '';
        }

        $settings->setMany($values, $group);

        return back()->with('status', 'Settings saved.');
    }
}
