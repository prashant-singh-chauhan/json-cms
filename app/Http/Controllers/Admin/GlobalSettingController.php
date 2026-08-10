<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GlobalSetting;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GlobalSettingController extends Controller
{
    public function index(): View
    {
        // [group => Collection<GlobalSetting>] for a grouped, editable screen.
        $groups = GlobalSetting::orderBy('group')->orderBy('key')->get()->groupBy('group');

        return view('admin.settings.index', ['groups' => $groups]);
    }

    /**
     * Bulk-save every payload on the screen. Keyed by setting id.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payload' => ['array'],
            'payload.*' => ['nullable', 'string', 'max:5000'],
        ]);

        foreach ($validated['payload'] ?? [] as $id => $payload) {
            // updateOrCreate isn't needed — we only ever edit existing rows here.
            GlobalSetting::whereKey($id)->update(['payload' => $payload]);
        }

        // The bulk update() above bypasses model events, so bust the cache here.
        Settings::flush();

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Settings saved.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'group' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9_]+$/'],
            'key' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9_]+$/'],
            'value_type' => ['required', 'in:string,text,image'],
            'payload' => ['nullable', 'string', 'max:5000'],
        ]);

        GlobalSetting::updateOrCreate(
            ['group' => $validated['group'], 'key' => $validated['key']],
            ['value_type' => $validated['value_type'], 'payload' => $validated['payload'] ?? null],
        );

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Setting added.');
    }

    public function destroy(GlobalSetting $setting): RedirectResponse
    {
        $setting->delete();

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Setting removed.');
    }
}
