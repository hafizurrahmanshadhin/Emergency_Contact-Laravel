<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder {
    public function run(): void {
        DB::table('contacts')->insert([
            [
                'id'           => 1,
                'user_id'      => 2,
                'name'         => 'Hafizur Rahman Shadhin',
                'phone_number' => '+8801719922812',
                'avatar'       => 'backend/images/users/user-dummy-img.jpg',
                'status'       => 'active',
                'created_at'   => Carbon::create('2025-03-25 02:04:19'),
                'updated_at'   => Carbon::create('2025-03-25 02:04:19'),
            ],
            [
                'id'           => 2,
                'user_id'      => 2,
                'name'         => 'Michael',
                'phone_number' => '+880597636728',
                'avatar'       => 'backend/images/users/user-dummy-img.jpg',
                'status'       => 'active',
                'created_at'   => Carbon::create('2025-03-25 02:04:26'),
                'updated_at'   => Carbon::create('2025-03-25 02:04:26'),
            ],
            [
                'id'           => 3,
                'user_id'      => 2,
                'name'         => 'Daniel',
                'phone_number' => '+880939912570',
                'avatar'       => 'backend/images/users/user-dummy-img.jpg',
                'status'       => 'active',
                'created_at'   => Carbon::create('2025-03-25 02:04:27'),
                'updated_at'   => Carbon::create('2025-03-25 02:04:27'),
            ],
            [
                'id'           => 4,
                'user_id'      => 3,
                'name'         => 'user',
                'phone_number' => '1234567890',
                'avatar'       => 'backend/images/users/user-dummy-img.jpg',
                'status'       => 'active',
                'created_at'   => Carbon::create('2025-03-25 02:05:22'),
                'updated_at'   => Carbon::create('2025-03-25 02:05:22'),
            ],
            [
                'id'           => 5,
                'user_id'      => 3,
                'name'         => 'Jessica',
                'phone_number' => '+880157032925',
                'avatar'       => 'backend/images/users/user-dummy-img.jpg',
                'status'       => 'active',
                'created_at'   => Carbon::create('2025-03-25 02:05:26'),
                'updated_at'   => Carbon::create('2025-03-25 02:05:26'),
            ],
        ]);
    }
}
