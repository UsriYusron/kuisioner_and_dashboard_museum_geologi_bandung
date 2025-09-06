<?php

namespace App\Exports;

use App\Models\Kuisioner;
use App\Models\Question;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KuisionerExport implements FromQuery, WithHeadings, WithMapping
{
    protected $month;
    protected $year;
    protected $questions; // Properti untuk menyimpan daftar pertanyaan

    public function __construct(int $month, int $year)
    {
        $this->month = $month;
        $this->year  = $year;
        // Ambil dan simpan semua pertanyaan untuk digunakan di headings() dan map()
        $this->questions = Question::orderBy('id')->get();
    }

    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function query()
    {
        // Ambil data responden dengan relasinya sesuai filter
        return Kuisioner::query()
            ->with([
                'provinsi', 'kota', 'pendidikan', 'pekerjaan', 'layanan',
                'answers.option', 'answers.question' // Muat relasi jawaban
            ])
            ->whereMonth('created_at', $this->month)
            ->whereYear('created_at', $this->year)
            ->latest();
    }

    /**
     * Tentukan judul untuk setiap kolom di file Excel secara dinamis.
     */
    public function headings(): array
    {
        // Header untuk data pribadi
        $headings = [
            'Nama', 'Email', 'Umur', 'Jenis Kelamin', 'Nomor HP',
            'Provinsi', 'Kota', 'Pendidikan', 'Pekerjaan',
            'Instansi', 'Jenis Layanan',
        ];

        // Ambil header untuk setiap pertanyaan
        $questionHeadings = $this->questions->pluck('question_text')->toArray();
        
        // Gabungkan semua header
        return array_merge($headings, $questionHeadings, ['Saran']);
    }

    /**
     * Petakan data dari setiap responden ke baris di Excel.
     */
    public function map($kuisioner): array
    {
        // 1. Ubah jawaban responden menjadi format yang mudah diakses: [question_id => jawaban]
        $formattedAnswers = [];
        foreach ($kuisioner->answers as $answer) {
            $formattedAnswers[$answer->question_id] = $answer->option->option_text ?? $answer->text_answer ?? '';
        }

        // 2. Siapkan baris untuk data pribadi
        $row = [
            $kuisioner->nama,
            $kuisioner->email,
            $kuisioner->umur,
            $kuisioner->jenis_kelamin,
            $kuisioner->nomor_hp,
            $kuisioner->provinsi->nama ?? '',
            $kuisioner->kota->nama ?? '',
            $kuisioner->pendidikan->nama ?? '',
            $kuisioner->pekerjaan->nama ?? '',
            $kuisioner->instansi,
            $kuisioner->layanan->nama_layanan ?? '',
        ];
        
        // 3. Loop melalui semua pertanyaan (sesuai urutan header) dan tambahkan jawabannya
        foreach ($this->questions as $question) {
            // Jika responden menjawab pertanyaan ini, tambahkan jawabannya. Jika tidak, tambahkan string kosong.
            $row[] = $formattedAnswers[$question->id] ?? '';
        }

        // 4. Tambahkan saran di akhir
        $row[] = $kuisioner->saran;

        return $row;
    }
}