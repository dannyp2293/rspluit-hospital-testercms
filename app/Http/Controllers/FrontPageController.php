<?php

namespace App\Http\Controllers;

use App\Events\AppointmentCreated;
use App\Events\AskDoctorSubmit;
use App\Mail\AskDoctorSendEmail;
use App\Models\Article;
use App\Models\Company;
use App\Models\Partner;
use App\Models\Doctor;
use App\Models\DoctorAppointment;
use App\Models\DoctorLeave;
use App\Models\DoctorSchedule;
use App\Models\McuPackage;
use App\Models\McuPatient;
use App\Models\McuPatientHistory;
use App\Models\McuRecord;
use App\Models\MedicalSpecialty;
use App\Models\PatientQuestion;
use App\Models\ServiceCenter;
use App\Models\Slider;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use App\Models\Promotion;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Models\NationalHoliday;
use App\Models\Province;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FrontPageController extends Controller
{
    public function index()
    {
        $sliders = Slider::select('title', 'subtitle', 'path', 'mobile_path', 'url_link')
            ->where('is_active', 1)
            ->take(5)
            ->orderBy('order_no', 'asc')
            ->get();

        $serviceCenters = ServiceCenter::select('img_path', 'name', 'slug')
            ->where('is_active', 1)
            ->orderBy('order_no', 'asc')
            ->get();

        $testimonials = Testimonial::select(
            'patient_name',
            'diagnose',
            'patient_img_path',
            'patient_comment',
            'url_link',
            'order_no',
            'slug'
        )
            ->where('is_active', 1)
            ->orderBy('order_no', 'desc')
            ->get();

        $articles = Article::with('createdBy')
            ->select(
                'title',
                'content',
                'is_active',
                'image_path',
                'created_by',
                'slug',
                'created_at'
            )
            ->where('is_active', 1)
            ->take(2)
            ->orderBy('created_at', 'desc')
            ->get();

        $partners = Partner::orderBy('order_no', 'asc')->get();

        // Filter aktif & tanggal sesuai hari ini)
        $promotions = Promotion::select('title', 'subtitle', 'path', 'url_link', 'start_date', 'end_date', 'slug')
            ->where('is_active', 1)
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            })
            ->orderBy('order_no', 'desc')
            ->get();

        return view('frontpage.home-frontpage', [
            'sliders' => $sliders,
            'serviceCenters' => $serviceCenters,
            'testimonials' => $testimonials,
            'articles' => $articles,
            'partners' => $partners,
            'promotions' => $promotions,
        ]);
    }

    public function about()
    {
        return view('frontpage.about');
    }

    public function inpatientRoom()
    {
        return view('frontpage.inpatient-room');
    }

    public function askDoctor()
    {
        $patientQuestions = PatientQuestion::orderBy('id', 'desc')
            ->where('is_allow_published', true)
            ->where('is_allow_publish_by_admin', true)
            ->get();

        return view('frontpage.ask-doctor', ['patientQuestions' => $patientQuestions]);
    }

    public function submitAskDoctor(Request $request)
    {
        $request->validate([
            'patient_name' => 'required',
            'patient_gender' => 'required',
            'question_text' => 'required',
            'g-recaptcha-response'  => 'required|captcha',
        ]);

        $patientQuestion = PatientQuestion::create([
            'patient_name' => $request->patient_name,
            'patient_email' => $request->patient_email,
            'patient_phone_no' => $request->patient_phone_no,
            'patient_gender' => $request->patient_gender,
            'patient_date_of_birth' => $request->patient_date_of_birth,
            'question_text' => $request->question_text,
            'is_allow_published' => $request->has('is_allow_published') ? 1 : 0
        ]);

        // // Send Email using Event Listener
        event(new AskDoctorSubmit($patientQuestion, env('MAIL_MARKETING')));

        return redirect()->route('frontpage.askDoctor')->with('success', 'Pertanyaan berhasil terkirim!');
    }

    public function scheduleDoctor()
    {
        $doctors = Doctor::select(
            'id', // ← WAJIB kalau ingin relasi hasMany jalan
            'full_name',
            'legal_name',
            'description',
            'gender',
            'medical_specialty_id',
            'photo_path',
            'is_active',
            'order_no',
            'slug'
        )
            ->with(['specialty', 'schedules', 'leaves'])
            ->where('is_active', true)
            ->orderBy('order_no', 'asc')
            ->paginate(12);

        $medicalSpecialities = MedicalSpecialty::select('id', 'name_id', 'name_en')->get();

        return view('frontpage.schedule-doctor', [
            'doctors' => $doctors,
            'medicalSpecialities' => $medicalSpecialities
        ]);
    }

    public function searchDoctor(Request $request)
    {
        $doctors = Doctor::select(
            'id', // ← WAJIB kalau ingin relasi hasMany jalan
            'full_name',
            'legal_name',
            'description',
            'gender',
            'medical_specialty_id',
            'photo_path',
            'is_active',
            'order_no',
            'slug'
        )
            ->with(['specialty', 'schedules', 'leaves'])
            ->search($request)
            ->where('is_active', true)
            ->orderBy('order_no', 'asc')
            ->paginate(12);

        $medicalSpecialities = MedicalSpecialty::select('id', 'name_id', 'name_en')->get();

        return view('frontpage.schedule-doctor', [
            'doctors' => $doctors,
            'medicalSpecialities' => $medicalSpecialities
        ]);
    }

    public function searchDoctorByAlphabet(Request $request)
    {
        $doctors = Doctor::select(
            'id', // ← WAJIB kalau ingin relasi hasMany jalan
            'full_name',
            'legal_name',
            'description',
            'medical_specialty_id',
            'photo_path',
            'is_active',
            'order_no',
            'slug'
        )
            ->with(['specialty', 'schedules', 'leaves'])
            ->searchByAlphabet($request)
            ->where('is_active', true)
            ->orderBy('order_no', 'asc')
            ->paginate(12);

        $medicalSpecialities = MedicalSpecialty::select('id', 'name_id', 'name_en')->get();

        return view('frontpage.schedule-doctor', [
            'doctors' => $doctors,
            'medicalSpecialities' => $medicalSpecialities
        ]);
    }

    public function listArticle()
    {
        $articles = Article::select(
            'id',
            'title',
            'content',
            'slug',
            'image_path',
            'created_by',
            'is_active',
            'created_at'
        )
            ->where('is_active', 1)
            ->paginate(12);

        return view('frontpage.article.index', ['articles' => $articles]);
    }

    public function detailArticle($slug)
    {
        \Log::info('[detailArticle] Akses halaman detail artikel', ['slug' => $slug]);

        $article = Article::select(
            'id',
            'title',
            'content',
            'slug',
            'image_path',
            'created_at',
            'created_by',
            'is_active'
        )
            ->where('slug', $slug)
            ->first();

        if (!$article) {
            \Log::warning('Crawling invalid article slug', [
                'slug' => $slug,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
            abort(404); // ini penting
        }

        return view('frontpage.article.detail', ['article' => $article]);
    }

    public function listPartner()
    {
        $partners = Partner::select('partner_name', 'partner_image', 'order_no')
            ->orderBy('order_no', 'asc')
            ->get();

        return view('frontpage.partner', ['partners' => $partners]);
    }

    public function listDoctor()
    {
        $doctors = Doctor::select(
            'id',
            'full_name',
            'legal_name',
            'medical_specialty_id',
            'photo_path',
            'is_active',
            'order_no',
            'slug'
        )
            ->with('specialty')
            ->where('is_active', 1)
            ->orderBy('order_no', 'asc')
            ->get();

        $medicalSpecialities = MedicalSpecialty::select('id', 'name_id', 'name_en')->get();

        return view('frontpage.doctor.index', [
            'doctors' => $doctors,
            'medicalSpecialities' => $medicalSpecialities
        ]);
    }

    public function detailDoctor($slug)
    {
        \Log::info('[detailDoctor] Akses halaman detail doctor', ['slug' => $slug]);

        $doctor = Doctor::select(
            'full_name',
            'legal_name',
            'medical_specialty_id',
            'photo_path',
            'is_active',
            'profile_detail',
            'slug'
        )
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->first();

        if (!$doctor) {
            \Log::warning('Crawling invalid doctor slug', [
                'slug' => $slug,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
            abort(404); // ini penting
        }

        return view('frontpage.doctor.detail', ['doctor' => $doctor]);
    }

    public function detailServiceCenter($slug)
    {
        $serviceCenter = ServiceCenter::select(
            'name',
            'img_path',
            'notes',
            'url_link',
            'order_no',
            'is_active'
        )
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->first();

        if (!$serviceCenter) {
            \Log::warning('Crawling invalid service-center slug', [
                'slug' => $slug,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
            abort(404); // ini penting
        }

        return view('frontpage.service-center.detail', ['serviceCenter' => $serviceCenter]);
    }

    public function detailPromotion($slug)
    {
        $promotion = Promotion::select(
            'title',
            'subtitle',
            'path',
            'url_link',
            'order_no',
            'is_active',
            'slug'
        )
            ->where('is_active', 1)
            ->where('slug', $slug)
            ->first();

        if (!$promotion) {
            \Log::warning('Crawling invalid promotion slug', [
                'slug' => $slug,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
            abort(404); // ini penting
        }

        return view('frontpage.promotion.detail', ['promotion' => $promotion]);
    }

    public function detailTestimonial($slug)
    {
        \Log::info('[detailTestimonial] Akses detail testimonial', ['slug' => $slug]);

        $testimonial = Testimonial::select(
            'patient_name',
            'patient_img_path',
            'patient_comment',
            'diagnose',
            'slug'
        )
            ->where('is_active', 1)
            ->where('slug', $slug)
            ->first();

        if (!$testimonial) {
            \Log::warning('Crawling invalid testimonial slug', [
                'slug' => $slug,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
            abort(404); // ini penting
        }

        return view('frontpage.testimonial.detail', ['testimonial' => $testimonial]);
    }

    public function appointmentBook()
    {
        $doctors = Doctor::select(
            'id', // ← WAJIB kalau ingin relasi hasMany jalan
            'full_name',
            'legal_name',
            'gender',
            'medical_specialty_id',
            'photo_path',
            'is_active',
            'order_no',
            'slug'
        )
            ->with(['specialty', 'schedules', 'leaves'])
            ->where('is_active', true)
            ->orderBy('order_no', 'asc')
            ->get();

        return view('frontpage.book-appointment', ['doctors' => $doctors]);
    }

    // Halaman booking berdasarkan slug dokter
    public function appointmentBookWithDoctor($slug)
    {
        $doctors = Doctor::where('is_active', true)->get();
        $selectedDoctor = Doctor::where('slug', $slug)->firstOrFail();
        return view('frontpage.book-appointment', compact('doctors', 'selectedDoctor'));
    }

    public function appointmentCheckAvailableTimes(Request $request)
    {
        $doctorId = $request->doctor_id;
        $visitDate = Carbon::parse($request->visit_date);

        // Mapping hari Inggris ke Indonesia
        $daysIndo = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];

        $dayOfWeekEnglish = $visitDate->format('l'); // ex: Monday
        $dayOfWeekIndo = $daysIndo[$dayOfWeekEnglish] ?? $dayOfWeekEnglish;

        // Cek apakah dokter cuti
        $isOnLeave = DoctorLeave::where('doctor_id', $doctorId)
            ->where('start_date', '<=', $visitDate)
            ->where('end_date', '>=', $visitDate)
            ->exists();

        if ($isOnLeave) {
            return response()->json([
                'available' => false,
                'times' => [],
                'message' => 'Dokter sedang cuti pada tanggal ini.'
            ]);
        }

        // Ambil semua jadwal aktif pada hari itu
        $schedules = DoctorSchedule::where('doctor_id', $doctorId)
            ->where('day_of_week', $dayOfWeekIndo)
            ->where('is_active', 1)
            ->get();

        if ($schedules->isEmpty()) {
            return response()->json([
                'available' => false,
                'times' => [],
                'message' => 'Tidak ada jadwal untuk hari ' . $dayOfWeekIndo
            ]);
        }

        $times = [];

        foreach ($schedules as $schedule) {
            $times[] = [
                'schedule_id' => $schedule->id,
                'label' => Carbon::parse($schedule->start_time)->format('H:i') . ' - ' . Carbon::parse($schedule->end_time)->format('H:i')
            ];
        }

        // Urutkan berdasarkan jam mulai ASC
        usort($times, function ($a, $b) {
            return strtotime(explode(' - ', $a['label'])[0]) <=> strtotime(explode(' - ', $b['label'])[0]);
        });

        return response()->json([
            'available' => true,
            'times' => $times
        ]);
    }

    public function appointmentGetAvailableDates(Request $request)
    {
        $doctorId = $request->doctor_id;

        // Ambil semua hari jadwal aktif
        $schedules = DoctorSchedule::where('doctor_id', $doctorId)
            ->where('is_active', 1)
            ->pluck('day_of_week')
            ->toArray(); // Misal: ['Senin', 'Rabu', 'Jumat']

        if (empty($schedules)) {
            return response()->json(['dates' => []]);
        }

        // Ambil cuti dokter
        $leaves = DoctorLeave::where('doctor_id', $doctorId)
            ->where('is_active', 1)
            ->get();

        // Cek 30 hari ke depan
        $start = Carbon::today()->subDays(7);     // 7 hari ke belakang
        $future = Carbon::today()->addDays(30);

        $period = CarbonPeriod::create($start, $future);

        $availableDates = [];
        foreach ($period as $date) {
            $dayNameIndo = $this->getDayNameIndonesian($date);

            $isOnLeave = $leaves->contains(function ($leave) use ($date) {
                return $leave->start_date <= $date->toDateString() && $leave->end_date >= $date->toDateString();
            });

            if (in_array($dayNameIndo, $schedules) && !$isOnLeave) {
                $availableDates[] = $date->format('Y-m-d');
            }
        }

        return response()->json(['dates' => $availableDates]);
    }

    public function appointmentGetAvailableAndLeaveDates(Request $request)
    {
        $doctorId = $request->doctor_id;
        // Ambil dan normalisasi semua hari jadwal aktif
        $schedules = DoctorSchedule::where('doctor_id', $doctorId)
            ->where('is_active', 1)
            ->pluck('day_of_week')
            ->map(function ($day) {
                return trim(ucfirst($day)); // Buang spasi & kapitalisasi huruf pertama
            })
            ->toArray();
        // Ambil cuti dokter
        $leaves = DoctorLeave::where('doctor_id', $doctorId)
            ->where('is_active', 1)
            ->get();

        $holidays = NationalHoliday::where('is_active', 1)->pluck('holiday_date')->map(function ($date) {
            return Carbon::parse($date)->toDateString();
        })->toArray();

        // Cek 30 hari ke depan
        $start = Carbon::today()->subDays(7);     // 7 hari ke belakang
        $future = Carbon::today()->addDays(30);

        $period = CarbonPeriod::create($start, $future);

        $availableDates = [];
        $leaveDates = [];
        $nationalHolidays = [];

        foreach ($period as $date) {
            $dateStr = $date->toDateString();
            $dayNameIndo = $this->getDayNameIndonesian($date);
            // Cek tanggal merah
            if (in_array($dateStr, $holidays)) {
                $nationalHolidays[] = $dateStr;
                continue; // Jika tanggal merah, tidak dianggap available
            }
            // Uncomment untuk debug:
            // logger("Tanggal: {$date->toDateString()}, Hari: {$dayNameIndo}");

            // Cek apakah tanggal ada di cuti dokter
            $isOnLeave = $leaves->contains(function ($leave) use ($date) {
                return Carbon::parse($leave->start_date)->lte($date) &&
                    Carbon::parse($leave->end_date)->gte($date);
            });

            if ($isOnLeave) {
                $leaveDates[] = $date->format('Y-m-d');
            } elseif (in_array($dayNameIndo, $schedules)) {
                $availableDates[] = $date->format('Y-m-d');
            }
        }

        return response()->json([
            'availableDates' => $availableDates,
            'leaveDates' => $leaveDates,
            'nationalHolidays' => $nationalHolidays,
        ]);
    }

    public function appointmentGetInfoDoctor($id)
    {
        $doctor = Doctor::with(['specialty', 'schedules', 'leaves'])->where('id', $id)->firstOrFail();

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'Get Schedule Doctor',
            'data'    => [
                'image_url' => $doctor->getImage(),
                'full_name' => $doctor->full_name,
                'description' => $doctor->description,
                'schedules' => $doctor->schedules,
                'leaves' => $doctor->leaves,
                'specialty' => $doctor->specialty,
                'is_available_online_appointment' => (bool) $doctor->is_available_online_appointment
            ]
        ]);
    }

    // API for Appointment Store with Improvement Generate Appointment Number
    public function appointmentStore(Request $request)
    {
        $request->validate([
            'g-recaptcha-response' => 'required|captcha'
        ], [
            'g-recaptcha-response.required' => 'Verifikasi reCAPTCHA gagal.',
            'g-recaptcha-response.captcha' => 'Verifikasi reCAPTCHA tidak valid.',
        ]);

        $validator = Validator::make($request->all(), [
            'doctor_id'     => 'required|exists:doctors,id',
            'visit_date'    => 'required|date',
            'hour'          => 'required|json',
            'patient_name'  => 'required|string|max:255',
            'birth_date'    => 'required|date',
            'phone_number'  => 'required|string|max:20',
            'nik'           => 'nullable',
            'payer_type'    => 'required|in:private,insurance,corporate',
            'gender'        => 'required|in:M,F',
            'business_partner_code' => 'required',
            'is_personal_payer'     => 'required|in:0,1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
                'message' => 'Validasi gagal. Silakan cek kembali isian Anda.'
            ], 422);
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$request->birth_date)) {
            return response()->json([
                'status'  => false,
                'message' => 'Format Tanggal Lahir harus YYYY-MM-DD.'
            ], 422);
        }

        // ✅ PATCH: enforce NIK wajib untuk usia >= 17 (server-side guard)
        try {
            $age = \Carbon\Carbon::parse($request->birth_date)->age;
        } catch (\Exception $e) {
            $age = null;
        }
        $tanpaNik = filter_var($request->input('tanpa_nik', 0), FILTER_VALIDATE_BOOLEAN) || (string)$request->input('tanpa_nik', '0') === '1';

        if (!is_null($age) && $age >= 17) {
            if ($tanpaNik) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Pasien berusia 17 tahun atau lebih wajib mengisi NIK.'
                ], 422);
            }
            if (empty($request->nik) || !preg_match('/^\d{16}$/', $request->nik)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'NIK wajib diisi 16 digit untuk pasien berusia 17 tahun atau lebih.'
                ], 422);
            }
        } else {
            if (!empty($request->nik) && !preg_match('/^\d{16}$/', $request->nik)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Jika diisi, NIK harus 16 digit.'
                ], 422);
            }
        }
        // ✅ END PATCH

        if (empty($request->nik) && empty($request->patient_name)) {
            return response()->json([
                'status' => false,
                'message' => 'Wajib isi NIK atau Nama Lengkap.'
            ], 422);
        }

        $hourData = json_decode($request->hour, true);
        $visitHour = $hourData['label'] ?? null;
        $doctorScheduleId = $hourData['schedule_id'] ?? null;

        $minEarlyMinutes = config('services.appointment_minimum_early_minutes', 60);

        $isPoliKaryawan = false;
        if ($request->doctor_id) {
            $doctorPoliCheck = \App\Models\Doctor::find($request->doctor_id);
            $isPoliKaryawan = $doctorPoliCheck && $doctorPoliCheck->medical_specialty_id == 28;
        }

        if (!$isPoliKaryawan && $visitHour) {
            $startTimeRaw = preg_split('/[\s-]+/', $visitHour)[0] ?? null;

            if ($startTimeRaw) {
                $appointmentDateTime = \Carbon\Carbon::parse("{$request->visit_date} {$startTimeRaw}:00");
                $deadlineRegister = $appointmentDateTime->copy()->subMinutes($minEarlyMinutes);
                $now = now();

                if ($now->gte($deadlineRegister)) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Pendaftaran untuk jadwal ini sudah ditutup karena waktu pendaftaran sudah melewati batas minimal (' . $minEarlyMinutes . ' menit sebelum jam praktek dimulai).'
                    ], 422);
                }
            }
        }

        $medicalno = null;
        $mrn = null;
        try {
            $baseUrl = rtrim(env('PLUIT_API_BASE_URL'), '/');
            $getPatientEndpoint = '/appointment/get-patient';
            $payloadGetPatient = [
                'ssn' => $request->nik,
                'date_of_birth' => $request->birth_date,
                'full_name' => $request->patient_name
            ];
            $responseGetPatient = Http::withHeaders([
                'X-API-SECRET' => env('PLUIT_API_SECRET_KEY')
            ])->post($baseUrl . $getPatientEndpoint, $payloadGetPatient);

            $resultPatient = $responseGetPatient->json();
            if (
                isset($resultPatient['status']) &&
                $resultPatient['status'] === 'success' &&
                isset($resultPatient['data']) &&
                is_array($resultPatient['data'])
            ) {
                $medicalno = $resultPatient['data']['medicalno'] ?? null;
                $mrn = $resultPatient['data']['mrn'] ?? null;
            }
        } catch (\Exception $ex) {
            Log::error('Gagal get-patient API: ' . $ex->getMessage());
        }

        \Log::info('REQUEST Gender:', ['gender' => $request->gender]);

        $appointment = DoctorAppointment::create([
            'doctor_id'           => $request->doctor_id,
            'doctor_schedule_id'  => $doctorScheduleId,
            'patient_name'        => $request->patient_name,
            'birth_date'          => $request->birth_date,
            'phone_number'        => $request->phone_number,
            'email'               => $request->email,
            'visit_date'          => $request->visit_date,
            'visit_hour'          => $visitHour,
            'nik'                 => $request->nik,
            'payer_type'          => $request->payer_type,
            'gender'              => $request->gender,
            'status'              => DoctorAppointment::OPEN,
            'medicalno'           => $medicalno,
            'mrn'                 => $mrn,
        ]);

        \Log::info('APPOINTMENT Gender:', ['gender' => $appointment->gender]);

        $doctor = Doctor::with('specialty')->findOrFail($request->doctor_id);
        $doctorSchedule = DoctorSchedule::findOrFail($doctorScheduleId);

        $isPersonalPayer = $request->is_personal_payer;
        $businessPartnerCode = $request->business_partner_code;
        $isNewPatient = empty($medicalno) ? "1" : "0";

        $payload = [
            'patient_name' => $appointment->patient_name,
            'birth_date' => $appointment->birth_date,
            'nik' => $appointment->nik,
            'email' => is_null($appointment->email) ? '-' : $appointment->email,
            'phone_number' => $appointment->phone_number,
            'appointment_id' => $appointment->id,
            'medicalno' => $appointment->medicalno ?? "",
            'is_new_patient' => $isNewPatient,
            'start_time' => $doctorSchedule->start_time,
            'doctor_name' => $doctor->full_name,
            'visit_hour' => $request->hour,
            'visit_date' => $appointment->visit_date,
            'gender' => $request->gender,
            'session' => $doctorSchedule->session,
            'payer_type' => $request->payer_type,
            'medinfras_service_unit_code' => $doctor->specialty?->medinfras_service_unit_code,
            'medinfras_doctor_code' => $doctor->medinfras_doctor_code,
            'medinfras_operational_time_code' => $doctorSchedule->medinfras_operational_time_code,
            'is_personal_payer' => $isPersonalPayer,
            'business_partner_code' => $businessPartnerCode
        ];

        Log::info('payload-cms', ['payload-cms' => $payload]);

        try {
            $sendMedinfrasEndpoint = '/appointment/medinfras/send';
            $baseUrl = rtrim(env('PLUIT_API_BASE_URL'), '/');

            $response = Http::withHeaders([
                'X-API-SECRET' => env('PLUIT_API_SECRET_KEY')
            ])->post($baseUrl . $sendMedinfrasEndpoint, $payload);

            $data = $response->json();
            $appointmentNo = $data['appointment_no'] ?? null;
            $queueNo = $data['queue_no'] ?? null;
            $apiMessage = $data['message'] ?? null;

            // ✅ PATCH: handle Remarks dari response Medinfras jika appointment sudah ada
            $remarks = $data['response']['Remarks'] ?? null;
            $statusCode = $data['response']['Status'] ?? null;

            // ✅ PATCH: case same poly
            if ($statusCode === 'FAILED (102)' && $remarks && str_contains($remarks, 'sudah memiliki perjanjian')) {
                // ✅ PATCH: Ambil appointment yang sama dari DB untuk ambil ulang appointmentno dan queue_no
                $existing = \App\Models\DoctorAppointment::where('doctor_id', $appointment->doctor_id)
                    ->where('visit_date', $appointment->visit_date)
                    ->where('visit_hour', $appointment->visit_hour)
                    ->where('medicalno', $appointment->medicalno)
                    ->whereNotNull('medinfras_appointment_no')
                    ->latest()
                    ->first();

                return response()->json([
                    'status' => false,
                    'response' => [
                        'Status' => $statusCode,
                        'Remarks' => $remarks,
                    ],
                    'data' => [
                        'appointmentno' => $existing?->medinfras_appointment_no ?? '-',
                        'queue_no' => $existing?->queue_no ?? '-',
                        'patient_name' => $appointment->patient_name,
                        'doctor_name' => $doctor->full_name,
                        'visit_date' => $appointment->visit_date,
                        'visit_hour' => $appointment->visit_hour,
                        'mrn' => $appointment->mrn,
                        'medicalno' => $appointment->medicalno,
                    ]
                ], 200);
            }

            // ✅ PATCH: case nomor kartu sudah digunakan
            if ($statusCode === 'FAILED (102)' && $remarks && str_contains($remarks, 'Nomor Kartu Sudah Digunakan')) {
                preg_match('/Rekam Medis ([\d\-]+)/', $remarks, $matches);
                $mrnFromRemarks = $matches[1] ?? null;

                if ($mrnFromRemarks) {
                    $appointment->update([
                        'mrn' => $mrnFromRemarks,
                        'is_new_patient' => 0,
                    ]);
                }

                return response()->json([
                    'status' => false,
                    'response' => [
                        'Status' => $statusCode,
                        'Remarks' => $remarks,
                    ],
                    'data' => [
                        'appointmentno' => $appointment->medinfras_appointment_no ?? '-',
                        'queue_no' => $appointment->queue_no ?? '-',
                        'patient_name' => $appointment->patient_name,
                        'doctor_name' => $doctor->full_name,
                        'visit_date' => $appointment->visit_date,
                        'visit_hour' => $appointment->visit_hour,
                        'mrn' => $appointment->mrn,
                        'medicalno' => $appointment->medicalno,
                    ]
                ], 200);
            }

            if (!empty($appointmentNo)) {
                $appointment->update([
                    'medinfras_appointment_no' => $appointmentNo,
                    'queue_no' => $queueNo
                ]);

                $payload['appointmentno'] = $appointmentNo;
                $payload['queue_no'] = $queueNo;
                $payload['mrn'] = $appointment->mrn;

                if (app()->environment('production')) {
                    event(new AppointmentCreated($payload));
                }

                return response()->json([
                    'status' => 'success',
                    'message' => 'Janji temu berhasil dibuat!',
                    'data' => [
                        'appointment_id' => $appointment->id,
                        'appointmentno' => $appointmentNo,
                        'queue_no' => $queueNo,
                        'patient_name' => ucwords($appointment->patient_name),
                        'doctor_name' => $doctor->full_name,
                        'visit_date' => $appointment->visit_date,
                        'visit_hour' => $appointment->visit_hour,
                        'nik' => $appointment->nik,
                        'birth_date' => $appointment->birth_date,
                        'mrn' => $appointment->mrn,
                        'medicalno' => $appointment->medicalno,
                        'payer_type' => $appointment->payer_type,
                        'gender' => $request->gender,
                        'is_personal_payer' => $isPersonalPayer,
                        'business_partner_code' => $businessPartnerCode
                    ]
                ]);
            }

            $message = $apiMessage ?? 'Gagal mendapatkan AppointmentNo';
            return response()->json([
                'status' => false,
                'message' => $message
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // MCU Registration
    public function mcuRegister()
    {
        $provinces = Province::orderBy('name')->get();
        $packages = McuPackage::where('is_active', 1)->orderBy('name')->get();
        $companies = Company::where('is_active', 1)->orderBy('name')->get();

        return view('frontpage.mcu-register', compact('provinces', 'packages', 'companies'));
    }

    // Menyimpan data pasien MCU dari form
    public function mcuRegisterStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name'        => 'required|string|max:255',
            'nik'              => 'nullable|digits_between:12,16',
            'phone'            => 'required|string|max:20',
            'birth_place'      => 'required|string|max:100',
            'birth_date'       => 'required|date|before:today',
            'gender'           => 'required|in:male,female',
            'marital_status'   => 'nullable|in:single,married,divorced,other',
            'religion'         => 'nullable|string|max:50',
            'address'          => 'nullable|string|max:500',
            'province_id'      => 'nullable|exists:provinces,id',
            'city_id'          => 'nullable|exists:cities,id',
            'district_id'      => 'nullable|exists:districts,id',
            'village_id'       => 'nullable|exists:villages,id',
            'mcu_package_id'   => 'nullable|exists:mcu_packages,id',
            'company_id'       => 'nullable|exists:companies,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $patient = McuPatient::create([
                'patient_number'   => $this->generatePatientNumber(),
                'full_name'       => $request->full_name,
                'nik'             => $request->nik,
                'phone'           => $request->phone,
                'birth_place'     => $request->birth_place,
                'birth_date'      => $request->birth_date,
                'gender'          => $request->gender,
                'marital_status'  => $request->marital_status,
                'religion'        => $request->religion,
                'address'         => $request->address,
                'province_id'     => $request->province_id,
                'city_id'         => $request->city_id,
                'district_id'     => $request->district_id,
                'village_id'      => $request->village_id,
                'mcu_package_id'  => $request->mcu_package_id,
                'company_id'      => $request->company_id,
            ]);


            return response()->json([
                'status'  => true,
                'message' => 'Registrasi MCU berhasil disimpan.',
                'data'    => $patient
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status'  => false,
                'message' => 'Terjadi kesalahan saat menyimpan data.',
                'error'   => $th->getMessage()
            ], 500);
        }
    }

    public function mcuRegisterStepTwo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mcu_patient_id'          => 'required|exists:mcu_patients,id',

            'is_menstruating'         => 'nullable|in:0,1',
            'is_pregnant'             => 'nullable|in:0,1',
            'pregnancy_age'           => 'nullable|string|max:50',

            'wears_glasses'           => 'nullable|in:0,1',
            'used_drugs'              => 'nullable|in:0,1',

            'exercises'               => 'nullable|in:0,1',
            'exercise_frequency'      => 'nullable|string|max:50',

            'is_smoking'              => 'nullable|in:0,1',
            'smoking_per_day'         => 'nullable|string|max:50',
            'smoking_level'           => 'nullable|string|in:ringan,sedang,berat',
            'smoking_type'            => 'nullable|string|max:100',
            'smoking_since'           => 'nullable|string|max:100',

            'drinks_coffee'           => 'nullable|in:0,1',
            'coffee_per_day'          => 'nullable|string|max:50',
            'drinks_alcohol'          => 'nullable|in:0,1',
            'alcohol_per_day'         => 'nullable|string|max:50',
            'alcohol_since'           => 'nullable|string|max:100',

            'was_hospitalized'        => 'nullable|in:0,1',
            'hospitalization_reason'  => 'nullable|string|max:255',

            'takes_medicine_regularly' => 'nullable|in:0,1',
            'medicine_name'           => 'nullable|string|max:255',
            'medicine_since'          => 'nullable|string|max:100',

            'had_surgery'             => 'nullable|in:0,1',
            'surgery_date_text'       => 'nullable|string|max:100',
            'surgery_detail'          => 'nullable|string|max:255',

            'family_history_mother'   => 'nullable|in:0,1',
            'mother_disease'          => 'nullable|string|max:255',
            'family_history_father'   => 'nullable|in:0,1',
            'father_disease'          => 'nullable|string|max:255',

            'currently_sick'          => 'nullable|in:0,1',
            'current_complaint'       => 'nullable|string|max:255',

            'has_allergy'             => 'nullable|in:0,1',
            'allergy_detail'          => 'nullable|string|max:255',

            'immunization_history'    => 'nullable|string',
            'sleep_hours'             => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $history = McuPatientHistory::firstOrNew([
                'mcu_patient_id' => $request->mcu_patient_id
            ]);

            $history->fill([
                'is_menstruating'          => $request->is_menstruating,
                'is_pregnant'              => $request->is_pregnant,
                'pregnancy_age'            => $request->pregnancy_age,

                'wears_glasses'            => $request->wears_glasses,
                'used_drugs'               => $request->used_drugs,

                'exercises'                => $request->exercises,
                'exercise_frequency'       => $request->exercise_frequency,
                'is_smoking'               => $request->is_smoking,
                'smoking_per_day'          => $request->smoking_per_day,
                'smoking_level'            => $request->smoking_level,
                'smoking_type'             => $request->smoking_type,
                'smoking_since'            => $request->smoking_since,

                'drinks_coffee'            => $request->drinks_coffee,
                'coffee_per_day'           => $request->coffee_per_day,
                'drinks_alcohol'           => $request->drinks_alcohol,
                'alcohol_per_day'          => $request->alcohol_per_day,
                'alcohol_since'            => $request->alcohol_since,

                'was_hospitalized'         => $request->was_hospitalized,
                'hospitalization_reason'   => $request->hospitalization_reason,
                'takes_medicine_regularly' => $request->takes_medicine_regularly,
                'medicine_name'            => $request->medicine_name,
                'medicine_since'           => $request->medicine_since,

                'had_surgery'              => $request->had_surgery,

                'surgery_detail'           => $request->surgery_detail,
                'surgery_date_text'        => $request->surgery_date,

                'family_history_mother'    => $request->family_history_mother,
                'mother_disease'           => $request->mother_disease,
                'family_history_father'    => $request->family_history_father,
                'father_disease'           => $request->father_disease,

                'currently_sick'           => $request->currently_sick,
                'current_complaint'        => $request->current_complaint,
                'has_allergy'              => $request->has_allergy,
                'allergy_detail'           => $request->allergy_detail,

                'immunization_history'     => $request->immunization_history,
                'sleep_hours'              => $request->sleep_hours,
            ])->save();

            // ============================================================
            // 🆕 2) MIRROR DATA KE mcu_records (SCRIPT TAMBAHAN)
            // ============================================================

            $record = McuRecord::updateOrCreate(
                [
                    'mcu_patient_id'   => $request->mcu_patient_id,
                ],
                [
                    // SET TODAY SEBAGAI examination_date
                    'examination_date' => now()->toDateString(),
                    'user_id'          => auth()->id() ?? 1,

                    // MIRROR FIELD BARU
                    'is_menstruating'          => $request->is_menstruating,
                    'is_pregnant'              => $request->is_pregnant,
                    'pregnancy_age'            => $request->pregnancy_age,
                    'mcu_package_id'           => $request->mcu_package_id,

                    'wears_glasses'            => $request->wears_glasses,
                    'used_drugs'               => $request->used_drugs,

                    'exercises'                => $request->exercises,
                    'exercise_frequency'       => $request->exercise_frequency,
                    'is_smoking'               => $request->is_smoking,
                    'smoking_per_day'          => $request->smoking_per_day,
                    'smoking_level'            => $request->smoking_level,
                    'smoking_type'             => $request->smoking_type,
                    'smoking_since'            => $request->smoking_since,

                    'drinks_coffee'            => $request->drinks_coffee,
                    'coffee_per_day'           => $request->coffee_per_day,
                    'drinks_alcohol'           => $request->drinks_alcohol,
                    'alcohol_per_day'          => $request->alcohol_per_day,
                    'alcohol_since'            => $request->alcohol_since,

                    'was_hospitalized'         => $request->was_hospitalized,
                    'hospitalization_reason'   => $request->hospitalization_reason,
                    'takes_medicine_regularly' => $request->takes_medicine_regularly,
                    'medicine_name'            => $request->medicine_name,
                    'medicine_since'           => $request->medicine_since,

                    'had_surgery'              => $request->had_surgery,
                    'surgery_date'             => $request->surgery_date,
                    'surgery_detail'           => $request->surgery_detail,

                    'family_history_mother'    => $request->family_history_mother,
                    'mother_disease'           => $request->mother_disease,
                    'family_history_father'    => $request->family_history_father,
                    'father_disease'           => $request->father_disease,

                    'currently_sick'           => $request->currently_sick,
                    'current_complaint'        => $request->current_complaint,
                    'has_allergy'              => $request->has_allergy,
                    'allergy_detail'           => $request->allergy_detail,
                    'immunization_history'     => $request->immunization_history,
                    'sleep_hours'              => $request->sleep_hours,
                ]
            );

            return response()->json([
                'status'  => true,
                'message' => 'Riwayat kesehatan berhasil disimpan.',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menyimpan riwayat kesehatan.',
                'error'   => $th->getMessage(),
            ], 500);
        }
    }

    // public function mcuRegisterStepTwo(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'mcu_patient_id'          => 'required|exists:mcu_patients,id',

    //         'is_menstruating'         => 'nullable|in:0,1',
    //         'is_pregnant'             => 'nullable|in:0,1',
    //         'pregnancy_age'           => 'nullable|string|max:50',

    //         'wears_glasses'           => 'nullable|in:0,1',
    //         'used_drugs'              => 'nullable|in:0,1',

    //         'exercises'               => 'nullable|in:0,1',
    //         'exercise_frequency'      => 'nullable|string|max:50',

    //         'is_smoking'              => 'nullable|in:0,1',
    //         'smoking_per_day'         => 'nullable|string|max:50',
    //         'smoking_level'           => 'nullable|string|in:ringan,sedang,berat',
    //         'smoking_type'            => 'nullable|string|max:100',
    //         'smoking_since'           => 'nullable|string|max:100',

    //         'drinks_coffee'           => 'nullable|in:0,1',
    //         'coffee_per_day'          => 'nullable|string|max:50',
    //         'drinks_alcohol'          => 'nullable|in:0,1',
    //         'alcohol_per_day'         => 'nullable|string|max:50',
    //         'alcohol_since'           => 'nullable|string|max:100',

    //         'was_hospitalized'        => 'nullable|in:0,1',
    //         'hospitalization_reason'  => 'nullable|string|max:255',

    //         'takes_medicine_regularly' => 'nullable|in:0,1',
    //         'medicine_name'           => 'nullable|string|max:255',
    //         'medicine_since'          => 'nullable|string|max:100',

    //         'had_surgery'             => 'nullable|in:0,1',
    //         // 'surgery_date'            => 'nullable|string|max:100',
    //         'surgery_date_text'       => 'nullable|string|max:100',
    //         'surgery_detail'          => 'nullable|string|max:255',

    //         'family_history_mother'   => 'nullable|in:0,1',
    //         'mother_disease'          => 'nullable|string|max:255',
    //         'family_history_father'   => 'nullable|in:0,1',
    //         'father_disease'          => 'nullable|string|max:255',

    //         'currently_sick'          => 'nullable|in:0,1',
    //         'current_complaint'       => 'nullable|string|max:255',

    //         'has_allergy'             => 'nullable|in:0,1',
    //         'allergy_detail'          => 'nullable|string|max:255',

    //         'immunization_history'    => 'nullable|string',
    //         'sleep_hours'             => 'nullable|string|max:50',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => $validator->errors()->first(),
    //             'errors'  => $validator->errors(),
    //         ], 422);
    //     }

    //     try {
    //         // upsert: 1 record per patient
    //         $history = McuPatientHistory::firstOrNew([
    //             'mcu_patient_id' => $request->mcu_patient_id
    //         ]);

    //         $history->fill([
    //             'is_menstruating'          => $request->is_menstruating,
    //             'is_pregnant'              => $request->is_pregnant,
    //             'pregnancy_age'            => $request->pregnancy_age,

    //             'wears_glasses'            => $request->wears_glasses,
    //             'used_drugs'               => $request->used_drugs,

    //             'exercises'                => $request->exercises,
    //             'exercise_frequency'       => $request->exercise_frequency,
    //             'is_smoking'               => $request->is_smoking,
    //             'smoking_per_day'          => $request->smoking_per_day,
    //             'smoking_level'            => $request->smoking_level,
    //             'smoking_type'             => $request->smoking_type,
    //             'smoking_since'            => $request->smoking_since,

    //             'drinks_coffee'            => $request->drinks_coffee,
    //             'coffee_per_day'           => $request->coffee_per_day,
    //             'drinks_alcohol'           => $request->drinks_alcohol,
    //             'alcohol_per_day'          => $request->alcohol_per_day,
    //             'alcohol_since'            => $request->alcohol_since,

    //             'was_hospitalized'         => $request->was_hospitalized,
    //             'hospitalization_reason'   => $request->hospitalization_reason,
    //             'takes_medicine_regularly' => $request->takes_medicine_regularly,
    //             'medicine_name'            => $request->medicine_name,
    //             'medicine_since'           => $request->medicine_since,

    //             'had_surgery'              => $request->had_surgery,
    //             // 'surgery_date'             => $request->surgery_date,
    //             'surgery_date_text'        => $request->surgery_date,
    //             'surgery_detail'           => $request->surgery_detail,

    //             'family_history_mother'    => $request->family_history_mother,
    //             'mother_disease'           => $request->mother_disease,
    //             'family_history_father'    => $request->family_history_father,
    //             'father_disease'           => $request->father_disease,

    //             'currently_sick'           => $request->currently_sick,
    //             'current_complaint'        => $request->current_complaint,
    //             'has_allergy'              => $request->has_allergy,
    //             'allergy_detail'           => $request->allergy_detail,
    //             'immunization_history'     => $request->immunization_history,
    //             'sleep_hours'              => $request->sleep_hours,
    //         ])->save();

    //         return response()->json([
    //             'status'  => true,
    //             'message' => 'Riwayat kesehatan berhasil disimpan.',
    //         ]);
    //     } catch (\Throwable $th) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Gagal menyimpan riwayat kesehatan.',
    //             'error'   => $th->getMessage(),
    //         ], 500);
    //     }
    // }

    public function privacyPolicy()
    {
        return view('frontpage.privacy-policy');
    }

    // Helper hari Indonesia
    private function getDayNameIndonesian($carbonDate)
    {
        $daysIndo = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];

        return $daysIndo[$carbonDate->format('l')] ?? $carbonDate->format('l');
    }

    private function generatePatientNumber()
    {
        $prefix = 'MCR/' . now()->format('Ymd') . '/';

        $lastNumber = McuPatient::whereDate('created_at', now())
            ->where('patient_number', 'like', $prefix . '%')
            ->orderBy('patient_number', 'desc')
            ->first();

        if ($lastNumber && preg_match('/\d+$/', $lastNumber->patient_number, $matches)) {
            $newIncrement = str_pad(((int) $matches[0]) + 1, 5, '0', STR_PAD_LEFT);
        } else {
            $newIncrement = '00001';
        }

        return $prefix . $newIncrement;
    }
}
