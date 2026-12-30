<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\ContactMessage;
use App\Models\Facility;
use App\Models\HomeSetting;
use App\Models\News;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'achievements' => Achievement::count(),
                'facilities' => Facility::count(),
                'news' => News::count(),
                'unreadMessages' => ContactMessage::where('is_read', false)->count(),
                'pendingUsers' => User::whereNull('email_verified_at')->count(),
            ],
            'schoolName' => HomeSetting::current()->school_name,
            'recentNews' => News::query()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get(['id', 'title', 'category', 'is_published', 'published_at']),
            'recentMessages' => ContactMessage::query()
                ->latest()
                ->limit(5)
                ->get(['id', 'name', 'subject', 'is_read', 'created_at']),
        ]);
    }
}
