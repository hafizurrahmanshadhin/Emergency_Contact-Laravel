<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FirebaseTokenSeeder extends Seeder {
    public function run(): void {
        DB::table('firebase_tokens')->insert([
            [
                'id'         => 1,
                'user_id'    => 2,
                'token'      => 'ed3NcSucQ9-pIrImnwt7ux:APA91bGnFM9Mm1jVg3kzP7iWVs0ufETiPEfKYfuWOUGJ4-SPlImm-6qSDy_I0P6ZMwZpSuTVJFlwVbwWdiBGiR6WjQnMdD3kiURuhhVXinAQVjj3kSLNUl4',
                'device_id'  => 'AE3A.240806.036',
                'status'     => 'active',
                'created_at' => '2025-03-25 02:03:46',
                'updated_at' => '2025-03-25 02:03:46',
                'deleted_at' => null,
            ],
            [
                'id'         => 2,
                'user_id'    => 3,
                'token'      => 'ed3NcSucQ9-pIrImnwt7ux:APA91bGnFM9Mm1jVg3kzP7iWVs0ufETiPEfKYfuWOUGJ4-SPlImm-6qSDy_I0P6ZMwZpSuTVJFlwVbwWdiBGiR6WjQnMdD3kiURuhhVXinAQVjj3kSLNUl4',
                'device_id'  => 'AE3A.240806.036',
                'status'     => 'active',
                'created_at' => '2025-03-25 02:04:52',
                'updated_at' => '2025-03-25 02:04:52',
                'deleted_at' => null,
            ],
        ]);
    }
}
