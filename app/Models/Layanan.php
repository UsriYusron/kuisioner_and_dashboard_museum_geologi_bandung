<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    // guarded kosong agar mass-assignment aman untuk semua kolom di form
    protected $guarded = [];

    /**
     * Sebuah Layanan memiliki banyak Kuisioner.
     */
    public function kuisioners()
    {
        return $this->hasMany(Kuisioner::class);
    }
}
