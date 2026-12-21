<?php

namespace App\Actions\User;

use App\Data\UserProfileData;
use App\Models\User;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\DB;
use Throwable;

class UpdateUserProfileAction
{
    use ImageUploadTrait;

    /**
     * Update the user's name and profile. A new avatar replaces the old one, which is deleted only once the update succeeds.
     */
    public function handle(User $user, UserProfileData $data): User
    {
        $profile = $user->profile;
        $previousAvatar = $profile->avatar;
        $newAvatar = $data->avatar ? $this->uploadImage($data->avatar, 'avatars') : null;

        try {
            DB::transaction(function () use ($user, $profile, $data, $newAvatar): void {
                $user->update(['name' => $data->name]);

                $profile->update([
                    'default_currency' => $data->defaultCurrency,
                    ...($newAvatar ? ['avatar' => $newAvatar] : []),
                ]);
            });
        } catch (Throwable $e) {
            if ($newAvatar) {
                $this->deleteImage($newAvatar);
            }

            throw $e;
        }

        if ($newAvatar && $previousAvatar) {
            $this->deleteImage($previousAvatar);
        }

        return $user->load('profile');
    }
}
