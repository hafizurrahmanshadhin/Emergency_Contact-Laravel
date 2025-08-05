<?php

namespace App\Http\Controllers\Api\Notification;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller {
    /**
     * Retrieve notifications for the authenticated user.
     *
     * @return JsonResponse
     */
    public function getNotifications(): JsonResponse {
        try {
            $user          = auth()->user();
            $notifications = $user->notifications()->latest()->get();

            // return Helper::jsonResponse(true, 'Notifications retrieved successfully', 200, $notifications);
            return Helper::jsonResponse(true, 'Meldingen succesvol opgehaald', 200, $notifications);
        } catch (Exception $e) {
            // return Helper::jsonResponse(false, 'An error occurred', 500, [
            //     'error' => $e->getMessage(),
            // ]);
            return Helper::jsonResponse(false, 'Er is een fout opgetreden', 500, [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Mark a specific notification as read.
     *
     * Expected parameter: notification_id
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function markAsRead(Request $request): JsonResponse {
        try {
            $request->validate([
                'notification_id' => 'required|string',
            ]);

            $user           = auth()->user();
            $notificationId = $request->input('notification_id');

            // Find the notification in the user's notifications.
            $notification = $user->notifications()->where('id', $notificationId)->first();

            if (!$notification) {
                // return Helper::jsonResponse(false, 'Notification not found', 404);
                return Helper::jsonResponse(false, 'Melding niet gevonden', 404);
            }

            // Mark the notification as read.
            $notification->markAsRead();
            Log::info("Notification ID $notificationId marked as read by user ID $user->id");

            // return Helper::jsonResponse(true, 'Notification marked as read', 200);
            return Helper::jsonResponse(true, 'Melding gemarkeerd als gelezen', 200);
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
