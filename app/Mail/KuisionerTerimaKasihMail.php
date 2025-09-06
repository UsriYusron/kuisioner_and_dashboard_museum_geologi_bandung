<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class KuisionerTerimaKasihMail extends Mailable
{
    use Queueable, SerializesModels;

    public $nama;
    public $tanggal;
    public $ringkasan;

    /**
     * Buat constructor untuk kirim data ke view.
     */
    public function __construct($nama, $tanggal, $ringkasan)
    {
        $this->nama = $nama;
        $this->tanggal = $tanggal;
        $this->ringkasan = $ringkasan;
    }

    /**
     * Build pesan email.
     */
    public function build()
    {
        return $this->subject('Terima Kasih Telah Mengunjungi Mesum Geologi')
                    ->markdown('emails.kuisioner.terima_kasih');
    }
}
