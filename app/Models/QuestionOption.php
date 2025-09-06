<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionOption extends Model
{
    use HasFactory;

    // tambahkan question_id ke fillable
    protected $fillable = [
        'question_id',
        'option_text',
        'option_value'
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}

