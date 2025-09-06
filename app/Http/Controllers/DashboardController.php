<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Answer;
use App\Models\Question;
use App\Models\Kuisioner;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\QuestionOption;
use App\Models\JenisPertanyaan;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\Builder;
use PhpOffice\PhpSpreadsheet\Calculation\Category;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ambil data dari dropdown bulan dan tahun
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $query = DB::table('kuisioners');

        // Filter bulan & tahun
        if ($bulan) {
            $query->whereMonth('created_at', $bulan);
        }
        if ($tahun) {
            $query->whereYear('created_at', $tahun);
        }

        // ------------------------------ USIA -----------------------------  
        $umur = (clone $query)
            ->select('umur', DB::raw('COUNT(*) as total'))
            ->groupBy('umur')
            ->get();

        $labelsUmur = $umur->pluck('umur');
        $valuesUmur = $umur->pluck('total');

        // ------------------------------ USIA SELESAI -----------------------------        

        // ------------------------------ TOTAL TANGGAPAN -----------------------------
        // hitung total kuisioner
        $totalKuisioner = $query->count();

        // hitung rata-rata bulan sebelumnya 
        $tahun = $request->tahun ?? Carbon::now()->year;
        $bulanSebelumnya = $bulan - 1;
        $tahunSebelumnya = $tahun;
        if ($bulanSebelumnya <= 0) {
            $bulanSebelumnya = 12;
            $tahunSebelumnya--;
        }

        // ambil data dari bulan sebelumnya
        $dataTanggapanSebelumnya = DB::table('kuisioners')
            ->whereMonth('created_at', $bulanSebelumnya)
            ->whereYear('created_at', $tahunSebelumnya)
            ->count();

        $selisihTanggapan = $totalKuisioner - $dataTanggapanSebelumnya;
        // ------------------------------ TOTAL TANGGAPAN SELESAI -----------------------------

        // ------------------------------ JENIS LAYANAN -----------------------------
        // hitung jenis layanan berdasaarkan filter bulan dan tahun
        // $layanan = (clone $query)
        //     ->select('jenis_layanan', DB::raw('COUNT(*) as total'))
        //     ->groupBy('jenis_layanan')
        //     ->get();

        // $labelsLayanan = $layanan->pluck('jenis_layanan');
        // $valuesLayanan = $layanan->pluck('total');
        $layanan = (clone $query)
            ->select('kuisioners.*');

        $provinsiData = DB::table('layanans')
            ->leftJoinSub($layanan, 'filtered_kuisioners', function ($join) {
                $join->on('layanans.id', '=', 'filtered_kuisioners.layanan_id');
            })
            ->select('layanans.nama_layanan as layanan', DB::raw('COUNT(filtered_kuisioners.id) as total'))
            ->groupBy('layanans.nama_layanan')
            ->get();


        $labelsLayanan = $provinsiData->pluck('layanan')->toArray();
        $valuesLayanan = $provinsiData->pluck('total')->toArray();
        // ------------------------------ JENIS LAYANAN SELESAI -----------------------------

        // ------------------------------ PROVINSI -----------------------------
        $filteredProvinsi = (clone $query)
            ->select('kuisioners.*');

        $provinsiData = DB::table('provinsis')
            ->leftJoinSub($filteredProvinsi, 'filtered_kuisioners', function ($join) {
                $join->on('provinsis.id', '=', 'filtered_kuisioners.provinsi_id');
            })
            ->select('provinsis.nama as provinsi', DB::raw('COUNT(filtered_kuisioners.id) as total'))
            ->groupBy('provinsis.nama')
            ->get();


        $labelsProvinsi = $provinsiData->pluck('provinsi')->toArray();
        $dataProvinsi = $provinsiData->pluck('total')->toArray();
        // ------------------------------ PROVINSI SELESAI -----------------------------

        // -------------------------- KUALITAS LAYANAN -----------------------------
        // 1. Cari Pertanyaan "Kecepatan Layanan" secara langsung berdasarkan ID-nya
        $kecepatanQuestion = Question::find(9); // DIUBAH: Langsung ambil pertanyaan dengan ID 8

        // Inisialisasi nilai default jika pertanyaan tidak ditemukan
        $percentageLayanan = 0;
        $selisihLayanan = 0;

        // Lanjutkan hanya jika pertanyaan dengan ID 8 ditemukan
        if ($kecepatanQuestion) {
            // Ambil skor maksimal dari pilihan jawaban pertanyaan ini
            $maxScore = $kecepatanQuestion->options()->max('option_value') ?? 4;

            // 2. Tentukan Periode Bulan Ini dan Bulan Lalu (Tidak ada perubahan)
            $tanggalSaatIni = Carbon::createFromDate($tahun, $bulan, 1);
            $tanggalSebelumnya = $tanggalSaatIni->copy()->subMonthNoOverflow();

            $bulanSebelumnya = $tanggalSebelumnya->month;
            $tahunSebelumnya = $tanggalSebelumnya->year;

            // 3. Buat Fungsi Query yang Bisa Dipakai Ulang (Tidak ada perubahan)
            $calculateAverage = function ($questionId, $year, $month) {
                return Answer::query()
                    ->where('answers.question_id', $questionId)
                    ->join('kuisioners', 'answers.kuisioner_id', '=', 'kuisioners.id')
                    ->whereYear('kuisioners.created_at', $year)
                    ->whereMonth('kuisioners.created_at', $month)
                    ->join('question_options', 'answers.option_id', '=', 'question_options.id')
                    ->avg('question_options.option_value');
            };

            // 4. Hitung Rata-rata untuk Kedua Periode (Tidak ada perubahan)
            $averageKecepatanSekarang = $calculateAverage($kecepatanQuestion->id, $tahun, $bulan) ?? 0;
            $averageKecepatanSebelumnya = $calculateAverage($kecepatanQuestion->id, $tahunSebelumnya, $bulanSebelumnya) ?? 0;

            // 5. Lakukan Perhitungan Akhir (Tidak ada perubahan)
            $selisihLayanan = $averageKecepatanSekarang - $averageKecepatanSebelumnya;
            $percentageLayanan = ($maxScore > 0) ? ($averageKecepatanSekarang / $maxScore) * 100 : 0;
        }
        // -------------------------- KUALITAS LAYANAN SELESAI -----------------------------


        // ------------------------------ KERAMAHAN PETUGAS -----------------------------
        $kecepatanQuestion = Question::find(11); // DIUBAH: Langsung ambil pertanyaan dengan ID 8

        // Inisialisasi nilai default jika pertanyaan tidak ditemukan
        $percentageKeramahan = 0;
        $selisihKeramahan = 0;

        // Lanjutkan hanya jika pertanyaan dengan ID 8 ditemukan
        if ($kecepatanQuestion) {
            // Ambil skor maksimal dari pilihan jawaban pertanyaan ini
            $maxScore = $kecepatanQuestion->options()->max('option_value') ?? 4;

            // 2. Tentukan Periode Bulan Ini dan Bulan Lalu (Tidak ada perubahan)
            $tanggalSaatIni = Carbon::createFromDate($tahun, $bulan, 1);
            $tanggalSebelumnya = $tanggalSaatIni->copy()->subMonthNoOverflow();

            $bulanSebelumnya = $tanggalSebelumnya->month;
            $tahunSebelumnya = $tanggalSebelumnya->year;

            // 3. Buat Fungsi Query yang Bisa Dipakai Ulang (Tidak ada perubahan)
            $calculateAverage = function ($questionId, $year, $month) {
                return Answer::query()
                    ->where('answers.question_id', $questionId)
                    ->join('kuisioners', 'answers.kuisioner_id', '=', 'kuisioners.id')
                    ->whereYear('kuisioners.created_at', $year)
                    ->whereMonth('kuisioners.created_at', $month)
                    ->join('question_options', 'answers.option_id', '=', 'question_options.id')
                    ->avg('question_options.option_value');
            };

            // 4. Hitung Rata-rata untuk Kedua Periode (Tidak ada perubahan)
            $averageKecepatanSekarang = $calculateAverage($kecepatanQuestion->id, $tahun, $bulan) ?? 0;
            $averageKecepatanSebelumnya = $calculateAverage($kecepatanQuestion->id, $tahunSebelumnya, $bulanSebelumnya) ?? 0;

            // 5. Lakukan Perhitungan Akhir (Tidak ada perubahan)
            $selisihKeramahan = $averageKecepatanSekarang - $averageKecepatanSebelumnya;
            $percentageKeramahan = ($maxScore > 0) ? ($averageKecepatanSekarang / $maxScore) * 100 : 0;
        }
        // -------------------------- KERAMAHAN PETUGAS SELESAI -----------------------------

        // ------------------------------ KECEPATAN LAYANAN -----------------------------
        // 1. Cari Pertanyaan "Kecepatan Layanan" secara langsung berdasarkan ID-nya
        $kecepatanQuestion = Question::find(8); // DIUBAH: Langsung ambil pertanyaan dengan ID 8

        // Inisialisasi nilai default jika pertanyaan tidak ditemukan
        $percentageKecepatan = 0;
        $selisihKecepatan = 0;

        // Lanjutkan hanya jika pertanyaan dengan ID 8 ditemukan
        if ($kecepatanQuestion) {
            // Ambil skor maksimal dari pilihan jawaban pertanyaan ini
            $maxScore = $kecepatanQuestion->options()->max('option_value') ?? 4;

            // 2. Tentukan Periode Bulan Ini dan Bulan Lalu (Tidak ada perubahan)
            $tanggalSaatIni = Carbon::createFromDate($tahun, $bulan, 1);
            $tanggalSebelumnya = $tanggalSaatIni->copy()->subMonthNoOverflow();

            $bulanSebelumnya = $tanggalSebelumnya->month;
            $tahunSebelumnya = $tanggalSebelumnya->year;

            // 3. Buat Fungsi Query yang Bisa Dipakai Ulang (Tidak ada perubahan)
            $calculateAverage = function ($questionId, $year, $month) {
                return Answer::query()
                    ->where('answers.question_id', $questionId)
                    ->join('kuisioners', 'answers.kuisioner_id', '=', 'kuisioners.id')
                    ->whereYear('kuisioners.created_at', $year)
                    ->whereMonth('kuisioners.created_at', $month)
                    ->join('question_options', 'answers.option_id', '=', 'question_options.id')
                    ->avg('question_options.option_value');
            };

            // 4. Hitung Rata-rata untuk Kedua Periode (Tidak ada perubahan)
            $averageKecepatanSekarang = $calculateAverage($kecepatanQuestion->id, $tahun, $bulan) ?? 0;
            $averageKecepatanSebelumnya = $calculateAverage($kecepatanQuestion->id, $tahunSebelumnya, $bulanSebelumnya) ?? 0;

            // 5. Lakukan Perhitungan Akhir (Tidak ada perubahan)
            $selisihKecepatan = $averageKecepatanSekarang - $averageKecepatanSebelumnya;
            $percentageKecepatan = ($maxScore > 0) ? ($averageKecepatanSekarang / $maxScore) * 100 : 0;
        }
        // -------------------------- KECEPATAN LAYANAN SELESAI -----------------------------

        // ------------------------------ JENIS KELAMIN -----------------------------
        $laki = (clone $query)
            ->where('jenis_kelamin', 'L')
            ->count();

        $perempuan = (clone $query)
            ->where('jenis_kelamin', 'P')
            ->count();
        // -------------------------- JENIS KELAMIN SELESAI -----------------------------

        // ------------------------------ PEKERJAAN -----------------------------
        $filteredKuisioners = (clone $query)
            ->select('kuisioners.*');

        $pekerjaanData = DB::table('pekerjaans')
            ->leftJoinSub($filteredKuisioners, 'filtered_kuisioners', function ($join) {
                $join->on('pekerjaans.id', '=', 'filtered_kuisioners.pekerjaan_id');
            })
            ->select('pekerjaans.nama as pekerjaan', DB::raw('COUNT(filtered_kuisioners.id) as total'))
            ->groupBy('pekerjaans.nama')
            ->get();


        $labelsPekerjaan = $pekerjaanData->pluck('pekerjaan')->toArray();
        $dataPekerjaan = $pekerjaanData->pluck('total')->toArray();
        // -------------------------- PEKERJAAN SELESAI -----------------------------

        // ------------------------------ PENDIDIKAN -----------------------------
        $filteredKuisioners = (clone $query)
            ->select('kuisioners.*');

        // Ambil data pendidikan
        $pendidikanData = DB::table('pendidikans')
            ->leftJoinSub($filteredKuisioners, 'filtered_kuisioners', function ($join) {
                $join->on('pendidikans.id', '=', 'filtered_kuisioners.pendidikan_id');
            })
            ->select('pendidikans.nama as pendidikan', DB::raw('COUNT(filtered_kuisioners.id) as total'))
            ->groupBy('pendidikans.id', 'pendidikans.nama') // id dimasukkan
            ->orderBy('pendidikans.id')
            ->get();


        // Ubah ke array untuk Chart.js
        $labelsPendidikan = $pendidikanData->pluck('pendidikan')->toArray();
        $dataPendidikan   = $pendidikanData->pluck('total')->toArray();
        // -------------------------- PENDIDIKAN SELESAI -----------------------------

        // ------------------------------ PERKOTA -----------------------------
        $provinsis = DB::table('provinsis')->orderBy('nama')->get();

        // 2. Tentukan ID default (Jawa Barat) dengan cara sederhana
        $jawaBaratObject = DB::table('provinsis')->where('nama', 'Jawa Barat')->first();
        $defaultProvinsiId = $jawaBaratObject ? $jawaBaratObject->id : null;

        // 3. Ambil data chart awal dengan menyertakan $query
        $initialChartData = $this->getKotaDataForProvinsi($defaultProvinsiId, $query);

        // -------------------------- PERKOTA SELESAI -----------------------------

        // ------------------------------ PERTANYAAN -----------------------------
        // Eager load relasi yang dibutuhkan: questions dan options-nya
        $jenisPertanyaans = JenisPertanyaan::with('questions.options')->get();

        $chartsData = [];

        foreach ($jenisPertanyaans as $jenis) {
            // Ambil semua ID pertanyaan untuk jenis ini
            $questionIds = $jenis->questions->pluck('id');

            if ($questionIds->isEmpty()) {
                continue;
            }

            $answerCountsQuery = Answer::query()
                ->select('question_id', 'option_id', DB::raw('count(*) as total'))
                ->whereIn('question_id', $questionIds)
                ->join('kuisioners', 'answers.kuisioner_id', '=', 'kuisioners.id');

            // Terapkan filter di sini, SAAT MASIH MEMBANGUN QUERY
            if ($bulan) {
                $answerCountsQuery->whereMonth('kuisioners.created_at', $bulan);
            }
            if ($tahun) {
                $answerCountsQuery->whereYear('kuisioners.created_at', $tahun);
            }

            // Hitung jumlah jawaban untuk setiap pilihan dari semua pertanyaan terkait
            // Ini adalah query inti yang baru
            $answerCounts = $answerCountsQuery->groupBy('question_id', 'option_id')
                ->get() // <--- Setelah baris ini, hasilnya menjadi Collection
                ->groupBy('question_id');

            // Siapkan data untuk dropdown dan chart
            $questionTexts = [];
            $chartDataForJs = [];

            // Loop melalui setiap pertanyaan untuk menyusun data chart-nya
            foreach ($jenis->questions as $question) {
                // Data untuk dropdown (<select>)
                $questionTexts[$question->id] = $question->question_text;

                // Ambil label dari relasi options yang sudah di-load
                $labels = $question->options->pluck('option_text');

                $values = [];
                $countsForThisQuestion = $answerCounts->get($question->id);

                // Cocokkan setiap pilihan dengan jumlah jawabannya
                foreach ($question->options as $option) {
                    if ($countsForThisQuestion) {
                        $countObject = $countsForThisQuestion->firstWhere('option_id', $option->id);
                        $values[] = $countObject ? $countObject->total : 0;
                    } else {
                        // Jika tidak ada yang menjawab pertanyaan ini sama sekali
                        $values[] = 0;
                    }
                }

                // Simpan data yang sudah matang untuk chart
                $chartDataForJs[$question->id] = [
                    'labels' => $labels,
                    'values' => $values,
                ];
            }

            // Masukkan semua data yang sudah diolah ke dalam array utama
            $chartsData[] = [
                'id' => Str::slug($jenis->jenis_pertanyaan),
                'title' => 'Traffic Pertanyaan - ' . $jenis->jenis_pertanyaan,
                'questions' => $questionTexts, // Dropdown: id => text
                'chartData' => $chartDataForJs, // Data Chart: id => {labels:[], values:[]}
            ];
        }
        // -------------------------- PERTANYAAN SELESAI -----------------------------

        return view('dashboard', [
            'jenisPertanyaans' => $jenisPertanyaans,
            'questionTexts' => $questionTexts,
            'chartsData' => $chartsData,

            'totalKuisioner' => $totalKuisioner,
            'selisihTanggapan' => $selisihTanggapan,
            // // keramahan petugas
            'percentageKeramahan' => $percentageKeramahan,
            'selisihKeramahan' => $selisihKeramahan,
            // layanan
            'percentageLayanan' => $percentageLayanan,
            'selisihLayanan' => $selisihLayanan,
            'labelsLayanan' => $labelsLayanan,
            'valuesLayanan' => $valuesLayanan,
            'averageKecepatan' => $averageKecepatanSekarang,
            'percentageKecepatan' => $percentageKecepatan,
            'selisihKecepatan' => $selisihKecepatan,
            // kelamin
            'laki' => $laki,
            'perempuan' => $perempuan,
            // pekerjaan
            'labelsPekerjaan' => $labelsPekerjaan,
            'dataPekerjaan' => $dataPekerjaan,
            // pendidikan
            'labelsPendidikan' => $labelsPendidikan,
            'dataPendidikan' => $dataPendidikan,
            // kota            
            'selectedProvinsiId' => $defaultProvinsiId,
            'initialChartData' => $initialChartData,
            'selectedProvinsiId' => $defaultProvinsiId,
            'initialChartData' => $initialChartData,
            // provinsi
            'provinsis' => $provinsis,
            'labelsProvinsi' => $labelsProvinsi,
            'dataProvinsi' => $dataProvinsi,
            // umur
            'labelsUmur' => $labelsUmur,
            'valuesUmur' => $valuesUmur

        ]);
    }

    public function getRespondenPerKota($provinsiId)
    {
        // Hitung jumlah responden per kota berdasarkan provinsi_id
        $data = Kuisioner::selectRaw('kota_id, COUNT(*) as total')
            ->where('provinsi_id', $provinsiId)
            ->groupBy('kota_id')
            ->with('kota') // pastikan relasi kuisioner->kota ada
            ->get();

        // Bentuk data untuk chart
        $labels = [];
        $values = [];

        foreach ($data as $row) {
            $labels[] = $row->kota ? $row->kota->nama : 'Tidak diketahui';
            $values[] = $row->total;
        }

        return response()->json([
            'labels' => $labels,
            'values' => $values
        ]);
    }

    public function getKotaDataByProvinsi(Request $request, $provinsiId)
    {
        $apiQuery = DB::table('kuisioners')
            ->when($request->tahun, fn($q, $tahun) => $q->whereYear('created_at', $tahun))
            ->when($request->bulan, fn($q, $bulan) => $q->whereMonth('created_at', $bulan));

        $data = $this->getKotaDataForProvinsi($provinsiId, $apiQuery);

        return response()->json($data);
    }

    /**
     * Helper method untuk mengambil data chart kota dari database.
     *
     * @param int|null $provinsiId ID Provinsi yang dipilih.
     * @param \Illuminate\Database\Query\Builder $filteredKuisioners Query kuesioner yang sudah difilter.
     * @return array
     */

    private function getKotaDataForProvinsi(?int $provinsiId, $filteredKuisioners): array
    {
        if (!$provinsiId) {
            return ['labels' => [], 'values' => []];
        }

        // Gunakan JOIN dengan subquery dari $filteredKuisioners
        $data = DB::table('kotas')
            ->leftJoinSub($filteredKuisioners, 'filtered_data', function ($join) {
                $join->on('kotas.id', '=', 'filtered_data.kota_id');
            })
            ->where('kotas.provinsi_id', $provinsiId)
            ->select(
                'kotas.nama as nama_kota',
                DB::raw('COUNT(filtered_data.id) as total') // Hitung dari data yang sudah difilter
            )
            ->groupBy('kotas.nama')
            ->orderBy('total', 'desc')
            ->get();

        return [
            'labels' => $data->pluck('nama_kota')->toArray(),
            'values' => $data->pluck('total')->toArray(),
        ];
    }

    public function saran(Request $request)
    {
        // Ambil bulan & tahun saat ini jika user belum pilih
        $month = $request->input('month', Carbon::now()->month);
        $year  = $request->input('year', Carbon::now()->year);

        // ambil data dari dropdown bulan dan tahun
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $query = DB::table('kuisioners');

        // Filter bulan & tahun
        if ($bulan) {
            $query->whereMonth('created_at', $bulan);
        }
        if ($tahun) {
            $query->whereYear('created_at', $tahun);
        }

        $kuisioners = $query->paginate(15);;

        // Kirim ke view
        return view('saran-admin', [
            'month' => $month,
            'year' => $year,
            'query' => $query,
            'kuisioner' => $kuisioners,
        ]);
    }
}
