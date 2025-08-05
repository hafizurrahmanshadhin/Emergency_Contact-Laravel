<?php

namespace App\Models;

use App\Models\Contact;
use App\Models\FirebaseToken;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject {
    use HasFactory, Notifiable, SoftDeletes, HasApiTokens;

    protected $fillable = [
        'id',
        'name',
        'phone_number',
        'date_of_birth',
        'gender',
        'user_name',
        'email',
        'email_verified_at',
        'password',
        'address',
        'avatar',
        'cover_photo',
        'otp_verified_at',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array {
        return [
            'id'                => 'integer',
            'name'              => 'string',
            'phone_number'      => 'string',
            'date_of_birth'     => 'date',
            'gender'            => 'string',
            'user_name'         => 'string',
            'email'             => 'string',
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'address'           => 'string',
            'avatar'            => 'string',
            'cover_photo'       => 'string',
            'otp_verified_at'   => 'datetime',
            'role'              => 'string',
            'status'            => 'string',
            'created_at'        => 'datetime',
            'updated_at'        => 'datetime',
            'deleted_at'        => 'datetime',
        ];
    }

    public function getJWTIdentifier() {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array {
        return [];
    }

    public function getAvatarAttribute($value): string {
        if ($value) {
            if (strpos($value, 'http://') === 0 || strpos($value, 'https://') === 0) {
                return $value;
            } else {
                return asset($value);
            }
        } else {
            return asset('backend/images/users/user-dummy-img.jpg');
        }
    }

    public function contacts(): HasMany {
        return $this->hasMany(Contact::class);
    }

    public function firebaseTokens(): HasMany {
        return $this->hasMany(FirebaseToken::class);
    }
}
