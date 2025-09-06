<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Question;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        // Ambil pertanyaan dengan relasi options, paginate 10
        $questions = Question::with('options')->paginate(10);

        return view('layanan.layanan', compact('questions'));
    }

    public function create()
    {

        return view('layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string',
        ]);

        // Simpan pertanyaan
        $question = Layanan::create([
            'nama_layanan' => $request->nama_layanan,
        ]);

        return redirect()->back()->with('success', 'Layanan berhasil ditambahkan');
    }
}
