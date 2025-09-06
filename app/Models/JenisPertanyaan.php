<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPertanyaan extends Model
{
    protected $table = 'jenis_pertanyaan';

    protected $fillable = ['jenis_pertanyaan', 'desk'];

    public function questions()
    {
        return $this->hasMany(Question::class, 'jenis_pertanyaan_id');
    }
}
