<?php

namespace App\Http\Controllers;

use App\Models\JenisPertanyaan;
use Illuminate\Http\Request;

class TypeQuestionController extends Controller
{
    public function index()
    {
        // Mengambil semua data yang diurutkan dari yang terbaru
        $jenisPertanyaan = JenisPertanyaan::all();

        return view('question.jenis', compact('jenisPertanyaan'));
    }


    public function create()
    {

        return view('question.create-jenis');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_pertanyaan' => 'required|string',
            'desk' => 'required|string'
        ]);

        // Simpan pertanyaan
        $question = JenisPertanyaan::create([
            'jenis_pertanyaan' => $request->jenis_pertanyaan,
            'desk' => $request->desk,
        ]);

        return redirect()->back()->with('success', 'Pertanyaan berhasil ditambahkan');
    }

    // Form edit
    public function edit($id)
    {
        $jenisPertanyaan = JenisPertanyaan::findOrFail($id);

        return view('question.edit-jenis', compact('jenisPertanyaan'));
    }

    public function update(Request $request, $id)
    {
        $question = JenisPertanyaan::findOrFail($id);

        $question->update([
            'jenis_pertanyaan' => $request->jenis_pertanyaan,
            'desk' => $request->desk,
        ]);

        return redirect()->route('typeofquestions.jenis-pertanyaan')->with('success', 'Pertanyaan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $jenisPertanyaan = JenisPertanyaan::withCount('questions')->findOrFail($id);

        // Cek apakah ada pertanyaan yang berelasi dengan jenis ini
        if ($jenisPertanyaan->questions_count > 0) {
            // Jika ada, kembalikan dengan pesan error
            return redirect()->route('typeofquestions.jenis-pertanyaan')
                ->with('error', 'Tipe pertanyaan ini tidak bisa dihapus karena masih memiliki pertanyaan terkait.');
        }

        // Jika tidak ada pertanyaan terkait, baru hapus
        $jenisPertanyaan->delete();

        return redirect()->route('typeofquestions.jenis-pertanyaan')
            ->with('success', 'Jenis pertanyaan berhasil dihapus.');
    }
}
