<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AchievementController extends Controller
{
    use HandlesImageUpload;

    public function index(): Response
    {
        return Inertia::render('dashboard/Achievements', [
            'achievements' => Achievement::query()
                ->orderBy('sort_order')
                ->orderByDesc('year')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['image_path'] = $this->replaceImage($request, 'image', 'landing/achievements');
        unset($validated['image'], $validated['remove_image']);

        Achievement::create($validated);

        return back()->with('success', 'Data prestasi berhasil ditambahkan.');
    }

    public function update(Request $request, Achievement $achievement): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['image_path'] = $this->replaceImage(
            $request,
            'image',
            'landing/achievements',
            $achievement->image_path,
            $request->boolean('remove_image'),
        );
        unset($validated['image'], $validated['remove_image']);

        $achievement->update($validated);

        return back()->with('success', 'Data prestasi berhasil diperbarui.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $this->deleteStoredImage($achievement->image_path);
        $achievement->delete();

        return back()->with('success', 'Data prestasi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:60'],
            'level' => ['required', 'string', 'max:60'],
            'year' => ['required', 'string', 'max:10'],
            'student_name' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_featured' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
        ]);
    }
}
