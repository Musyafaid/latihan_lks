<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    // User membuat banyak form
    public function forms()
    {
        return $this->hasMany(Form::class, 'creator_id');
    }

    // User mengisi banyak response
    public function responses()
    {
        return $this->hasMany(Response::class);
    }
}
