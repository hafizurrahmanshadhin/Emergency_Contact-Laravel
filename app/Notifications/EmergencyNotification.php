<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class EmergencyNotification extends Notification {
    use Queueable;

    protected string $senderName;
    protected string $senderPhone;
    protected string $senderAvatar;
    protected float $lat;
    protected float $long;
    protected string $address;
    protected string $emergencyId;

    /**
     * Create a new notification instance.
     *
     * @param string $senderName
     * @param string $senderPhone
     * @param float $lat
     * @param float $long
     * @param string $address
     * @param string $emergencyId
     */
    public function __construct(string $senderName, string $senderPhone, string $senderAvatar, float $lat, float $long, string $address, string $emergencyId) {
        $this->senderName   = $senderName;
        $this->senderPhone  = $senderPhone;
        $this->senderAvatar = $senderAvatar;
        $this->lat          = $lat;
        $this->long         = $long;
        $this->address      = $address;
        $this->emergencyId  = $emergencyId;
    }

    /**
     * Get the notification’s delivery channels.
     *
     * We use the database channel.
     */
    public function via(): array {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(): array {
        return [
            'emergency_id'  => $this->emergencyId,
            'sender_name'   => $this->senderName,
            'sender_phone'  => $this->senderPhone,
            'sender_avatar' => $this->senderAvatar,
            'latitude'      => $this->lat,
            'longitude'     => $this->long,
            'address'       => $this->address,
            'message'       => "Emergency! $this->senderName is in trouble. Their current location is $this->address",
        ];
    }

    /**
     * Prepare the push notification payload.
     */
    public function toPushNotification(): array {
        return [
            'emergency_id' => $this->emergencyId,
            'title'        => 'Emergency Alert!',
            'body'         => "$this->senderName ($this->senderPhone) needs help at $this->address. Coordinates: ($this->lat, $this->long)",
        ];
    }
}
