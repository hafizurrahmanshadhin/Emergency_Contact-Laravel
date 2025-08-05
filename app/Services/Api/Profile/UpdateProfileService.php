<?php

namespace App\Services\Api\Profile;

use App\Helpers\Helper;
use App\Http\Resources\Api\Profile\UpdateProfileResource;
use Exception;

class UpdateProfileService {
    public function handle($request, $user): UpdateProfileResource {
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $uploadedAvatar = $request->file('avatar');
            $avatarPath     = Helper::fileUpload($uploadedAvatar, 'avatars', $user->name);

            if (!$avatarPath) {
                // throw new Exception('Avatar upload failed.');
                throw new Exception('Uploaden van avatar mislukt.');
            }

            if ($user->getRawOriginal('avatar')) {
                Helper::fileDelete($user->getRawOriginal('avatar'));
            }
            $data['avatar'] = $avatarPath;
        }

        $user->update($data);

        return new UpdateProfileResource($user);
    }
}
