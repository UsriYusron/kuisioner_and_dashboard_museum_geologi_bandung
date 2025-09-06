<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $fillable = ['kuisioner_id', 'question_id', 'option_id', 'answer_text'];


    public function kuisioner()
    {
        return $this->belongsTo(Kuisioner::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function option()
    {
        return $this->belongsTo(QuestionOption::class, 'option_id');
    }
}
