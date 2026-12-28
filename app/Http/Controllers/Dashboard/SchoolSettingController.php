<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\ContactSetting;
use App\Models\HomeSetting;
use App\Models\ProfileSetting;
use App\Support\LandingSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SchoolSettingController extends Controller
{
    use HandlesImageUpload;

    public function edit(): Response
    {
        return Inertia::render('dashboard/LandingSettings', [
            'settings' => LandingSettings::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $homeSettings = HomeSetting::current();
        $profileSettings = ProfileSetting::current();
        $contactSettings = ContactSetting::current();

        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string', 'max:150'],
            'hero_title' => ['required', 'string', 'max:200'],
            'hero_cta_text' => ['required', 'string', 'max:80'],
            'hero_cta_link' => ['required', 'string', 'max:255'],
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
            'hero_image_files' => ['nullable', 'array'],
            'hero_image_files.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'remove_hero_images' => ['nullable', 'array'],
            'remove_hero_images.*' => [
                'integer',
                'distinct',
                Rule::exists('image_settings', 'id')->where('home_setting_id', $homeSettings->id),
            ],
            'principal_photo' => ['nullable', 'image', 'max:4096'],
            'profile_image' => ['nullable', 'image', 'max:6144'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_principal_photo' => ['nullable', 'boolean'],
            'remove_profile_image' => ['nullable', 'boolean'],
        ]);

        $homeSettings->fill(Arr::only($validated, [
            'school_name',
            'tagline',
            'hero_subtitle',
            'hero_title',
            'hero_cta_text',
            'hero_cta_link',
        ]));
        $profileSettings->fill(Arr::only($validated, [
            'principal_name',
            'principal_title',
            'principal_message',
            'history',
            'vision',
            'mission',
            'npsn',
            'accreditation',
            'student_count',
            'teacher_count',
            'study_group_count',
        ]));
        $contactSettings->fill(Arr::only($validated, [
            'address',
            'phone',
            'email',
            'whatsapp',
            'operating_hours',
            'map_embed_url',
            'facebook_url',
            'instagram_url',
            'youtube_url',
            'footer_description',
        ]));

        $homeSettings->logo_path = $this->replaceImage(
            $request,
            'logo',
            'landing/logo',
            $homeSettings->logo_path,
            $request->boolean('remove_logo'),
        );
        $profileSettings->principal_photo_path = $this->replaceImage(
            $request,
            'principal_photo',
            'landing/principal',
            $profileSettings->principal_photo_path,
            $request->boolean('remove_principal_photo'),
        );
        $profileSettings->profile_image_path = $this->replaceImage(
            $request,
            'profile_image',
            'landing/profile',
            $profileSettings->profile_image_path,
            $request->boolean('remove_profile_image'),
        );

        $imagesToRemove = $homeSettings->images()
            ->whereIn('id', $validated['remove_hero_images'] ?? [])
            ->get();

        foreach ($imagesToRemove as $image) {
            $this->deleteStoredImage($image->hero_image_path);
        }
        $homeSettings->images()
            ->whereIn('id', $imagesToRemove->modelKeys())
            ->delete();

        $sortOrder = (int) ($homeSettings->images()->max('sort_order') ?? -1);
        foreach ($request->file('hero_image_files', []) as $uploadedImage) {
            $imagePath = $uploadedImage->store('landing/hero', 'public');

            if (! is_string($imagePath) || $imagePath === '') {
                throw new \RuntimeException('Gagal menyimpan gambar hero.');
            }

            $homeSettings->images()->create([
                'hero_image_path' => $imagePath,
                'sort_order' => ++$sortOrder,
            ]);
        }

        if (! $homeSettings->images()->whereKey($homeSettings->image_path_id)->exists()) {
            $homeSettings->image_path_id = $homeSettings->images()->value('id');
        }

        $homeSettings->save();
        $profileSettings->save();
        $contactSettings->save();

        return back()->with('success', 'Pengaturan beranda, profil, kontak & peta berhasil diperbarui.');
    }
}
