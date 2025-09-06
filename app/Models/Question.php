<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['question_text', 'jenis', 'type', 'jenis_pertanyaan_id'];

    public function kuisioners()
    {
        return $this->hasMany(Kuisioner::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class);
    }

    public function jenisPertanyaan()
    {
        return $this->belongsTo(JenisPertanyaan::class, 'jenis_pertanyaan_id');
    }
}
