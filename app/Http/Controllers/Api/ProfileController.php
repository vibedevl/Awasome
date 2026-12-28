<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\ProfileResource;

class ProfileController extends Controller
{
    public function show(Request $request): ProfileResource
    {
        $profile = $request->user()->profile()->firstOrCreate([]);

        return new ProfileResource($profile);
    }

    public function update(Request $request): ProfileResource
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $user = $request->user();

        if (isset($validated['name'])) {
            $user->update(['name' => $validated['name']]);
        }

        $profile = $user->profile()->firstOrCreate([]);

        $profileData = [
            'bio' => $validated['bio'] ?? $profile->bio,
            'phone' => $validated['phone'] ?? $profile->phone,
        ];

        if ($request->hasFile('avatar')) {
            $uploaded = replace_on_cloudinary(
                $request->file('avatar'),
                $profile->avatar_public_id,
                'avatars'
            );

            $profileData['avatar_url'] = $uploaded['url'];
            $profileData['avatar_public_id'] = $uploaded['public_id'];
        }

        $profile->update($profileData);

        return new ProfileResource($profile->fresh('user'));
    }
}
