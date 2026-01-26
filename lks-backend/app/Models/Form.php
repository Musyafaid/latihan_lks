<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'limit_one_response',
        'creator_id'
    ];

    // Form dimiliki oleh user
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    // Form punya banyak question
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    // Form punya banyak response
    public function responses()
    {
        return $this->hasMany(Response::class);
    }
}
