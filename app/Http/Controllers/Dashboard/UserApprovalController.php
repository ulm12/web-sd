<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class UserApprovalController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('dashboard/UserApprovals', [
            'users' => User::query()
                ->whereNull('email_verified_at')
                ->latest()
                ->get(['id', 'name', 'email', 'created_at']),
        ]);
    }

    public function approve(User $user): RedirectResponse
    {
        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        return to_route('dashboard.user-approvals.index')
            ->with('success', "Akun {$user->name} telah disetujui.");
    }
}
