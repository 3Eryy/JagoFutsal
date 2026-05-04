<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable, HasUuids;

    protected $table = 'tb_users';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'email',
        'phone',
        'role',
        'password_hash',
    ];

    protected $hidden = [
        'password_hash',
    ];

    // Laravel perlu tau password field yang mana
    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}
