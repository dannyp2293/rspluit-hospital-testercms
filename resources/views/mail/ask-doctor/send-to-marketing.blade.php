<x-mail::message>
# PERTANYAAN BARU ASK DOCTOR

<table style="width:100%; border-collapse: collapse;">
    <tr>
        <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Nama Lengkap</th>
        <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">{{ ucfirst($patientQuestion->patient_name) }}</th>
    </tr>
    <tr>
        <td style="border: 1px solid #ddd; padding: 10px; text-align: left;">Alamat Email</td>
        <td style="border: 1px solid #ddd; padding: 10px; text-align: left;">{{ $patientQuestion->patient_email }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #ddd; padding: 10px; text-align: left;">Nomor Telepon</td>
        <td style="border: 1px solid #ddd; padding: 10px; text-align: left;">{{ $patientQuestion->patient_phone_no }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #ddd; padding: 10px; text-align: left;">Jenis Kelamin</td>
        <td style="border: 1px solid #ddd; padding: 10px; text-align: left;">{{ $patientQuestion->patient_gender == 'M' ? 'Pria' : 'Wanita' }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #ddd; padding: 10px; text-align: left;">Tanggal Lahir</td>
        <td style="border: 1px solid #ddd; padding: 10px; text-align: left;">{{ date('d-m-Y', strtotime($patientQuestion->patient_date_of_birth)) }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #ddd; padding: 10px; text-align: left;">Pertanyaan</td>
        <td style="border: 1px solid #ddd; padding: 10px; text-align: left;">{{ $patientQuestion->question_text }}</td>
    </tr>
</table>

<br><br><br>

{{-- <x-mail::button :url="''">
Button Text
</x-mail::button> --}}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
