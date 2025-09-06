<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Kota;

use App\Models\Answer;
use App\Models\Layanan;
use App\Models\Provinsi;
use App\Models\Question;
use App\Models\Kuisioner;
use App\Models\Pekerjaan;
use App\Models\Pendidikan;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Models\JenisPertanyaan;
use App\Exports\KuisionerExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class DataController extends Controller
{
    public function data(Request $request)
    {
        $selectedMonth = $request->input('month', Carbon::now()->month);
        $selectedYear  = $request->input('year', Carbon::now()->year);

        $years = range(Carbon::now()->year, Carbon::now()->year - 3);
        $months = [
            '1' => 'Januari',
            '2' => 'Februari',
            '3' => 'Maret',
            '4' => 'April',
            '5' => 'Mei',
            '6' => 'Juni',
            '7' => 'Juli',
            '8' => 'Agustus',
            '9' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];

        $questionHeaders = Question::orderBy('id')->get();

        $kuisionersQuery = Kuisioner::query()
            ->whereMonth('created_at', $selectedMonth)
            ->whereYear('created_at', $selectedYear)
            ->with([
                'provinsi',
                'kota',
                'pendidikan',
                'pekerjaan',
                'layanan',
                'answers.question',
                'answers.option'
            ]);

        $kuisioners = $kuisionersQuery->latest()->paginate(15);

        $kuisioners->getCollection()->transform(function ($kuisioner) {
            $formattedAnswers = [];
            foreach ($kuisioner->answers as $answer) {
                if ($answer->question) {
                    $questionId = $answer->question->id;
                    $jawaban = $answer->option->option_text ?? $answer->text_answer ?? '-';
                    $formattedAnswers[$questionId] = $jawaban;
                }
            }
            $kuisioner->formatted_answers = $formattedAnswers;
            return $kuisioner;
        });

        return view('data.data-admin', [
            'data' => $kuisioners,
            'questionHeaders' => $questionHeaders,
            'years' => $years,
            'months' => $months,
            'selectedMonth' => $selectedMonth,
            'selectedYear' => $selectedYear
        ]);
    }


    // ke page edit data
    public function edit($id)
    {
        $jenisPertanyaans = JenisPertanyaan::with('questions.options')->get();

        $kuisioner = Kuisioner::with('answers')->findOrFail($id);

        $existingAnswers = $kuisioner->answers->keyBy('question_id');

        $provinsi = Provinsi::all();
        $kota = Kota::all();
        $pendidikan = Pendidikan::all();
        $pekerjaan = Pekerjaan::all();
        $layanan = Layanan::all();

        return view('data.edit-data', [
            'data' => $kuisioner,
            'jenisPertanyaans' => $jenisPertanyaans,
            'existingAnswers' => $existingAnswers,
            'provinsi'   => $provinsi,
            'layanan'   => $layanan,
            'pendidikan' => $pendidikan,
            'kota'       => $kota,
            'pekerjaan'  => $pekerjaan,
        ]);
    }

    // logic update data
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nama'          => 'required|string|max:255',
            'email'         => 'nullable|email|max:255',
            'provinsi_id' => 'required|exists:provinsis,id',
            'kota_id' => 'required|exists:kotas,id',
            'pendidikan_id' => 'required|exists:pendidikans,id',
            'pekerjaan_id' => 'required|exists:pekerjaans,id',
            'layanan_id' => 'required|exists:layanans,id',
            'alamat'        => 'required|string|max:255',
            'instansi'        => 'required|string|max:255',
            'saran'        => 'required|string|max:255',
            'answers'       => 'required|array'
        ]);

        $kuisionerData = Arr::except($validatedData, ['answers']);

        $kuisioner = Kuisioner::findOrFail($id);
        $kuisioner->update($kuisionerData);

        if (isset($validatedData['answers'])) {
            foreach ($validatedData['answers'] as $questionId => $answerData) {
                Answer::updateOrCreate(
                    [
                        'kuisioner_id' => $kuisioner->id,
                        'question_id'  => $questionId,
                    ],
                    [
                        'option_id'   => $answerData['option_id'] ?? null,
                        'text_answer' => $answerData['text_answer'] ?? null,
                    ]
                );
            }
        }

        return redirect()->route('data') // Sesuaikan nama route Anda
            ->with('success', 'Data berhasil diperbarui!');
    }

    // buat delete data
    public function destroy($id)
    {
        $row = Kuisioner::findOrFail($id);
        $row->delete();



        return redirect()->route('data')
            ->with('warning', 'Data berhasil dihapus!');
        // toastr()->warning('Data berhasil di hapus.');
    }

    // export data
    public function export(Request $request)
    {
        // 1. Validasi input agar lebih aman
        $validator = Validator::make($request->all(), [
            'month' => 'nullable|integer|between:1,12',
            'year'  => 'nullable|integer|digits:4',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Ambil bulan dan tahun dari request, gunakan Carbon untuk default
        $month = (int) $request->query('month', Carbon::now()->month);
        $year  = (int) $request->query('year', Carbon::now()->year);

        // 2. Buat nama file dinamis dengan nama bulan Bahasa Indonesia
        $namaBulan = Carbon::create()->month($month)->locale('id_ID')->translatedFormat('F');
        $fileName = 'laporan-kuesioner-' . strtolower($namaBulan) . '-' . $year . '.xlsx';

        // 3. Panggil class Export dan mulai proses download
        return Excel::download(new KuisionerExport((int)$month, (int)$year), $fileName);
    }
}
