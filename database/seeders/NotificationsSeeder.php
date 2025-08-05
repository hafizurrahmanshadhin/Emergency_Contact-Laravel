<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationsSeeder extends Seeder {
    public function run(): void {
        DB::table('notifications')->insert([
            [
                'id'              => 'c4499aee-e712-4b39-a80f-c836522822a9',
                'type'            => 'App\\Notifications\\EmergencyNotification',
                'notifiable_type' => 'App\\Models\\User',
                'notifiable_id'   => 3,
                'data'            => json_encode([
                    'sender_name'   => 'user',
                    'sender_phone'  => '1234567890',
                    'sender_avatar' => 'backend/images/users/user-dummy-img.jpg',
                    'latitude'      => 23.810331,
                    'longitude'     => 90.412521,
                    'address'       => 'Dhaka',
                    'message'       => 'Emergency! user is in trouble. Their current location is Dhaka',
                ]),
                'read_at'         => null,
                'created_at'      => Carbon::parse('2025-03-25 02:05:53'),
                'updated_at'      => Carbon::parse('2025-03-25 02:05:53'),
            ],
        ]);
    }
}
