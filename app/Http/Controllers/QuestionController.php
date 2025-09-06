<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Kuisioner;
use Illuminate\Http\Request;
use App\Models\QuestionOption;
use App\Models\JenisPertanyaan;

class QuestionController extends Controller
{
    public function index()
    {
        // Ambil pertanyaan dengan relasi options, paginate 10
        $questions = Question::with('options')->paginate(10);

        return view('question.question', compact('questions'));
    }

    public function create()
    {
        $jenisPertanyaan = JenisPertanyaan::all();

        return view('question.create', compact('jenisPertanyaan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'question_text' => 'required|string',
            'jenis_pertanyaan_id' => 'required|exists:jenis_pertanyaan,id',
            'type' => 'required|string',
            'options' => 'array',
            'option_values' => 'array'
        ]);

        // Simpan pertanyaan
        $question = Question::create([
            'question_text' => $request->question_text,
            'jenis_pertanyaan_id' => $request->jenis_pertanyaan_id,
            'type' => $request->type,
        ]);

        // Jika pertanyaan dropdown → simpan opsi
        if ($request->type === 'dropdown' && $request->has('options')) {
            foreach ($request->options as $index => $optionText) {
                if (!empty($optionText)) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $optionText,
                        'option_value' => $request->option_values[$index] ?? null,
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Pertanyaan berhasil ditambahkan');
    }

    // Form edit
    public function edit($id)
    {
        $question = Question::findOrFail($id);        
        $jenisPertanyaan = JenisPertanyaan::all();

        return view('question.edit', compact('question', 'jenisPertanyaan'));
    }

    public function update(Request $request, $id)
    {
        $question = Question::findOrFail($id);
        $question->update([
            'question_text' => $request->question_text,
            'jenis_pertanyaan_id' => $request->jenis_pertanyaan_id,
        ]);

        // Update options
        $option_ids = $request->option_ids ?? [];
        $options = $request->options ?? [];
        $option_values = $request->option_values ?? [];

        foreach ($options as $index => $text) {
            $optionId = $option_ids[$index] ?? null;
            $value = $option_values[$index] ?? null;

            if ($optionId) {
                // Update opsi lama
                $option = QuestionOption::find($optionId);
                if ($option) {
                    $option->update([
                        'option_text' => $text,
                        'option_value' => $value,
                    ]);
                }
            } else {
                // Tambah opsi baru
                $question->options()->create([
                    'option_text' => $text,
                    'option_value' => $value,
                ]);
            }
        }

        return redirect()->route('pertanyaan')->with('success', 'Pertanyaan berhasil diperbarui!');
    }


    /**
     * Hapus pertanyaan
     */
    public function destroy($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();

        return redirect()->route('pertanyaan')->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
