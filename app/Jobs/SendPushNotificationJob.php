<?php

namespace App\Jobs;

use App\Models\FirebaseToken;
use App\Models\User;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;

class SendPushNotificationJob implements ShouldQueue {
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $userId;
    protected array $notificationData;
    protected string $emergencyId;
    protected int $attemptCount;

    /**
     * Create a new job instance.
     *
     * @param int $userId
     * @param array $notificationData
     * @param string $emergencyId
     * @param int $attemptCount
     */
    public function __construct(int $userId, array $notificationData, string $emergencyId, int $attemptCount = 1) {
        $this->userId           = $userId;
        $this->notificationData = $notificationData;
        $this->emergencyId      = $emergencyId;
        $this->attemptCount     = $attemptCount;
    }

    /**
     * Execute the job.
     */
    public function handle(): void {
        // Retrieve the receiver.
        $user = User::find($this->userId);
        if (!$user) {
            Log::warning("User ID $this->userId not found. Stopping push notifications.");
            return;
        }

        // Check if the user has an unread emergency notification for this event.
        $unread = $user->unreadNotifications()
            ->where('data->emergency_id', $this->emergencyId)
            ->exists();

        if (!$unread) {
            Log::info("User ID $this->userId has read the emergency notification. Halting further push notifications.");
            return;
        }

        try {
            Log::info("Sending push notification attempt $this->attemptCount to user ID: $this->userId");

            // Initialize Firebase messaging.
            $factory   = (new Factory)->withServiceAccount(storage_path('app/sadreemateen-606c3-firebase-adminsdk-fbsvc-6e5f3f76ad.json'));
            $messaging = $factory->createMessaging();

            // Retrieve Firebase tokens for the user.
            $tokens = FirebaseToken::where('user_id', $this->userId)->pluck('token')->toArray();

            if (empty($tokens)) {
                Log::warning("No Firebase tokens found for user ID: $this->userId. Skipping push notification attempt $this->attemptCount.");
                return;
            }

            // Create the push notification payload.
            $firebaseNotification = FirebaseNotification::create(
                $this->notificationData['title'],
                $this->notificationData['body']
            );
            $message = CloudMessage::new ()->withNotification($firebaseNotification);

            // Send the multicast push notification.
            $response = $messaging->sendMulticast($message, $tokens);
            Log::info("Push notification attempt $this->attemptCount sent to user ID: $this->userId", [
                'successCount' => $response->successes()->count(),
                'failureCount' => $response->failures()->count(),
            ]);
        } catch (Exception $e) {
            Log::error("Failed push notification for user ID: $this->userId on attempt $this->attemptCount. Error: " . $e->getMessage());
        }

        // If the maximum number of attempts (10) has not been reached, dispatch the next attempt after a 20-second delay.
        if ($this->attemptCount < 10) {
            self::dispatch($this->userId, $this->notificationData, $this->emergencyId, $this->attemptCount + 1)
                ->delay(now()->addSeconds(20));
            Log::info("Scheduled push notification attempt " . ($this->attemptCount + 1) . " for user ID: $this->userId after 20 seconds.");
        } else {
            Log::info("Maximum push notification attempts reached for user ID: $this->userId. Stopping further attempts.");
        }
    }
}
