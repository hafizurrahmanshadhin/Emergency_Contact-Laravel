<?php

namespace App\Http\Controllers\Api\Notification;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Jobs\SendPushNotificationJob;
use App\Models\User;
use App\Notifications\EmergencyNotification;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class EmergencyController extends Controller {
    /**
     * Handle the emergency button press.
     * Send emergency notifications to all contacts of the authenticated user.
     *
     * Expected request parameters: lat, long, address
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function sendEmergency(Request $request): JsonResponse {
        try {
            $request->validate([
                'lat'     => 'required',
                'long'    => 'required',
                'address' => 'required|string',
            ]);

            // Get the current authenticated user (sender).
            $sender       = auth()->user();
            $senderName   = $sender->name;
            $senderPhone  = $sender->phone_number;
            $senderAvatar = $sender->avatar;
            $lat          = $request->input('lat');
            $long         = $request->input('long');
            $address      = $request->input('address');

            Log::info("Emergency triggered by user ID: $sender->id.");

            // Generate a unique emergency ID for this event.
            $emergencyId = uniqid('emergency_', true);

            // Get contacts saved by the sender.
            $contacts = $sender->contacts;

            foreach ($contacts as $contact) {
                $receiver = User::where('phone_number', $contact->phone_number)->first();
                if ($receiver) {
                    Log::info("Sending emergency notification to contact: $receiver->id ($receiver->phone_number)");

                    // Create the emergency notification including the emergency ID.
                    $notification = new EmergencyNotification($senderName, $senderPhone, $senderAvatar, $lat, $long, $address, $emergencyId);

                    // Send the database notification.
                    Notification::send($receiver, $notification);

                    // Dispatch the first push notification job immediately.
                    $notificationData = $notification->toPushNotification();
                    SendPushNotificationJob::dispatch($receiver->id, $notificationData, $emergencyId, 1);
                } else {
                    Log::warning("Phone number $contact->phone_number is not a registered user");
                }
            }

            // return Helper::jsonResponse(true, 'Emergency notifications initiated successfully.', 200);
            return Helper::jsonResponse(true, 'Noodmeldingen succesvol gestart.', 200);
        } catch (Exception $e) {
            // return Helper::jsonResponse(false, 'An error occurred', 500, [
            //     'error' => $e->getMessage(),
            // ]);
            return Helper::jsonResponse(false, 'Er is een fout opgetreden', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
