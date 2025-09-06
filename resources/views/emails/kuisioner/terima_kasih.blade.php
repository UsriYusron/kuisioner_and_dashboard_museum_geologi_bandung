@component('mail::message')
# Terima kasih, {{ $nama }}! 🙏

Pengisian **Kuisioner Pengunjung Museum Geologi** pada **{{ $tanggal }}** telah kami terima.

<br>

Masukan Anda sangat berarti bagi kami untuk terus meningkatkan kualitas layanan, pameran, dan kenyamanan pengalaman berkunjung di Museum Geologi Bandung.

<br>
Jika Anda memerlukan informasi lebih lanjut, silakan kunjungi situs kami melalui tombol di bawah.

@component('mail::button', ['url' => url('https://museum.geologi.esdm.go.id/')])
Kunjungi Situs Museum
@endcomponent

Salam hangat,  
**Tim Museum Geologi Bandung**

<br>
<br>
<small>
Email ini dikirim otomatis — mohon tidak membalas langsung.  
Bila bukan Anda yang mengisi kuisioner ini, abaikan email ini.
</small>
@endcomponent
