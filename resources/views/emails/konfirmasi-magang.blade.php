<x-mail::message>
# Introduction
@component('mail::message')
# Halo {{ $magang->nama }},
Terima kasih sudah mendaftar program **Magang** di perusahaan kami.  
Berikut data yang kami terima:

- **Nama:** {{ $magang->nama }}
- **Email:** {{ $magang->email }}
- **Telepon:** {{ $magang->telepon }}
- **Kampus:** {{ $magang->kampus }}
- **Jurusan:** {{ $magang->jurusan }}

Kami akan segera memproses pendaftaran Anda dan menghubungi melalui email ini.

@component('mail::button', ['url' => url('/')])
Kunjungi Website
@endcomponent

Terima kasih,  
Tim Penerimaan Magang
@endcomponent

The body of your message.

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
