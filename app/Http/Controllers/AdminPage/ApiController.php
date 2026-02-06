<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorAppointment;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    public function sendMedinfrasAppointment(Request $request)
    {
        $id = $request->id;
        $bookAppointment = DoctorAppointment::findOrFail($id);

        if (strtolower($bookAppointment->payer_type) !== DoctorAppointment::PRIVATE) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya appointment dengan tipe pembayaran Private / Pribadi yang dapat diproses.'
            ], 403);
        }

        if (!empty($bookAppointment->medinfras_appointment_no)) {
            // appointment_no tidak null dan tidak kosong
            return response()->json([
                'status' => 'error',
                'message' => 'Appointment ini sudah memiliki AppointmentNo Medinfras, tidak perlu di kirim lagi'
            ], 403);
        }

        $doctor = Doctor::with('specialty')->findOrFail($bookAppointment->doctor_id);
        $doctorSchedule = DoctorSchedule::findOrFail($bookAppointment->doctor_schedule_id);

        $validator = Validator::make([
            'visit_date' => $bookAppointment->visit_date,
            'session' => $doctorSchedule->session,
            'medinfras_service_unit_code' => $doctor->specialty?->medinfras_service_unit_code,
            'medinfras_doctor_code' => $doctor->medinfras_doctor_code,
        ], [
            'visit_date' => 'required|date',
            'session' => 'required',
            'medinfras_service_unit_code' => 'required',
            'medinfras_doctor_code' => 'required',
        ], [
            'visit_date.required' => 'Tanggal kunjungan wajib diisi.',
            'visit_date.date' => 'Format tanggal kunjungan tidak valid.',
            'session.required' => 'Session jadwal dokter wajib diisi.',
            'medinfras_service_unit_code.required' => 'Kode unit layanan wajib diisi.',
            'medinfras_doctor_code.required' => 'Kode dokter wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $isNewPatient = empty($bookAppointment->medicalno) ? "1" : "0";

        $payload = [
            'patient_name' => $bookAppointment->patient_name,
            'birth_date' => $bookAppointment->birth_date,
            'nik' => $bookAppointment->nik,
            'email' => is_null($bookAppointment->email) ? '-' : $bookAppointment->email,
            'phone_number' => $bookAppointment->phone_number,
            'appointment_id' => $bookAppointment->id,
            'medicalno' => $bookAppointment->medicalno ?? "",
            'is_new_patient' => $isNewPatient,
            'start_time' => $doctorSchedule->start_time,
            'visit_date' => $bookAppointment->visit_date,
            'session' => $doctorSchedule->session,
            'medinfras_service_unit_code' => $doctor->specialty?->medinfras_service_unit_code,
            'medinfras_doctor_code' => $doctor->medinfras_doctor_code,
            'medinfras_operational_time_code' => $doctorSchedule->medinfras_operational_time_code,
            'user_id' => Auth::user()->id
        ];

        try {
            $baseUrl = rtrim(env('PLUIT_API_BASE_URL'), '/');
            $endpoint = '/appointment/medinfras/send';

            $response = Http::withHeaders([
                'X-API-SECRET' => env('PLUIT_API_SECRET_KEY')
            ])->post("{$baseUrl}{$endpoint}", $payload);

            $data = $response->json();

            $responseData = $data['response'] ?? [];
            $dataDecoded = [];

            if (!empty($responseData['Data'])) {
                $dataDecoded = json_decode($responseData['Data'], true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    Log::error('JSON Decode Error', ['error' => json_last_error_msg()]);
                    $dataDecoded = [];
                }
            }

            $appointmentNo = null;
            if (
                is_array($dataDecoded) &&
                array_key_exists('AppointmentNo', $dataDecoded)
            ) {
                $raw = trim((string) $dataDecoded['AppointmentNo']);
                if ($raw !== '' && strtolower($raw) !== 'undefined') {
                    $appointmentNo = $raw;
                }
            }

            if (!empty($appointmentNo)) {
                $bookAppointment->update(['medinfras_appointment_no' => $appointmentNo]);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Appointment berhasil dikirim',
                    'appointment_no' => $appointmentNo
                ]);
            }

            // ❌ Jika tidak ada AppointmentNo → tampilkan Remarks
            $remarks = $responseData['Remarks'] ?? null;
            $status = $responseData['Status'] ?? null;
            $message = 'Gagal mendapatkan AppointmentNo';

            if ($remarks) {
                $message .= ': ' . (is_array($remarks) ? implode(' ', $remarks) : $remarks);
            }

            return response()->json([
                'status' => 'error',
                'message' => $message
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
}
