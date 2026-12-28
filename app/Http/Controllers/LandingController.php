<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\ContactMessage;
use App\Models\Facility;
use App\Models\News;
use App\Support\LandingSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LandingController extends Controller
{
    public function beranda(): Response
    {
        return Inertia::render('landing-page/Beranda', [
            'settings' => LandingSettings::current(),
            'achievements' => Achievement::query()
                ->orderByDesc('is_featured')
                ->orderBy('sort_order')
                ->orderByDesc('year')
                ->limit(4)
                ->get(),
            'facilities' => Facility::query()
                ->orderByDesc('is_featured')
                ->orderBy('sort_order')
                ->limit(4)
                ->get(),
            'latestNews' => News::query()
                ->where('is_published', true)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(3)
                ->get(),
        ]);
    }

    public function profil(): Response
    {
        return Inertia::render('landing-page/Profil', [
            'settings' => LandingSettings::current(),
        ]);
    }

    public function prestasi(): Response
    {
        return Inertia::render('landing-page/Prestasi', [
            'settings' => LandingSettings::current(),
            'achievements' => Achievement::query()
                ->orderBy('sort_order')
                ->orderByDesc('year')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function fasilitas(): Response
    {
        return Inertia::render('landing-page/Fasilitas', [
            'settings' => LandingSettings::current(),
            'facilities' => Facility::query()
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function berita(): Response
    {
        return Inertia::render('landing-page/Berita', [
            'settings' => LandingSettings::current(),
            'news' => News::query()
                ->where('is_published', true)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function beritaDetail(News $news): Response
    {
        abort_unless($news->is_published, 404);

        return Inertia::render('landing-page/BeritaDetail', [
            'settings' => LandingSettings::current(),
            'article' => $news,
            'relatedNews' => News::query()
                ->where('is_published', true)
                ->where('id', '!=', $news->id)
                ->orderByDesc('published_at')
                ->limit(3)
                ->get(),
        ]);
    }

    public function kontak(): Response
    {
        return Inertia::render('landing-page/Kontak', [
            'settings' => LandingSettings::current(),
        ]);
    }

    public function kirimPesan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Pesan Anda berhasil dikirim. Terima kasih telah menghubungi SDN 138/1 Jangga Baru.');
    }
}
