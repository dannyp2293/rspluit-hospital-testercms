<?php

namespace App\Http\Controllers\AdminPage;

use App\Exports\McuRecordsExport;
use App\Http\Controllers\Controller;
use App\Imports\McuEmployeeImport;
use App\Models\Doctor;
use App\Models\McuExamination;
use App\Models\McuPackage;
use App\Models\McuPatient;
use App\Models\McuPatientHistory;
use App\Models\McuRecord;
use App\Models\McuSummary;
use App\Models\Province;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class McuRecordController extends Controller
{
    public function index()
    {
        return view('adminpage.mcu-record.index');
    }

    public function getData(Request $request)
    {
        $query = McuPatient::with(['mcuPackage', 'company', 'latestRecord']);

        // filter tanggal
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $from = Carbon::parse($request->from_date)->startOfDay();
            $to = Carbon::parse($request->to_date)->endOfDay();
            $query->whereBetween('created_at', [$from, $to]);
        } elseif ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // SEARCH DATATABLE
        if ($request->has('search') && $request->search['value'] !== null) {
            $keyword = $request->search['value'];

            $query->where(function ($q) use ($keyword) {
                $q->where('full_name', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%")
                    ->orWhere('birth_date', 'like', "%{$keyword}%")
                    ->orWhereHas('mcuPackage', function ($qp) use ($keyword) {
                        $qp->where('name', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('company', function ($qc) use ($keyword) {
                        $qc->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        $query->orderBy('created_at', 'desc');

        return DataTables::eloquent($query)
            // 🔍 TAMBAHAN: handle global search dari DataTables
            ->filter(function ($query) use ($request) {
                $search = $request->input('search.value'); // dari DataTables

                if ($search) {
                    $query->where(function ($q) use ($search) {
                        // kolom di tabel mcu_patients
                        $q->where('full_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('birth_date', 'like', "%{$search}%");

                        // kolom dari relasi paket
                        $q->orWhereHas('mcuPackage', function ($qq) use ($search) {
                            $qq->where('name', 'like', "%{$search}%");
                        });

                        // kolom dari relasi company
                        $q->orWhereHas('company', function ($qq) use ($search) {
                            $qq->where('name', 'like', "%{$search}%");
                        });
                    });
                }
            })
            ->addColumn('full_name', fn($row) => $row->full_name ?? '-')
            ->addColumn('phone', fn($row) => $row->phone ?? '-')
            ->addColumn('birth_date', fn($row) => $row->birth_date ? Carbon::parse($row->birth_date)->format('Y-m-d') : '-')
            ->addColumn('package_name', fn($row) => optional($row->mcuPackage)->name ?? '-')
            ->addColumn('company_name', fn($row) => optional($row->company)->name ?? '-')
            ->addColumn('created_at', fn($row) => $row->created_at ? Carbon::parse($row->created_at)->format('Y-m-d H:i') : '-')
            ->addColumn('action', function ($row) {
                $record = $row->latestRecord;
                $hasExam = $record && $record->examination;
                $hasSummary = $record && $record->summary;

                $btn1 = "<button class='btn btn-sm btn-info btn-step1 mb-1' data-id='{$row->id}'>Step 1 : Pemeriksaan Awal</button>";
                $btn2Attr = "";
                $btn2 = "<button class='btn btn-sm btn-success btn-step2' data-id='{$row->id}' {$btn2Attr}>Step 2 : Pemeriksaan Dokter</button>";

                return $btn1 . ' ' . $btn2;
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    // STEP 1: simpan Pemeriksaan Awal
    public function stepOneStore(Request $request)
    {
        $request->validate([
            'mcu_patient_id'   => 'required|exists:mcu_patients,id',
            'examination_date' => 'required|date',
            'weight'           => 'nullable|numeric',
            'height'           => 'nullable|numeric',
            'blood_pressure'   => 'nullable|string|max:50',
            'pulse'            => 'nullable|integer',
            'pulse_rhythm'     => 'nullable|in:regular,irregular',
            'respiration_rate' => 'nullable|integer',
            'bmi'              => 'nullable|numeric',
            'bmi_status'       => 'nullable|string|max:100',
        ]);

        // Update ke MCU Patient History
        McuPatientHistory::updateOrCreate(
            [
                'mcu_patient_id' => $request->mcu_patient_id
            ],
            [
                'is_smoking'           => $request->is_smoking,
                'smoking_level'        => $request->smoking_level,
                'smoking_type'         => $request->smoking_type,
                'smoking_since'        => $request->smoking_since,
                'smoking_per_day'      => $request->smoking_per_day,
                'drinks_alcohol'       => $request->drinks_alcohol,
                'alcohol_per_day'      => $request->alcohol_per_day,
                'alcohol_since'        => $request->alcohol_since,
                'drinks_coffee'       => $request->drinks_coffee,
                'coffee_per_day'      => $request->coffee_per_day,
                'wears_glasses'        => $request->wears_glasses,
                'current_complaint'    => $request->current_complaint,
                'currently_sick'       => $request->current_complaint != null ? 1 : null,
                'sleep_hours'          => $request->sleep_hours,
                'had_surgery'          => $request->surgery_detail != null ? 1 : null,
                'surgery_date_text'    => $request->surgery_date_text,
                'surgery_detail'       => $request->surgery_detail,
                'has_allergy'          => $request->allergy != null ? 1 : null,
                'allergy_detail'        => $request->allergy,
                'immunization_history'  => $request->immunization,
                'exercises'             => $request->exercises,
                'exercise_frequency'    => $request->exercise_frequency,
                'takes_medicine_regularly'    => $request->medicine_name != null ? 1 : null,
                'medicine_name'    => $request->medicine_name,
                'medicine_since'    => $request->medicine_since
            ]
        );

        // 1) Buat record kalau belum ada
        $record = McuRecord::firstOrCreate(
            [
                'mcu_patient_id'   => $request->mcu_patient_id,
                'examination_date' => $request->examination_date,
            ],
            [
                'company_name'  => optional(optional(McuPatient::find($request->mcu_patient_id))->company)->name,
                'user_id'       => Auth::id() ?? 1,
            ]
        );

        $record->complaint               = $request->complaint;
        $record->medical_history         = $request->medical_history;
        $record->immunization            = $request->immunization;
        $record->allergy                 = $request->allergy;
        $record->family_disease_history  = $request->family_disease_history;

        // Female only
        $record->is_menstruating  = $request->is_menstruating;
        $record->is_pregnant      = $request->is_pregnant;
        $record->pregnancy_age    = $request->pregnancy_age;

        // General
        $record->wears_glasses    = $request->wears_glasses;
        $record->used_drugs       = $request->used_drugs;

        // Lifestyle
        $record->exercises            = $request->exercises;
        $record->exercise_frequency   = $request->exercise_frequency;

        $record->is_smoking           = $request->is_smoking;
        $record->smoking_per_day      = $request->smoking_per_day;

        $record->drinks_coffee  = $request->drinks_coffee;
        $record->coffee_per_day       = $request->coffee_per_day;

        $record->drinks_alcohol  = $request->drinks_alcohol;
        $record->alcohol_per_day      = $request->alcohol_per_day;
        $record->alcohol_since   = $request->alcohol_since;

        // Medical history
        $record->was_hospitalized       = $request->was_hospitalized;
        $record->hospitalization_reason = $request->hospitalization_reason;

        $record->takes_medicine_regularly = $request->takes_medicine_regularly;
        $record->medicine_name             = $request->medicine_name;
        $record->medicine_since            = $request->medicine_since;

        $record->had_surgery      = $request->had_surgery;
        $record->surgery_date     = $request->surgery_date_text;
        $record->surgery_detail   = $request->surgery_detail;

        // Family history
        $record->family_history_mother = $request->family_history_mother;
        $record->mother_disease        = $request->mother_disease;

        $record->family_history_father = $request->family_history_father;
        $record->father_disease        = $request->father_disease;

        // Current condition
        $record->currently_sick       = $request->currently_sick;
        $record->current_complaint    = $request->current_complaint;
        $record->complaint            = $request->complaint;
        $record->has_allergy          = $request->has_allergy;
        $record->allergy_detail       = $request->allergy_detail;

        $record->immunization_history = $request->immunization_history;

        // ===============================
        // SIMPAN K3 (WORK ENVIRONMENT)
        // ===============================
        $record->work_environment = [
            'physics'       => $request->input('work_environment.physics'),
            'chemistry'     => $request->input('work_environment.chemistry'),
            'biology'       => $request->input('work_environment.biology'),
            'ergonomic'     => $request->input('work_environment.ergonomic'),
            'psychosocial'  => $request->input('work_environment.psychosocial'),
            'notes'         => $request->input('work_environment.notes'),
        ];


        $record->save();

        // 2) Examination upsert — unchanged
        $exam = McuExamination::updateOrCreate(
            ['mcu_record_id' => $record->id],
            [
                'weight'           => $request->weight,
                'height'           => $request->height,
                'blood_pressure'   => $request->blood_pressure,
                'pulse'            => $request->pulse,
                'pulse_rhythm'     => $request->pulse_rhythm,
                'respiration_rate' => $request->respiration_rate,
                'bmi'              => $request->bmi,
                'bmi_status'       => $request->bmi_status,

                'head'             => $request->head,
                'eyes'             => $request->eyes,
                'tht'              => $request->tht,
                'teeth'            => $request->teeth,
                'neck'             => $request->neck,
                'chest'            => $request->chest,
                'heart'            => $request->heart,
                'lungs'            => $request->lungs,
                'abdomen'          => $request->abdomen,
                'genital'          => $request->genital,
                'extremities'      => $request->extremities,
                'others'           => $request->others,
                'user_id'          => Auth::id() ?? 1,
            ]
        );

        return response()->json([
            'status'    => true,
            'message'   => 'Pemeriksaan awal berhasil disimpan.',
            'record_id' => $record->id,
            'exam_id'   => $exam->id,
        ]);
    }

    // STEP 2: simpan Ringkasan Dokter (dokter)
    // public function stepTwoStore(Request $request)
    // {
    //     $request->validate([
    //         'mcu_patient_id' => 'required|exists:mcu_patients,id',
    //         'doctor_id'      => 'required|exists:doctors,id',
    //         'diagnoses'      => 'nullable|string',
    //         'suggestions'    => 'nullable|string',
    //         'other_suggestion' => 'nullable|string',
    //         'mcu_suggestion_template_id' => 'nullable|string',
    //     ]);

    //     // Ambil record terbaru
    //     $record = McuRecord::where('mcu_patient_id', $request->mcu_patient_id)
    //         ->latest('id')
    //         ->first();

    //     // Log::info('stepTwoStore', ['data pasien' => $record]);

    //     if (!$record || !$record->examination) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Pemeriksaan awal belum dilakukan.',
    //         ], 422);
    //     }

    //     $isOther = $request->mcu_suggestion_template_id === 'OTHER';

    //     // Log::info('isOther', ['isOther' => $isOther]);

    //     $templateId = $isOther
    //         ? null
    //         : $request->mcu_suggestion_template_id;

    //     $summary = McuSummary::updateOrCreate(
    //         ['mcu_record_id' => $record->id],
    //         [
    //             'diagnoses' => $request->diagnoses,
    //             'suggestions' => $isOther ? null : $request->suggestions,
    //             'other_suggestion' => $isOther ? $request->other_suggestion : null,

    //             'doctor_id' => $request->doctor_id,
    //             'summary_date' => now()->toDateString(),
    //             'mcu_suggestion_template_id' => $templateId,
    //             'user_id' => Auth::id() ?? 1,
    //         ]
    //     );

    //     //  Log::info('summary', ['summary' => $summary]);

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Ringkasan dokter berhasil disimpan.',
    //         'summary_id' => $summary->id,
    //     ]);
    // }

    public function stepTwoStore(Request $request)
    {
        $request->validate([
            'mcu_patient_id' => 'required|exists:mcu_patients,id',
            'doctor_id'      => 'required|exists:doctors,id',
            'diagnoses'      => 'nullable|string',
            'suggestions'    => 'nullable|string',
            'other_suggestion' => 'nullable|string',
            'mcu_suggestion_template_id' => 'nullable|string',
        ]);

        $record = McuRecord::where('mcu_patient_id', $request->mcu_patient_id)
            ->latest('id')
            ->first();

        if (!$record || !$record->examination) {
            return response()->json([
                'status' => false,
                'message' => 'Pemeriksaan awal belum dilakukan.',
            ], 422);
        }

        // Normalisasi numeric di server cpanel
        $isOther = $request->mcu_suggestion_template_id === 'OTHER';

        $templateId = (!$isOther && is_numeric($request->mcu_suggestion_template_id))
            ? (int) $request->mcu_suggestion_template_id
            : null;

        $summary = McuSummary::updateOrCreate(
            ['mcu_record_id' => $record->id],
            [
                'diagnoses' => $request->diagnoses,
                'suggestions' => $isOther ? null : $request->suggestions,
                'other_suggestion' => $isOther ? $request->other_suggestion : null,
                'doctor_id' => $request->doctor_id,
                'summary_date' => now()->toDateString(),
                'mcu_suggestion_template_id' => $templateId,
                'user_id' => Auth::id() ?? 1,
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'Ringkasan dokter berhasil disimpan.',
            'summary_id' => $summary->id,
        ]);
    }

    public function latestByPatient($patientId)
    {
        $record  = McuRecord::where('mcu_patient_id', $patientId)
            ->latest('examination_date')
            ->with(['examination', 'summary'])
            ->first();

        $history = McuPatientHistory::where('mcu_patient_id', $patientId)->first();
        // Log::info('patient_history', ['history' => $history]);

        // 🔹 Helper: rakit teks riwayat penyakit keluarga dengan aman
        $buildFamilyHistory = function ($history) {
            if (!$history) {
                return null;
            }

            $hasMother = (bool) $history->family_history_mother;
            $hasFather = (bool) $history->family_history_father;

            if (!$hasMother && !$hasFather) {
                return null;
            }

            $parts = [];

            if ($hasMother) {
                $parts[] = 'Ibu: ' . ($history->mother_disease ?: '-');
            }

            if ($hasFather) {
                $parts[] = 'Ayah: ' . ($history->father_disease ?: '-');
            }

            return implode('; ', $parts);
        };

        $familyHistoryText = $buildFamilyHistory($history);

        // 🟦 CASE 1 — RECORD ADA
        if ($record) {
            return response()->json([
                'record' => [
                    'id'                     => $record->id,
                    'examination_date'       => $record->examination_date,
                    'complaint'              => $record->complaint,
                    'medical_history'        => $record->medical_history,
                    'immunization'           => $record->immunization,
                    'allergy'                => $record->allergy,
                    'medicine_since'         => $record->medicine_since,

                    'family_disease_history' => $record->family_disease_history,

                    'work_environment'       => $record->work_environment,

                    'is_menstruating'        => $record->is_menstruating,
                    'is_pregnant'            => $record->is_pregnant,
                    'pregnancy_age'          => $record->pregnancy_age,

                    'wears_glasses'          => $record->wears_glasses,
                    'used_drugs'             => $record->used_drugs,

                    'exercises'              => $record->exercises,
                    'exercise_frequency'     => $record->exercise_frequency,

                    'is_smoking'             => $record->is_smoking,
                    'smoking_per_day'        => $record->smoking_per_day,

                    'drinks_coffee'          => $record->drinks_coffee,
                    'coffee_per_day'         => $record->coffee_per_day,

                    'drinks_alcohol'         => $record->drinks_alcohol,
                    'alcohol_per_day'        => $record->alcohol_per_day,

                    'was_hospitalized'       => $record->was_hospitalized,
                    'hospitalization_reason' => $record->hospitalization_reason,

                    'takes_medicine_regularly' => $record->takes_medicine_regularly,
                    'medicine_name'          => $record->medicine_name,

                    'had_surgery'            => $record->had_surgery,
                    'surgery_date'           => $record->surgery_date,
                    'surgery_detail'         => $record->surgery_detail,

                    'family_history_mother'  => $record->family_history_mother,
                    'mother_disease'         => $record->mother_disease,
                    'family_history_father'  => $record->family_history_father,
                    'father_disease'         => $record->father_disease,

                    'currently_sick'         => $record->currently_sick,
                    'current_complaint'      => $record->current_complaint,
                    'has_allergy'            => $record->has_allergy,
                    'allergy_detail'         => $record->allergy_detail,

                    'immunization_history'   => $record->immunization_history,
                ],
                'examination' => $record->examination,
                'summary' => $record->summary ? [ /* ... */] : null,
                'history' => $history,
            ]);
        }


        // 🟨 CASE 2 — RECORD BELUM ADA → FALLBACK PURE HISTORY
        // kalau sejarah pun nggak ada sama sekali → balikin semua null
        if (!$history) {
            return response()->json([
                'record' => [
                    'id'                     => null,
                    'examination_date'       => null,
                    'complaint'              => null,
                    'medical_history'        => null,
                    'immunization'           => null,
                    'allergy'                => null,
                    'family_disease_history' => null,

                    'is_menstruating'        => null,
                    'is_pregnant'            => null,
                    'pregnancy_age'          => null,

                    'wears_glasses'          => null,
                    'used_drugs'             => null,

                    'exercises'              => null,
                    'exercise_frequency'     => null,

                    'is_smoking'             => null,
                    'smoking_per_day'        => null,

                    'drinks_coffee'          => null,
                    'coffee_per_day'         => null,

                    'drinks_alcohol'         => null,
                    'alcohol_per_day'        => null,

                    'was_hospitalized'       => null,
                    'hospitalization_reason' => null,

                    'takes_medicine_regularly' => null,
                    'medicine_name'          => null,

                    'had_surgery'            => null,
                    'surgery_date'           => null,
                    'surgery_detail'         => null,

                    'family_history_mother'  => null,
                    'mother_disease'         => null,
                    'family_history_father'  => null,
                    'father_disease'         => null,

                    'currently_sick'         => null,
                    'current_complaint'      => null,
                    'has_allergy'            => null,
                    'allergy_detail'         => null,

                    'immunization_history'   => null,
                ],
                'examination' => null,
                'summary'     => null,
                'history'     => null,
            ]);
        }

        // 🟨 CASE 2b — RECORD NULL TAPI HISTORY ADA
        $familyHistoryText = $buildFamilyHistory($history);

        return response()->json([
            'record' => [
                'id'                     => null,
                'examination_date'       => null,
                'complaint'              => $history->current_complaint ?? null,
                'medical_history'        => $history->hospitalization_reason ?? null,
                'immunization'           => $history->immunization_history ?? null,
                'allergy'                => $history->allergy_detail ?? null,
                'family_disease_history' => $familyHistoryText,

                'is_menstruating'        => $history->is_menstruating ?? null,
                'is_pregnant'            => $history->is_pregnant ?? null,
                'pregnancy_age'          => $history->pregnancy_age ?? null,

                'wears_glasses'          => $history->wears_glasses ?? null,
                'used_drugs'             => $history->used_drugs ?? null,

                'exercises'              => $history->exercises ?? null,
                'exercise_frequency'     => $history->exercise_frequency ?? null,

                // 'is_smoking'             => $history->is_smoking ?? null,
                // 'smoking_per_day'        => $history->smoking_per_day ?? null,
                // 'smoking_level'        => $history->smoking_level ?? null,

                'drinks_coffee'          => $history->drinks_coffee ?? null,
                'coffee_per_day'         => $history->coffee_per_day ?? null,

                'drinks_alcohol'         => $history->drinks_alcohol ?? null,
                'alcohol_per_day'        => $history->alcohol_per_day ?? null,

                'was_hospitalized'       => $history->was_hospitalized ?? null,
                'hospitalization_reason' => $history->hospitalization_reason ?? null,

                'takes_medicine_regularly' => $history->takes_medicine_regularly ?? null,
                'medicine_name'          => $history->medicine_name ?? null,

                'had_surgery'            => $history->had_surgery ?? null,
                'surgery_date'           => $history->surgery_date ?? null,
                'surgery_detail'         => $history->surgery_detail ?? null,

                'family_history_mother'  => $history->family_history_mother ?? null,
                'mother_disease'         => $history->mother_disease ?? null,
                'family_history_father'  => $history->family_history_father ?? null,
                'father_disease'         => $history->father_disease ?? null,

                'currently_sick'         => $history->currently_sick ?? null,
                'current_complaint'      => $history->current_complaint ?? null,
                'has_allergy'            => $history->has_allergy ?? null,
                'allergy_detail'         => $history->allergy_detail ?? null,

                'immunization_history'   => $history->immunization_history ?? null,
            ],
            'examination' => null,
            'summary'     => null,
            'history'     => $history,
        ]);
    }

    public function history($patientId)
    {
        // ============================
        // 1) Ambil semua record Step 1
        // ============================
        $records = McuRecord::where('mcu_patient_id', $patientId)
            ->with([
                'examination',
                'summary.doctor:id,full_name',
                'summary.template:id,name'
            ])
            ->orderBy('examination_date', 'asc')
            ->get();

        // ============================
        // 2) Ambil patient_history (fallback kalau record kosong)
        // ============================
        $patientHistory = McuPatientHistory::where('mcu_patient_id', $patientId)->first();

        // ============================
        // 3) Build Riwayat Penyakit Keluarga (Mother/Father)
        // ============================
        $familyHistoryText = null;
        if ($patientHistory) {
            $parts = [];
            if ($patientHistory->family_history_mother) {
                $parts[] = "Ibu: " . ($patientHistory->mother_disease ?: '-');
            }
            if ($patientHistory->family_history_father) {
                $parts[] = "Ayah: " . ($patientHistory->father_disease ?: '-');
            }
            $familyHistoryText = count($parts) ? implode("; ", $parts) : null;
        }

        // ============================================================
        // 4) Map semua record → patch field kosong dari patient_history
        // ============================================================
        $out = $records->map(function ($r) use ($patientHistory, $familyHistoryText) {

            // Habits & WorkEnv
            $habits = is_string($r->habits) ? json_decode($r->habits, true) : $r->habits;
            $workEnv = is_string($r->work_environment) ? json_decode($r->work_environment, true) : $r->work_environment;

            // ============================
            // PATCH — Sinkronisasi field kosong dgn patient_history
            // ============================
            $complaint = $r->complaint ?: ($patientHistory->current_complaint ?? null);
            $medicalHistory = $r->medical_history ?: ($patientHistory->hospitalization_reason ?? null);
            $immunization = $r->immunization ?: ($patientHistory->immunization_history ?? null);
            $allergy = $r->allergy ?: ($patientHistory->allergy_detail ?? null);

            // Family disease history fallback
            $famText = $r->family_disease_history ?: $familyHistoryText;

            return [
                'id'                => $r->id,
                'examination_date'  => $r->examination_date,

                // =======================
                // Step 1 Record (patched)
                // =======================
                'record' => [
                    'id'                     => $r->id,
                    'examination_date'       => $r->examination_date,
                    'complaint'              => $complaint,
                    'medical_history'        => $medicalHistory,
                    'immunization'           => $immunization,
                    'allergy'                => $allergy,
                    'habits'                 => $habits,
                    'work_environment'       => $workEnv,
                    'family_disease_history' => $famText,
                ],

                // =======================
                // Pemeriksaan Fisik
                // =======================
                'examination' => $r->examination ? [
                    'blood_pressure'   => $r->examination->blood_pressure,
                    'weight'           => $r->examination->weight,
                    'height'           => $r->examination->height,
                    'pulse'            => $r->examination->pulse,
                    'pulse_rhythm'     => $r->examination->pulse_rhythm,
                    'respiration_rate' => $r->examination->respiration_rate,
                    'bmi'              => $r->examination->bmi,
                    'bmi_status'       => $r->examination->bmi_status,
                    'head'             => $r->examination->head,
                    'eyes'             => $r->examination->eyes,
                    'eye_right'        => $r->examination->eye_right,
                    'eye_left'         => $r->examination->eye_left,
                    'color_blind'      => $r->examination->color_blind,
                    'throat'           => $r->examination->throat,
                    'teeth'            => $r->examination->teeth,
                    'neck'             => $r->examination->neck,
                    'chest'            => $r->examination->chest,
                    'heart'            => $r->examination->heart,
                    'lungs'            => $r->examination->lungs,
                    'abdomen'          => $r->examination->abdomen,
                    'genital'          => $r->examination->genital,
                    'extremities'      => $r->examination->extremities,
                    'others'           => $r->examination->others,
                ] : null,

                // =======================
                // Ringkasan Dokter
                // =======================
                'summary' => $r->summary ? [
                    'doctor_id'                  => $r->summary->doctor_id,
                    'doctor_name'                => optional($r->summary->doctor)->full_name,
                    'diagnoses'                  => $r->summary->diagnoses,
                    'suggestions'                => $r->summary->suggestions,
                    'summary_date'               => $r->summary->summary_date,
                    'mcu_suggestion_template_id' => $r->summary->mcu_suggestion_template_id,
                    'template_name'              => optional($r->summary->template)->name,
                ] : null,
            ];
        });

        // ============================
        // 5) Return JSON original
        // ============================
        return response()->json($out);
    }

    // public function history($patientId)
    // {
    //     $records = McuRecord::where('mcu_patient_id', $patientId)
    //         ->with([
    //             'examination',
    //             'summary.doctor:id,full_name',
    //             'summary.template:id,name'
    //         ])
    //         ->orderBy('examination_date', 'asc')
    //         ->get();

    //     $out = $records->map(function ($r) {
    //         $habits = is_string($r->habits) ? json_decode($r->habits, true) : $r->habits;
    //         $workEnv = is_string($r->work_environment) ? json_decode($r->work_environment, true) : $r->work_environment;

    //         return [
    //             'id'                => $r->id,
    //             'examination_date'  => $r->examination_date,
    //             'record' => [
    //                 'id'                     => $r->id,
    //                 'examination_date'       => $r->examination_date,
    //                 'complaint'              => $r->complaint,
    //                 'medical_history'        => $r->medical_history,
    //                 'immunization'           => $r->immunization,
    //                 'allergy'                => $r->allergy,
    //                 'habits'                 => $habits,
    //                 'work_environment'       => $workEnv,
    //                 'family_disease_history' => $r->family_disease_history,
    //             ],
    //             'examination' => $r->examination ? [
    //                 'blood_pressure'   => $r->examination->blood_pressure,
    //                 'weight'           => $r->examination->weight,
    //                 'height'           => $r->examination->height,
    //                 'pulse'            => $r->examination->pulse,
    //                 'pulse_rhythm'     => $r->examination->pulse_rhythm,
    //                 'respiration_rate' => $r->examination->respiration_rate,
    //                 'bmi'              => $r->examination->bmi,
    //                 'bmi_status'       => $r->examination->bmi_status,
    //                 'head'             => $r->examination->head,
    //                 'eyes'             => $r->examination->eyes,
    //                 'eye_right'        => $r->examination->eye_right,
    //                 'eye_left'         => $r->examination->eye_left,
    //                 'color_blind'      => $r->examination->color_blind,
    //                 'throat'           => $r->examination->throat,
    //                 'teeth'            => $r->examination->teeth,
    //                 'neck'             => $r->examination->neck,
    //                 'chest'            => $r->examination->chest,
    //                 'heart'            => $r->examination->heart,
    //                 'lungs'            => $r->examination->lungs,
    //                 'abdomen'          => $r->examination->abdomen,
    //                 'genital'          => $r->examination->genital,
    //                 'extremities'      => $r->examination->extremities,
    //                 'others'           => $r->examination->others,
    //             ] : null,
    //             'summary' => $r->summary ? [
    //                 'doctor_id'                  => $r->summary->doctor_id,
    //                 'doctor_name'                => optional($r->summary->doctor)->full_name,
    //                 'diagnoses'                  => $r->summary->diagnoses,
    //                 'suggestions'                => $r->summary->suggestions,
    //                 'summary_date'               => $r->summary->summary_date,
    //                 'mcu_suggestion_template_id' => $r->summary->mcu_suggestion_template_id,
    //                 'template_name'              => optional($r->summary->template)->name,
    //             ] : null,
    //         ];
    //     });

    //     return response()->json($out);
    // }

    public function stepOnePreview($patientId)
    {
        $record = McuRecord::where('mcu_patient_id', $patientId)
            ->latest('examination_date')
            ->with('examination')
            ->first();

        if (!$record || !$record->examination) {
            return response()->json([
                'html' => '<div class="text-muted small">Belum ada pemeriksaan awal dari perawat.</div>',
            ]);
        }

        $e = $record->examination;

        $html = '
            <div class="row g-2 small">
                <div class="col-6">Tanggal: <strong>' . e($record->examination_date ?? '-') . '</strong></div>
                <div class="col-6">TD: <strong>' . e($e->blood_pressure ?? '-') . '</strong></div>
                <div class="col-6">BB: <strong>' . e($e->weight ?? '-') . '</strong> kg</div>
                <div class="col-6">TB: <strong>' . e($e->height ?? '-') . '</strong> cm</div>
                <div class="col-6">Nadi: <strong>' . e($e->pulse ?? '-') . '</strong> /menit</div>
                <div class="col-6">RR: <strong>' . e($e->respiration_rate ?? '-') . '</strong> /menit</div>
                <div class="col-12">BMI: <strong>' . e($e->bmi ?? '-') . '</strong> (' . e($e->bmi_status ?? '-') . ')</div>
                <div class="col-12 mt-2">
                    <details>
                        <summary class="mb-1">Pemeriksaan Fisik</summary>
                        <div>Kepala: <strong>' . e($e->head ?? '-') . '</strong></div>
                        <div>Mata: <strong>' . e($e->eyes ?? '-') . '</strong> | Kanan: <strong>' . e($e->eye_right ?? '-') . '</strong> | Kiri: <strong>' . e($e->eye_left ?? '-') . '</strong> | Buta Warna: <strong>' . e($e->color_blind ?? '-') . '</strong></div>
                        <div>Tenggorokan: <strong>' . e($e->throat ?? '-') . '</strong></div>
                        <div>Gigi: <strong>' . e($e->teeth ?? '-') . '</strong></div>
                        <div>Leher: <strong>' . e($e->neck ?? '-') . '</strong></div>
                        <div>Dada: <strong>' . e($e->chest ?? '-') . '</strong></div>
                        <div>Jantung: <strong>' . e($e->heart ?? '-') . '</strong></div>
                        <div>Paru: <strong>' . e($e->lungs ?? '-') . '</strong></div>
                        <div>Abdomen: <strong>' . e($e->abdomen ?? '-') . '</strong></div>
                        <div>Genital: <strong>' . e($e->genital ?? '-') . '</strong></div>
                        <div>Ekstremitas: <strong>' . e($e->extremities ?? '-') . '</strong></div>
                        <div>Lain-lain: <strong>' . e($e->others ?? '-') . '</strong></div>
                    </details>
                </div>
            </div>
        ';

        return response()->json(['html' => $html]);
    }

    public function getPatientHealth($id)
    {
        $h = McuPatientHistory::where('mcu_patient_id', $id)->first();

        // Kembalikan object kosong kalau belum ada — biar UI tetap aman
        return response()->json($h ?: (object)[
            'is_menstruating' => null,
            'is_pregnant' => null,
            'pregnancy_age' => null,
            'wears_glasses' => null,
            'used_drugs' => null,
            'exercises' => null,
            'exercise_frequency' => null,
            'is_smoking' => null,
            'smoking_per_day' => null,
            'smoking_level' => null,  // ringan/sedang/berat
            'smoking_type'  => null,  // jenis rokok
            'smoking_since' => null,
            'drinks_coffee' => null,
            'coffee_per_day' => null,
            'drinks_alcohol' => null,
            'alcohol_per_day' => null,
            'alcohol_since' => null,
            'was_hospitalized' => null,
            'hospitalization_reason' => null,
            'takes_medicine_regularly' => null,
            'medicine_name' => null,
            'had_surgery' => null,
            'surgery_date' => null,
            'surgery_detail' => null,
            'family_history_mother' => null,
            'mother_disease' => null,
            'family_history_father' => null,
            'father_disease' => null,
            'currently_sick' => null,
            'current_complaint' => null,
            'has_allergy' => null,
            'allergy_detail' => null,
            'immunization_history' => null,
        ]);
    }

    public function exportPdf($recordId)
    {
        $record = McuRecord::with([
            'patient.company',
            'patient.mcuPackage',
            'package',
            'examination',
            'summary.doctor',
            'doctor',
        ])->findOrFail($recordId);

        $patient = $record->patient;
        $exam    = $record->examination;
        $summary = $record->summary;
        $pkg     = $record->package ?: optional($patient)->mcuPackage;
        $doctor  = $record->doctor ?: optional($summary)->doctor;

        $habits = is_array($record->habits) ? $record->habits : (json_decode($record->habits, true) ?: []);
        $work   = is_array($record->work_environment) ? $record->work_environment : (json_decode($record->work_environment, true) ?: []);

        if (is_array($work)) {
            foreach ($work as $k => $v) {
                $val = strtolower(trim((string)$v));
                if (in_array($val, ['', '-', 'tidak', 'no', '0', 'none', 'null'])) {
                    unset($work[$k]);
                }
            }
        }

        // ========== PATCH: Format Riwayat Penyakit dari table mcu_patient_histories ==========
        $patientHistory = McuPatientHistory::where('mcu_patient_id', $patient->id)->first();

        $riwayatList = [];

        if ($patientHistory && $patientHistory->was_hospitalized == 1 && trim($patientHistory->hospitalization_reason) !== '') {
            $riwayatList[] = "Pernah dirawat: " . trim($patientHistory->hospitalization_reason);
        }

        if ($patientHistory && $patientHistory->takes_medicine_regularly == 1 && trim($patientHistory->medicine_name) !== '') {
            $riwayatList[] = "Obat rutin: " . trim($patientHistory->medicine_name) . ' (' . trim($patientHistory->medicine_since) . ')';
        }

        if ($patientHistory && $patientHistory->had_surgery == 1 && trim($patientHistory->surgery_date_text) !== '') {
            $riwayatList[] = "Operasi: " . trim($patientHistory->surgery_detail) . ' (' . trim($patientHistory->surgery_date_text) . ')';
        }

        if ($patientHistory && $patientHistory->currently_sick == 1 && trim($patientHistory->current_complaint) !== '') {
            $riwayatList[] = "Sakit saat ini: " . trim($patientHistory->current_complaint);
        }

        $medicalHistoryText = implode("\n", $riwayatList);
        // =====================================================================

        $viewData = compact('record', 'patient', 'exam', 'summary', 'pkg', 'doctor', 'habits', 'work', 'medicalHistoryText', 'patientHistory');

        // ====== PERF: PDF cache per record berdasarkan last-updated ======
        $cacheDir = storage_path('app/snappy/pdf');
        if (!is_dir($cacheDir)) @mkdir($cacheDir, 0775, true);

        // gabungkan timestamp perubahan yang relevan
        $stampParts = [
            $record->updated_at,
            optional($patient)->updated_at,
            optional($exam)->updated_at,
            optional($summary)->updated_at,
            optional($doctor)->updated_at,
        ];
        $stampStr = implode('|', array_map(function ($d) {
            return $d ? (is_string($d) ? $d : $d->toDateTimeString()) : 'null';
        }, $stampParts));

        $cacheKey  = 'mcu-' . $record->id . '-' . md5($stampStr);
        $cacheFile = $cacheDir . "/{$cacheKey}.pdf";

        // ===== PATCH: Strong view signature (ikut SEMUA blade terkait agar cache ikut berubah saat blade berubah)
        try {
            $baseDir = resource_path('views/adminpage/mcu-record');
            $viewFiles = [];
            if (is_dir($baseDir)) {
                $rii = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($baseDir));
                foreach ($rii as $f) {
                    if ($f->isFile() && str_ends_with($f->getFilename(), '.blade.php')) {
                        $viewFiles[] = $f->getPathname();
                    }
                }
            }
            // fallback minimal: dua file utama ini tetap dihitung
            $viewFiles[] = resource_path('views/adminpage/mcu-record/pdf.blade.php');
            $viewFiles[] = resource_path('views/adminpage/mcu-record/include/header.blade.php');

            $parts = [];
            foreach (array_unique($viewFiles) as $vf) {
                if (!is_file($vf)) continue;
                $mtime = @filemtime($vf) ?: 0;
                $size  = @filesize($vf) ?: 0;
                $hash  = @md5_file($vf) ?: '';
                $parts[] = $vf . '|' . $mtime . '|' . $size . '|' . $hash;
            }
            $viewSig = md5(implode('||', $parts));
        } catch (\Throwable $e) {
            // fallback aman kalau gagal scan
            $viewMtimeMain   = @filemtime(resource_path('views/adminpage/mcu-record/pdf.blade.php'));
            $viewMtimeHeader = @filemtime(resource_path('views/adminpage/mcu-record/include/header.blade.php'));
            $viewSig = md5(($viewMtimeMain ?: 0) . '|' . ($viewMtimeHeader ?: 0));
        }
        // timpa key & file supaya cache ikut berubah saat blade di-edit
        $cacheKey  = 'mcu-' . $record->id . '-' . md5($stampStr . '|' . $viewSig);
        $cacheFile = $cacheDir . "/{$cacheKey}.pdf";
        // ===== END PATCH

        // ===== PATCH: opsi manual refresh via query (?refresh=1 / ?nocache=1)
        $forceRefresh = request()->boolean('refresh') || request()->boolean('nocache');
        // ===== END PATCH

        // nama file download
        $filename = 'MCU-' . ($patient->full_name ?? 'pasien') . '-' . ($record->examination_date ?? now()->toDateString()) . '.pdf';

        // Jika PDF masih valid, langsung kirim dari cache (instan)
        if (!$forceRefresh && is_file($cacheFile)) {
            // ⬇️ FIX: jangan withHeaders(); pakai argumen header + setEtag/LastModified
            $resp = response()->file($cacheFile, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
                // opsional, aman: biar browser revalidate tiap 60 detik
                'Cache-Control'       => 'public, max-age=60, must-revalidate',
            ]);

            // ETag & Last-Modified biar 304 jalan mulus
            try {
                $etag = md5_file($cacheFile) ?: $cacheKey;
                $resp->setEtag($etag);
                $mtime = @filemtime($cacheFile) ?: time();
                $resp->setLastModified(\Carbon\Carbon::createFromTimestamp($mtime));
                if ($resp->isNotModified(request())) {
                    return $resp;
                }
            } catch (\Throwable $e) {
                // ignore jika environment tidak mendukung
            }

            return $resp;
        }

        // ===== PATCH (opsional): invalidate OPcache untuk file blade ketika ?refresh=1 (berguna di cPanel)
        if ($forceRefresh && function_exists('opcache_invalidate')) {
            foreach (array_unique($viewFiles ?? []) as $vf) {
                if (is_file($vf)) {
                    @opcache_invalidate($vf, /*force*/ true);
                }
            }
        }
        // ===== END PATCH

        // ====== Render body HTML ======
        $html = view('adminpage.mcu-record.pdf', $viewData)->render();
        $html = $this->rewritePublicUrlsToFile($html);

        // ====== RENDER HEADER → cache file berdasarkan isi (biar reusable) ======
        $headerHtml = view('adminpage.mcu-record.include.header')->render();
        $tmpDir = storage_path('app/snappy');
        if (!is_dir($tmpDir)) @mkdir($tmpDir, 0775, true);

        // PERF: cache header dengan hash isi
        $headerHash = md5($headerHtml);
        $headerFile = $tmpDir . "/header-{$headerHash}.html";
        if (!is_file($headerFile)) {
            file_put_contents($headerFile, $headerHtml);
        }
        $headerPath = 'file://' . str_replace('\\', '/', $headerFile);

        // ====== Snappy (wkhtmltopdf 0.12.4) options ======
        $pdf = app('snappy.pdf');
        $pdf->setOption('enable-local-file-access', true);
        $pdf->setOption('allow', public_path());
        $pdf->setOption('encoding', 'utf-8');
        $pdf->setOption('disable-javascript', true);
        $pdf->setOption('load-error-handling', 'ignore');
        // $pdf->setOption('disable-smart-shrinking', true);
        $pdf->setOption('disable-smart-shrinking', false);
        $pdf->setOption('dpi', 96);
        $pdf->setOption('page-size', 'A4');

        // ==== PERF tambahan ringan tanpa ubah layout ====
        $pdf->setOption('image-dpi', 96);      // konsisten dengan dpi di atas
        $pdf->setOption('image-quality', 92);  // cukup tinggi, tapi lebih cepat
        $pdf->setOption('zoom', 1.15);          // hindari perhitungan ulang layout

        // ==== Header (reserve ruang sesuai tinggi header) ====
        // $pdf->setOption('margin-top', 36);
        $pdf->setOption('margin-top', 30);
        $pdf->setOption('header-html', $headerPath);
        $pdf->setOption('header-spacing', 4);

        // ==== Footer ====
        $pdf->setOption('margin-bottom', 20);

        // ====== Generate PDF bytes ======
        $bytes = $pdf->getOutputFromHtml($html);

        // ====== Simpan ke cache biar next time instan ======
        @file_put_contents($cacheFile, $bytes);

        // ===== PATCH: log debug (opsional) biar kelihatan cacheKey aktif di log cPanel/laravel
        try {
            @logger()->info('MCU PDF rendered', ['id' => $record->id, 'cache_key' => $cacheKey]);
        } catch (\Throwable $e) {
        }
        // ===== END PATCH

        return response($bytes, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    public function exportExcel(Request $request)
    {
        \Log::info('EXPORT MCU', [
            'from_date' => $request->from_date,
            'to_date'   => $request->to_date,
        ]);

        $from = $request->from_date;
        $to   = $request->to_date;

        $filename = 'mcu_records_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new McuRecordsExport($from, $to), $filename);
    }

    public function debugCounts()
    {
        $all = McuPatient::count();
        $withRecord = McuPatient::whereHas('latestRecord')->count();
        $withExamDate = McuPatient::whereHas('latestRecord', function ($q) {
            $q->whereNotNull('examination_date');
        })->count();

        return response()->json(compact('all', 'withRecord', 'withExamDate'));
    }

    public function importPage()
    {
        return view('adminpage.mcu-record.import');
    }

    public function importEmployees(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        try {
            Excel::import(new McuEmployeeImport, $request->file('file'));

            return response()->json([
                'status' => true,
                'message' => 'Import MCU Employee berhasil.',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal import.',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    // Ganti src="/..." & href="/..." → file:///.../public/...
    private function rewritePublicUrlsToFile(string $html): string
    {
        $public = 'file://' . str_replace('\\', '/', public_path());
        return preg_replace_callback(
            '#\b(src|href)=(["\'])(/[^"\']*)\2#i',
            fn($m) => $m[1] . '=' . $m[2] . $public . $m[3] . $m[2],
            $html
        );
    }
}
