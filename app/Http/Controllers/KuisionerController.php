<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Kota;
use App\Models\Answer;
use App\Models\Provinsi;
use App\Models\Question;
use App\Models\Kuisioner;
use App\Models\Pekerjaan;
use App\Models\Pendidikan;
use Illuminate\Http\Request;
use App\Models\JenisPertanyaan;
use Illuminate\Support\Facades\Mail;
use App\Mail\KuisionerTerimaKasihMail;
use App\Models\Layanan;

class KuisionerController extends Controller
{
    public function create()
    {
        $provinsis = Provinsi::all();
        $pendidikans = Pendidikan::all();
        $pekerjaans = Pekerjaan::all();
        $questions = Question::all();
        $layanans = Layanan::all();

        $jenisPertanyaans = JenisPertanyaan::with('questions.options')->get();

        return view('kuisioner.form', [
            'provinsis'    => $provinsis,
            'pendidikans'  => $pendidikans,
            'pekerjaans'   => $pekerjaans,
            'questions'    => $questions,
            'layanans'    => $layanans,
            'jenisPertanyaans' => $jenisPertanyaans,
        ]);
    }

    // Simpan jawaban responden
    public function store(Request $request)
    {
        // Simpan identitas responden
        $kuisioner = Kuisioner::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'nomor_hp' => $request->nomor_hp,
            'umur' => $request->umur,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'instansi' => $request->instansi,
            'provinsi_id' => $request->provinsi_id,
            'kota_id' => $request->kota_id,
            'layanan_id' => $request->layanan_id,
            'pendidikan_id' => $request->pendidikan_id,
            'pekerjaan_id' => $request->pekerjaan_id,
            'saran' => $request->saran,
        ]);

        // Simpan jawaban untuk tiap pertanyaan
        foreach ($request->answers as $questionId => $optionId) {
            Answer::create([
                'kuisioner_id' => $kuisioner->id,
                'question_id'  => $questionId,
                'option_id'    => $optionId, // simpan option_id, bukan answer_text
            ]);
        }

              // Siapkan data email
        $nama    = $kuisioner->nama;
        $tanggal = Carbon::now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i');

        // Opsional: ringkasan singkat untuk email
        $prov = Provinsi::find($kuisioner['provinsi_id']);
        $kota = Kota::find($kuisioner['kota_id']);
        $ringkasan = [
            'Jenis layanan: ' . $kuisioner['jenis_layanan'],
            'Alamat: ' . $kuisioner['alamat'],
        ];


        Mail::to($kuisioner->email)->send(
            new KuisionerTerimaKasihMail($nama, $tanggal, $ringkasan)
        );


        return redirect()->route('kuisioner.thanks');
    }

    // Halaman ucapan terima kasih
    public function terimaKasih()
    {
        return view('terima-kasih');
    }

    // Admin: lihat hasil kuisioner
    // public function index()
    // {
    //     $kuisioners = Kuisioner::with('answers.question')->get();
    //     return view('kuisioner.index', compact('kuisioners'));
    // }
}