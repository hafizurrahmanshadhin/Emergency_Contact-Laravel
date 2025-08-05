<?php

namespace App\Services\Api\Auth;

use App\Helpers\Helper;
use App\Models\User;
use Exception;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class RegisterService {
    /**
     * Handle the registration process.
     */
    public function register(array $data): array {
        $existingUser = User::where('email', $data['email'])->exists();
        if ($existingUser) {
            // throw new Exception('The email has already been taken.');
            throw new Exception('Het e-mailadres is al in gebruik.');
        }

        $avatarPath = Helper::fileUpload($data['avatar'], 'avatars', $data['name']);
        if (!$avatarPath) {
            // throw new Exception('Avatar upload failed.');
            throw new Exception('Uploaden van avatar mislukt.');
        }

        try {
            $user = User::create([
                'name'          => $data['name'],
                'phone_number'  => $data['phone_number'],
                'date_of_birth' => $data['date_of_birth'],
                'gender'        => $data['gender'],
                'user_name'     => $data['user_name'],
                'email'         => $data['email'],
                'password'      => bcrypt($data['password']),
                'avatar'        => $avatarPath,
            ]);
        } catch (Exception $e) {
            // throw new Exception('User registration failed: ' . $e->getMessage());
            throw new Exception('Gebruikersregistratie mislukt: ' . $e->getMessage());
        }

        try {
            $token = JWTAuth::attempt(['email' => $data['email'], 'password' => $data['password']]);
            if (!$token) {
                // throw new Exception('Authentication failed.');
                throw new Exception('Authenticatie mislukt.');
            }
        } catch (JWTException $e) {
            // throw new Exception('Could not create token: ' . $e->getMessage());
            throw new Exception('Kan token niet aanmaken: ' . $e->getMessage());
        }

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }
}
