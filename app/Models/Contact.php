<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Contact extends Model {
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'id',
        'user_id',
        'name',
        'phone_number',
        'avatar',
        'status',
    ];

    protected $casts = [
        'id'           => 'integer',
        'user_id'      => 'integer',
        'name'         => 'string',
        'phone_number' => 'string',
        'avatar'       => 'string',
        'status'       => 'string',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
        'deleted_at'   => 'datetime',
    ];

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

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
