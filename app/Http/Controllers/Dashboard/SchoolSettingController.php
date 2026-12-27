<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\SchoolSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SchoolSettingController extends Controller
{
    use HandlesImageUpload;

    public function edit(): Response
    {
        return Inertia::render('dashboard/LandingSettings', [
            'settings' => SchoolSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = SchoolSetting::current();

        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string', 'max:150'],
            'hero_title' => ['required', 'string', 'max:200'],
            'hero_cta_text' => ['required', 'string', 'max:80'],
            'hero_cta_link' => ['required', 'string', 'max:255'],
            'hero_pillars' => ['required', 'array', 'size:4'],
            'hero_pillars.*.title' => ['required', 'string', 'max:60'],
            'hero_pillars.*.description' => ['required', 'string', 'max:255'],
            'principal_name' => ['required', 'string', 'max:150'],
            'principal_title' => ['required', 'string', 'max:150'],
            'principal_message' => ['nullable', 'string', 'max:5000'],
            'history' => ['nullable', 'string', 'max:10000'],
            'vision' => ['nullable', 'string', 'max:2000'],
            'mission' => ['nullable', 'string', 'max:5000'],
            'npsn' => ['nullable', 'string', 'max:30'],
            'accreditation' => ['nullable', 'string', 'max:20'],
            'student_count' => ['required', 'integer', 'min:0'],
            'teacher_count' => ['required', 'integer', 'min:0'],
            'study_group_count' => ['required', 'integer', 'min:0'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'operating_hours' => ['nullable', 'string', 'max:120'],
            'map_embed_url' => ['nullable', 'string', 'max:2000'],
            'facebook_url' => ['nullable', 'string', 'max:255'],
            'instagram_url' => ['nullable', 'string', 'max:255'],
            'youtube_url' => ['nullable', 'string', 'max:255'],
            'footer_description' => ['nullable', 'string', 'max:500'],
            'logo' => ['nullable', 'image', 'max:4096'],
            'hero_image' => ['nullable', 'image', 'max:6144'],
            'principal_photo' => ['nullable', 'image', 'max:4096'],
            'profile_image' => ['nullable', 'image', 'max:6144'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'remove_principal_photo' => ['nullable', 'boolean'],
            'remove_profile_image' => ['nullable', 'boolean'],
        ]);

        $settings->fill(collect($validated)->except([
            'logo',
            'hero_image',
            'principal_photo',
            'profile_image',
            'remove_logo',
            'remove_hero_image',
            'remove_principal_photo',
            'remove_profile_image',
        ])->toArray());

        $settings->logo_path = $this->replaceImage(
            $request,
            'logo',
            'landing/logo',
            $settings->logo_path,
            $request->boolean('remove_logo'),
        );
        $settings->hero_image_path = $this->replaceImage(
            $request,
            'hero_image',
            'landing/hero',
            $settings->hero_image_path,
            $request->boolean('remove_hero_image'),
        );
        $settings->principal_photo_path = $this->replaceImage(
            $request,
            'principal_photo',
            'landing/principal',
            $settings->principal_photo_path,
            $request->boolean('remove_principal_photo'),
        );
        $settings->profile_image_path = $this->replaceImage(
            $request,
            'profile_image',
            'landing/profile',
            $settings->profile_image_path,
            $request->boolean('remove_profile_image'),
        );

        $settings->save();

        return back()->with('success', 'Pengaturan beranda, profil, kontak & peta berhasil diperbarui.');
    }
}
