<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class NewsController extends Controller
{
    use HandlesImageUpload;

    public function index(): Response
    {
        return Inertia::render('dashboard/News', [
            'news' => News::query()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['slug'] = $this->generateUniqueSlug($validated['title']);
        $validated['image_path'] = $this->replaceImage($request, 'image', 'landing/news');
        $validated['published_at'] = $validated['published_at'] ?? now();
        unset($validated['image'], $validated['remove_image']);

        News::create($validated);

        return back()->with('success', 'Berita berhasil diterbitkan.');
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        if ($news->title !== $validated['title']) {
            $validated['slug'] = $this->generateUniqueSlug($validated['title'], $news->id);
        }
        $validated['image_path'] = $this->replaceImage(
            $request,
            'image',
            'landing/news',
            $news->image_path,
            $request->boolean('remove_image'),
        );
        unset($validated['image'], $validated['remove_image']);

        $news->update($validated);

        return back()->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->deleteStoredImage($news->image_path);
        $news->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:220'],
            'category' => ['required', 'string', 'max:60'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string', 'max:20000'],
            'author_name' => ['required', 'string', 'max:100'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['boolean'],
            'image' => ['nullable', 'image', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
        ]);
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'berita';
        $slug = $base;
        $counter = 1;

        while (
            News::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
