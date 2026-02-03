<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'username',
        'nis',
        'password',
        'kelas',
        'role'
    ];
    protected $hidden = ['password'];

    public function aspirasi() {
    return $this->hasMany(Aspirasi::class);
}

}
