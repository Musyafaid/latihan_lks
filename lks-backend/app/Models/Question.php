<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'form_id',
        'name',
        'choice_type',
        'choices',
        'is_required'
    ];

    protected $casts = [
        'choices' => 'array',
        'is_required' => 'boolean'
    ];

    // Question milik satu form
    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    // Question punya banyak jawaban
    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
