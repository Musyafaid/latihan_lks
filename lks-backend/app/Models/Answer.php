<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $fillable = [
        'response_id',
        'question_id',
        'value'
    ];

    // Answer milik response
    public function response()
    {
        return $this->belongsTo(Response::class);
    }

    // Answer milik question
    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
