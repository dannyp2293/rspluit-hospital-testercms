<?php

namespace App\Listeners;

use App\Events\AppointmentCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendTelegramAfterAppointment implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 5;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    function escapeMarkdownV2($text)
    {
        return preg_replace('/([_\*\[\]\(\)\~\`\>\#\+\-\=\|\{\}\.\!])/', '\\\\$1', $text);
    }

    public function handle(AppointmentCreated $event): void
    {
        $data = $event->data;

        $visitHourRaw = $data['visit_hour'];
        $visitHourDecoded = is_string($visitHourRaw) ? json_decode($visitHourRaw, true) : $visitHourRaw;
        $visitHourLabel = $visitHourDecoded['label'] ?? '-';

        $telegramToken  = env('TELEGRAM_BOT_TOKEN');
        $telegramChatId = env('TELEGRAM_GROUP_ID');

        // ✅ Tambahan untuk escape MRN dan Medical No
        $mrn = $data['mrn'] ?? '-';
        $medicalNo = $data['medicalno'] ?? '-';

        // Format pesan utama
        $message  = "*Nama Pasien:* " . $this->escapeMarkdownV2($data['patient_name']) . "\n";
        $message .= "*Nama Dokter:* " . $this->escapeMarkdownV2($data['doctor_name']) . "\n";
        $message .= "*Tanggal Lahir:* " . $this->escapeMarkdownV2($data['birth_date']) . "\n";
        $message .= "*Phone No:* " . $this->escapeMarkdownV2($data['phone_number']) . "\n";
        $message .= "*Email:* " . $this->escapeMarkdownV2($data['email']) . "\n";
        $message .= "*Tanggal Kunjungan:* " . $this->escapeMarkdownV2($data['visit_date']) . "\n";
        $message .= "*Jam Kunjungan:* " . $this->escapeMarkdownV2($visitHourLabel) . "\n";

        // ✅ Tambahkan MRN dan Medical No ke pesan Telegram
        $message .= "*MRN:* " . $this->escapeMarkdownV2($mrn) . "\n";
        $message .= "*Medical No:* " . $this->escapeMarkdownV2($medicalNo);

        $res1 = Http::post("https://api.telegram.org/bot{$telegramToken}/sendMessage", [
            'chat_id' => $telegramChatId,
            'text' => $message,
            'parse_mode' => 'MarkdownV2',
        ]);

        // ✅ Gunakan variabel yang sama untuk QR
        $apptNo = $data['appointmentno'] ?? $data['medinfras_appointment_no'] ?? '-';
        $queueNo = $data['queue_no'] ?? '-';

        $qrData = '';
        $qrData .= $apptNo ? "Appointment No: {$apptNo}\n" : '';
        $qrData .= $queueNo ? "No Antrian: {$queueNo}\n" : '';
        $qrData .= "Pasien: {$data['patient_name']}\n";
        $qrData .= "Dokter: {$data['doctor_name']}\n";
        $qrData .= "Tanggal: {$data['visit_date']}\n";
        $qrData .= "Jam: {$visitHourLabel}\n";
        $qrData .= "No. Rekam Medis (MRN): {$mrn}\n";
        $qrData .= "Medical No: {$medicalNo}";

        $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($qrData);

        $response = Http::get($qrUrl);

        if ($response->ok()) {
            $tempPath = storage_path('app/temp-qr.png');
            file_put_contents($tempPath, $response->body());

            $res2 = Http::attach(
                'photo',
                file_get_contents($tempPath),
                'qr.png'
            )->post("https://api.telegram.org/bot{$telegramToken}/sendPhoto", [
                'chat_id' => $telegramChatId,
            ]);

            unlink($tempPath);
        } else {
            Log::error('Gagal ambil QR dari API');
        }
    }
}
