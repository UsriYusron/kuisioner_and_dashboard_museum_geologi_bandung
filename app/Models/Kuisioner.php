<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Kuisioner extends Model
{
    protected $table = 'kuisioners';

    // guarded kosong agar mass-assignment aman untuk semua kolom di form
    protected $guarded = [];

    protected $casts = [
        'id' => 'integer',
        'umur' => 'integer',
        'provinsi_id' => 'integer',
        'kota_id' => 'integer',
        'pendidikan_id' => 'integer',
        'pekerjaan_id' => 'integer',
        'saran' => 'string',
        'updated_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    /**
     * Sebuah Kuisioner dimiliki oleh satu Layanan.
     */
    public function layanan()
    {
        // Nama methodnya tunggal: 'layanan'
        return $this->belongsTo(Layanan::class);
    }


    /**
     * ---------------------------------------------------------------------
     *  KONSTAN / UTILITAS
     * ---------------------------------------------------------------------
     * Daftar kolom metrik yang ada di DB kamu: A1..A20 & B1..B9
     * Kolom "saran" untuk masukan/teks bebas.
     */
    // public const SUGGESTION_FIELD = 'saran';

    public static function metricsA(): array
    {
        return collect(range(1, 20))->map(fn($i) => "A{$i}")->all();
    }

    public static function metricsB(): array
    {
        return collect(range(1, 9))->map(fn($i) => "B{$i}")->all();
    }

    /** Semua kolom metrik (A dan B) dalam satu array. */
    public static function allMetricColumns(): array
    {
        return array_merge(static::metricsA(), static::metricsB());
    }

    /**
     * Pemetaan nilai dropdown (Likert) -> skor numerik untuk analisis.
     * Tambahkan sinonim jika diperlukan sesuai opsi di form.
     */
    public static function likertMap(): array
    {
        return [
            'sangat tidak puas' => 1,
            'tidak puas' => 2,
            'cukup' => 3,
            'puas' => 4,
            'sangat puas' => 5,

            // sinonim yang sering dipakai
            'sangat buruk' => 1,
            'buruk' => 2,
            'biasa saja' => 3,
            'baik' => 4,
            'sangat baik' => 5,
        ];
    }

    /** Konversi jawaban string ke skor numerik. */
    public static function toScore(?string $answer): ?int
    {
        if ($answer === null)
            return null;

        // Normalisasi (lowercase, trim)
        $key = mb_strtolower(trim($answer));

        // Jika angka dikirim (1..5), kembalikan as-is
        if (is_numeric($key)) {
            $n = (int) $key;
            return ($n >= 1 && $n <= 5) ? $n : null;
        }

        return static::likertMap()[$key] ?? null;
    }

    /**
     * ---------------------------------------------------------------------
     *  RELATIONSHIPS
     * ---------------------------------------------------------------------
     */
    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class);
    }

    public function kota()
    {
        return $this->belongsTo(Kota::class);
    }

    public function pendidikan()
    {
        return $this->belongsTo(Pendidikan::class);
    }

    public function pekerjaan()
    {
        return $this->belongsTo(Pekerjaan::class);
    }

    /**
     * ---------------------------------------------------------------------
     *  ACCESSORS / AGGREGATES
     * ---------------------------------------------------------------------
     */

    /** Skor rata-rata untuk semua metrik (A & B) – nilai 1..5. */
    public function getSkorRataRataAttribute(): ?float
    {
        $metrics = static::allMetricColumns();

        $scores = collect($metrics)
            ->map(fn($col) => static::toScore($this->{$col} ?? null))
            ->filter(fn($v) => $v !== null)
            ->values();

        if ($scores->isEmpty())
            return null;

        return round($scores->avg(), 2);
    }

    /** Rekap per kelompok (A & B) agar mudah dipakai di dashboard. */
    public function getRekapKelompokAttribute(): array
    {
        $A = collect(static::metricsA())
            ->map(fn($c) => static::toScore($this->{$c} ?? null))
            ->filter(fn($v) => $v !== null);
        $B = collect(static::metricsB())
            ->map(fn($c) => static::toScore($this->{$c} ?? null))
            ->filter(fn($v) => $v !== null);

        return [
            'A' => [
                'rata2' => $A->isEmpty() ? null : round($A->avg(), 2),
                'n' => $A->count(),
            ],
            'B' => [
                'rata2' => $B->isEmpty() ? null : round($B->avg(), 2),
                'n' => $B->count(),
            ],
            'total' => [
                'rata2' => $this->skor_rata_rata,
                'n' => $A->count() + $B->count(),
            ],
        ];
    }

    /** Mengambil teks saran/masukan pengunjung. */
    // public function getSaranAttribute(): ?string
    // {
    //     return $this->{static::SUGGESTION_FIELD} ?? null;
    // }

    /**
     * ---------------------------------------------------------------------
     *  SCOPES (FILTER UNTUK DASHBOARD)
     * ---------------------------------------------------------------------
     * Gunakan di controller:
     * Kuisioner::query()
     *   ->filter($request->all())
     *   ->get();
     */
    public function scopeFilter(Builder $q, array $f): Builder
    {
        // rentang tanggal
        if (!empty($f['date_from'])) {
            $q->whereDate('created_at', '>=', $f['date_from']);
        }
        if (!empty($f['date_to'])) {
            $q->whereDate('created_at', '<=', $f['date_to']);
        }

        // umur
        if (!empty($f['umur_min'])) {
            $q->where('umur', '>=', (int) $f['umur_min']);
        }
        if (!empty($f['umur_max'])) {
            $q->where('umur', '<=', (int) $f['umur_max']);
        }

        // jenis kelamin
        if (!empty($f['jenis_kelamin'])) {
            $q->where('jenis_kelamin', $f['jenis_kelamin']);
        }

        // relasional
        foreach (['provinsi_id', 'kota_id', 'pendidikan_id', 'pekerjaan_id'] as $fk) {
            if (!empty($f[$fk])) {
                $q->where($fk, (int) $f[$fk]);
            }
        }

        // jenis layanan
        if (!empty($f['jenis_layanan'])) {
            $q->where('jenis_layanan', $f['jenis_layanan']);
        }

        // pencarian cepat nama/email/nohp/instansi
        if (!empty($f['q'])) {
            $term = '%' . trim($f['q']) . '%';
            $q->where(function (Builder $qq) use ($term) {
                $qq->where('nama', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('nomor_hp', 'like', $term)
                    ->orWhere('alamat', 'like', $term);
            });
        }

        return $q;
    }

    /**
     * Hitung distribusi jawaban per kolom metrik dalam bentuk
     * ['label' => jumlah] yang siap dipakai untuk chart.
     *
     * @param  Builder $baseQuery (opsional) – gunakan query ter-filter
     * @param  string  $column    – misal: 'A1', 'B3'
     * @return array<string,int>
     */
    public static function distribusiJawaban(?Builder $baseQuery, string $column): array
    {
        $query = $baseQuery ? clone $baseQuery : static::query();

        $rows = $query
            ->select($column)
            ->whereNotNull($column)
            ->get()
            ->pluck($column)
            ->map(fn($v) => trim((string) $v))
            ->filter()
            ->values();

        if ($rows->isEmpty())
            return [];

        // Normalisasi label agar rapi di chart: kapitalisasi awal tiap kata
        $freq = [];
        foreach ($rows as $ans) {
            $label = ucwords(mb_strtolower($ans));
            $freq[$label] = ($freq[$label] ?? 0) + 1;
        }

        ksort($freq);
        return $freq;
    }
}
