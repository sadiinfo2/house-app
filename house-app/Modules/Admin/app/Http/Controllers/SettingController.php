<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Admin\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(Request $request): View
    {
        $account = $request->user()->account()->with('plan')->first();

        // Stand-in for the real flat count once tenant data models exist.
        $flatsUsed = $account ? 4 : 0;

        return view('admin::settings.edit', compact('account', 'flatsUsed'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:60'],
            'hero_eyebrow' => ['nullable', 'string', 'max:120'],
            'hero_heading' => ['required', 'string', 'max:220'],
            'hero_subheading' => ['required', 'string', 'max:500'],
            'hero_cta_primary' => ['required', 'string', 'max:60'],
            'hero_cta_secondary' => ['nullable', 'string', 'max:60'],
            'hero_trust' => ['nullable', 'string', 'max:220'],
            'slider_interval' => ['required', 'integer', 'min:2000', 'max:20000'],
            'contact_email' => ['nullable', 'email', 'max:120'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_address' => ['nullable', 'string', 'max:120'],
            'footer_note' => ['nullable', 'string', 'max:160'],
        ]);

        // nullable fields are absent from $validated when not submitted
        $data = array_merge(array_fill_keys([
            'hero_eyebrow', 'hero_cta_secondary', 'hero_trust',
            'contact_email', 'contact_phone', 'contact_address', 'footer_note',
        ], null), $validated);

        Setting::put([
            'site.name' => $data['site_name'],
            'hero.eyebrow' => $data['hero_eyebrow'],
            'hero.heading' => $data['hero_heading'],
            'hero.subheading' => $data['hero_subheading'],
            'hero.cta_primary_label' => $data['hero_cta_primary'],
            'hero.cta_secondary_label' => $data['hero_cta_secondary'],
            'hero.trust_text' => $data['hero_trust'],
            'slider.enabled' => $request->boolean('slider_enabled') ? '1' : '0',
            'slider.autoplay' => $request->boolean('slider_autoplay') ? '1' : '0',
            'slider.interval' => (string) $data['slider_interval'],
            'contact.email' => $data['contact_email'],
            'contact.phone' => $data['contact_phone'],
            'contact.address' => $data['contact_address'],
            'footer.note' => $data['footer_note'],
        ]);

        return back()->with('status', 'সেটিংস সংরক্ষিত হয়েছে।');
    }
}
