<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    public function run(): void {
        DB::table('users')->insert([
            [
                'id'                => 1,
                'name'              => 'admin',
                'phone_number'      => '0123456789',
                'date_of_birth'     => '1998-01-01',
                'gender'            => 'male',
                'user_name'         => 'admin',
                'email'             => 'admin@admin.com',
                'email_verified_at' => Carbon::now(),
                'password'          => Hash::make('12345678'),
                'address'           => 'Dhaka, Bangladesh',
                'role'              => 'admin',
                'status'            => 'active',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'id'                => 2,
                'name'              => 'user',
                'phone_number'      => '1234567890',
                'date_of_birth'     => '1998-01-01',
                'gender'            => 'male',
                'user_name'         => 'user',
                'email'             => 'user@user.com',
                'email_verified_at' => Carbon::now(),
                'password'          => Hash::make('12345678'),
                'address'           => 'Bangladesh',
                'role'              => 'user',
                'status'            => 'active',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'id'                => 3,
                'name'              => 'Hafizur Rahman Shadhin',
                'phone_number'      => '+8801719922812',
                'date_of_birth'     => '2000-03-28',
                'gender'            => 'male',
                'user_name'         => 'shadhin666',
                'email'             => 'shadhin666@gmail.com',
                'email_verified_at' => Carbon::now(),
                'password'          => Hash::make('12345678'),
                'address'           => 'Mohammadpur, Dhaka, Bangladesh',
                'role'              => 'admin',
                'status'            => 'active',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ]);
    }
}
