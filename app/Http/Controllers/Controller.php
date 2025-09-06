<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function terimaKasih()
    {
        return view('kuisioner.terima-kasih');
    }

}
