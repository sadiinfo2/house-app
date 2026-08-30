<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Admin\Models\Slide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SlideController extends Controller
{
    public function index(): View
    {
        return view('admin::slides.index', [
            'slides' => Slide::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin::slides.form', [
            'slide' => new Slide(['is_active' => true, 'position' => (int) Slide::max('position') + 1]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $slide = new Slide();
        $slide->fill($this->validated($request, $slide));
        $slide->save();

        return redirect()->route('admin.slides.index')->with('status', 'নতুন স্লাইড যোগ হয়েছে।');
    }

    public function edit(Slide $slide): View
    {
        return view('admin::slides.form', ['slide' => $slide, 'mode' => 'edit']);
    }

    public function update(Request $request, Slide $slide): RedirectResponse
    {
        $slide->fill($this->validated($request, $slide));
        $slide->save();

        return redirect()->route('admin.slides.index')->with('status', 'স্লাইড আপডেট হয়েছে।');
    }

    public function destroy(Slide $slide): RedirectResponse
    {
        if ($slide->image_path) {
            Storage::disk('public')->delete($slide->image_path);
        }

        $slide->delete();

        return back()->with('status', 'স্লাইড মুছে ফেলা হয়েছে।');
    }

    public function toggle(Slide $slide): RedirectResponse
    {
        $slide->update(['is_active' => ! $slide->is_active]);

        return back()->with('status', $slide->is_active ? 'স্লাইড চালু হয়েছে।' : 'স্লাইড বন্ধ হয়েছে।');
    }

    public function move(Slide $slide, string $dir): RedirectResponse
    {
        $ordered = Slide::query()->ordered()->get();
        $index = $ordered->search(fn (Slide $s) => $s->is($slide));
        $neighbour = $dir === 'up' ? $ordered->get($index - 1) : $ordered->get($index + 1);

        if ($neighbour) {
            $a = $slide->position;
            $b = $neighbour->position;

            if ($a === $b) {
                $b = $a + ($dir === 'up' ? -1 : 1);
            }

            $slide->update(['position' => $b]);
            $neighbour->update(['position' => $a]);
        }

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, Slide $slide): array
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:120'],
            'body' => ['nullable', 'string', 'max:600'],
            'bullets' => ['nullable', 'string', 'max:1000'],
            'cta_label' => ['nullable', 'string', 'max:40'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'stamp_text' => ['nullable', 'string', 'max:80'],
            'position' => ['nullable', 'integer', 'min:0', 'max:999'],
            'image' => ['nullable', 'image', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        $data['show_stamp'] = $request->boolean('show_stamp');
        $data['is_active'] = $request->boolean('is_active');
        $data['position'] = $data['position'] ?? ((int) Slide::max('position') + 1);

        if ($request->boolean('remove_image') && $slide->image_path) {
            Storage::disk('public')->delete($slide->image_path);
            $data['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            if ($slide->image_path) {
                Storage::disk('public')->delete($slide->image_path);
            }
            $data['image_path'] = $request->file('image')->store('slides', 'public');
        }

        unset($data['image'], $data['remove_image']);

        return $data;
    }
}
