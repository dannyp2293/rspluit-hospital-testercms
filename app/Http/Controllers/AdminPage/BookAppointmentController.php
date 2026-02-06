<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\DoctorAppointment;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Http;

class BookAppointmentController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $doctorAppointments = DoctorAppointment::with('doctor')
                ->select(
                    'id',
                    'doctor_id',
                    'patient_name',
                    'birth_date',
                    'phone_number',
                    'email',
                    'visit_date',
                    'status',
                    'visit_hour',
                    'nik',
                    'mrn',
                    'medicalno',
                    'created_at',
                    'payer_type',
                    'medinfras_appointment_no'
                )
                ->orderBy('created_at', 'desc');

            // Filter By Date (optional)
            $from = request('from_date');
            $to = request('to_date');

            if (!empty($from) && !empty($to)) {
                try {
                    $fromDate = Carbon::parse($from)->startOfDay();
                    $toDate = Carbon::parse($to)->endOfDay();
                    $doctorAppointments->whereBetween('visit_date', [$fromDate, $toDate]);
                } catch (\Exception $e) {
                    // abaikan error
                }
            }

            return DataTables::eloquent($doctorAppointments)
                ->addColumn('doctor_name', function ($appointment) {
                    return $appointment->doctor->full_name ?? '-';
                })
                ->addColumn('details', function ($appointment) {
                    return [
                        'nik' => $appointment->nik,
                        'phone_number' => $appointment->phone_number,
                        'email' => $appointment->email,
                        'birth_date' => $appointment->birth_date,
                        'mrn' => $appointment->mrn,
                        'created_at' => $appointment->created_at->format('Y-m-d H:i'),
                        'visit_date' => $appointment->visit_date,
                        'visit_hour' => $appointment->visit_hour,
                        'payer_type' => $appointment->payer_type,
                    ];
                })
                ->addColumn('status', function ($appointment) {
                    $statusOptions = [
                        DoctorAppointment::OPEN => 'Open',
                        DoctorAppointment::PENDING => 'Pending',
                        DoctorAppointment::CLOSE => 'Close',
                    ];
                    $badge = match ($appointment->status) {
                        DoctorAppointment::OPEN => 'badge-success',
                        DoctorAppointment::PENDING => 'badge-warning',
                        DoctorAppointment::CLOSE => 'badge-danger',
                        default => 'badge-secondary'
                    };
                    $html = '<div class="dropdown">
                        <span class="badge ' . $badge . ' dropdown-toggle" data-toggle="dropdown" style="cursor:pointer;">' . ($statusOptions[$appointment->status] ?? '-') . '</span>
                        <div class="dropdown-menu">';
                    foreach ($statusOptions as $key => $label) {
                        $html .= '<a class="dropdown-item update-status" href="#" data-id="' . $appointment->id . '" data-status="' . $key . '">' . $label . '</a>';
                    }
                    $html .= '</div></div>';
                    return $html;
                })
                ->addColumn('medinfras_appointment_no', function ($appointment) {
                    return $appointment->medinfras_appointment_no ?? '-';
                })
                ->editColumn('created_at', fn($row) => $row->created_at ? $row->created_at->format('Y-m-d H:i') : '-')
                ->addColumn('action', function ($appointment) {
                    return '<a href="' . route("book-appointments.edit", $appointment->id) . '" title="Edit"><i class="fas fa-pencil-alt text-primary mr-2"></i></a>
                            <a href="#" class="button-delete" data-id="' . $appointment->id . '" title="Delete"><i class="fas fa-trash-alt text-danger"></i></a>
                            <a href="#" class="send-appointment" data-id="' . $appointment->id . '" data-medinfras_appointment_no="' . $appointment->medinfras_appointment_no . '" title="Kirim ke Medinfras">
                                <i class="la la-paper-plane" style="font-size: 1.5em; color: dodgerblue;"></i>
                            </a>';
                })
                ->addIndexColumn()
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('adminpage.book-appointment.index');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:open,pending,close',
        ]);

        $appointment = DoctorAppointment::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();

        return response()->json(['success' => true]);
    }

    public function edit($id)
    {
        $doctorAppointment = DoctorAppointment::find($id);
        $doctors = Doctor::select('id', 'full_name')->get();
        return view('adminpage.book-appointment.edit', ['doctorAppointment' => $doctorAppointment, 'doctors' => $doctors]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'doctor_id' => 'required',
            'patient_name' => 'required|string|max:255',
            'nik' => 'required|string|max:20',
            'birth_date' => 'required|date',
            'email' => 'nullable|email|max:255',
            'visit_date' => 'required|date',
            'hour' => 'required|string', // hour adalah JSON (label + schedule_id)
        ]);

        $appointment = DoctorAppointment::findOrFail($id);

        // Parse hour JSON (pastikan valid JSON sebelum dipakai)
        $hourData = json_decode($request->input('hour'), true);
        if (!$hourData || !isset($hourData['label']) || !isset($hourData['schedule_id'])) {
            return back()->withErrors(['hour' => 'Jam kunjungan tidak valid.'])->withInput();
        }

        $appointment->doctor_id = $request->doctor_id;
        $appointment->patient_name = $request->patient_name;
        $appointment->nik = $request->nik;
        $appointment->birth_date = $request->birth_date;
        $appointment->email = $request->email;
        $appointment->visit_date = $request->visit_date;
        $appointment->visit_hour = $hourData['label'];
        $appointment->doctor_schedule_id = $hourData['schedule_id'];
        $appointment->medicalno = $request->medicalno === '' ? null : $request->medicalno;

        $appointment->save();
        return redirect()->route('book-appointments.index')->with('success', 'Appointment berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $appointment = DoctorAppointment::find($id);
        if (!$appointment) {
            return redirect()->route('book-appointments.index')->with('error', 'Appointment not found.');
        }
        $appointment->delete();

        return redirect()->route('book-appointments.index')->with('success', 'Delete appointment success!');
    }

    public function getMedicalNo(Request $request)
    {
        $request->validate([
            'nik' => 'required|string',
            'birth_date' => 'required|date'
        ]);

        $baseUrl = env('PLUIT_API_BASE_URL');
        $apiSecretKey = env('PLUIT_API_SECRET_KEY');

        $response = Http::withHeaders([
            'X-API-SECRET' => $apiSecretKey
        ])->post("$baseUrl/appointment/get-patient", [
            'ssn' => $request->nik,
            'date_of_birth' => $request->birth_date
        ]);

        if ($response->ok()) {
            $data = $response->json();
            return response()->json([
                'success' => true,
                'mrn' => $data['data']['mrn'] ?? null,
                'medicalno' => $data['data']['medicalno'] ?? null
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch data from server.'
            ], 500);
        }
    }
}
