<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kota extends Model
{
    protected $table = 'kotas';

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class);
    }
}
