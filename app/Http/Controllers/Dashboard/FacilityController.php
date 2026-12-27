<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FacilityController extends Controller
{
    use HandlesImageUpload;

    public function index(): Response
    {
        return Inertia::render('dashboard/Facilities', [
            'facilities' => Facility::query()
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['image_path'] = $this->replaceImage($request, 'image', 'landing/facilities');
        unset($validated['image'], $validated['remove_image']);

        Facility::create($validated);

        return back()->with('success', 'Data fasilitas berhasil ditambahkan.');
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['image_path'] = $this->replaceImage(
            $request,
            'image',
            'landing/facilities',
            $facility->image_path,
            $request->boolean('remove_image'),
        );
        unset($validated['image'], $validated['remove_image']);

        $facility->update($validated);

        return back()->with('success', 'Data fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deleteStoredImage($facility->image_path);
        $facility->delete();

        return back()->with('success', 'Data fasilitas berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:60'],
            'capacity' => ['nullable', 'string', 'max:80'],
            'condition' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_featured' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
        ]);
    }
}
