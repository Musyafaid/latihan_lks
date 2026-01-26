<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    protected $fillable = [
        'form_id',
        'user_id'
    ];

    // Response milik satu form
    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    // Response milik satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Response punya banyak answer
    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
