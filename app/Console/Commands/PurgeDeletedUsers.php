<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class PurgeDeletedUsers extends Command {
    protected $signature   = 'users:purge';
    protected $description = 'Permanently delete users and their related data soft-deleted over 30 days ago';

    public function handle() {
        $cutoff = Carbon::now()->subDays(30);
        $users  = User::onlyTrashed()->where('deleted_at', '<=', $cutoff)->get();

        $purgedCount = 0;
        foreach ($users as $user) {
            // Delete user avatar & cover photo files (raw values!)
            $rawAvatar = $user->getRawOriginal('avatar');
            $rawCover  = $user->getRawOriginal('cover_photo');

            if ($rawAvatar) {
                Helper::fileDelete(public_path($rawAvatar));
            }
            if ($rawCover) {
                Helper::fileDelete(public_path($rawCover));
            }

            // Permanently delete all their contacts and contact avatars
            $contacts = $user->contacts()->withTrashed()->get();
            foreach ($contacts as $contact) {
                $rawContactAvatar = $contact->getRawOriginal('avatar');
                if ($rawContactAvatar) {
                    Helper::fileDelete(public_path($rawContactAvatar));
                }
            }
            $user->contacts()->withTrashed()->forceDelete();

            // Permanently delete their Firebase tokens
            $user->firebaseTokens()->withTrashed()->forceDelete();

            // Finally, permanently delete the user record
            $user->forceDelete();

            $purgedCount++;
        }

        $this->info("Purged {$purgedCount} users (and their files, contacts & tokens) trashed before {$cutoff}.");
        return 0;
    }
}
