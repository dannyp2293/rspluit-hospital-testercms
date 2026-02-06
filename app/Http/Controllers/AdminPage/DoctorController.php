<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use App\Models\MedicalSpecialty;
use Illuminate\Support\Facades\Log;

class DoctorController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $doctors = Doctor::select(
                'id',
                'full_name',
                'legal_name',
                'medinfras_doctor_code',
                'medical_specialty_id',
                'photo_path',
                'order_no',
                'is_active'
            );

            return DataTables::eloquent($doctors)
                ->addColumn('action', function ($doctor) {
                    if (!$doctor || !$doctor->id) return '-';

                    return '<a href="' . route("doctors.edit", $doctor->id) . '" class="btn btn-info btn-sm text-white mb-2">
                Edit
            </a>
            <a class="btn btn-danger btn-sm text-white button-delete mb-2" data-id="' . $doctor->id . '">Delete</a>
            <a class="btn btn-primary btn-sm text-white mb-2" data-id="' . $doctor->id . '" id="btn-schedule">Schedule</a>';
                })
                ->addColumn('status', function ($doctor) {
                    $badge = $doctor->is_active == 1 ? 'badge-success' : 'badge-danger';
                    $status = $doctor->is_active == 1 ? 'Publish' : 'Draft';
                    return "<span class=\"badge $badge\">$status</span>";
                })
                ->addIndexColumn()
                ->rawColumns(['action', 'status'])
                ->make();
        }

        return view('adminpage.doctor.index');
    }

    public function create()
    {
        $medicalSpecialities = MedicalSpecialty::select('id', 'name_id')->get();
        return view('adminpage.doctor.create', ['medicalSpecialities' => $medicalSpecialities]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'legal_name' => 'required',
            'medical_specialty_id' => 'required',
            'order_no' => 'required',
            'gender' => 'required|in:male,female'
        ]);

        $image = $request->file('photo_path');

        if ($request->hasFile('photo_path')) {
            if ($image->isValid()) {
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/doctors/';
                $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageFile);
                $imagePath = '/files/doctors/' . $imageFile;
            }
        } else {
            $imagePath = null;
        }

        Doctor::create([
            'full_name' => $request->full_name,
            'legal_name' => $request->legal_name,
            'description' => $request->description,
            'medical_specialty_id' => $request->medical_specialty_id,
            'photo_path' => $imagePath,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'order_no' => $request->order_no,
            'slug' => Str::slug($request->full_name, '-'),
            'profile_detail' => $request->profile_detail,
            'gender' => $request->gender,
            'medinfras_doctor_code' => $request->medinfras_doctor_code,
            'is_available_online_appointment' => $request->has('is_available_online_appointment') ? 1 : 0,
            'created_by' => Auth::user()->id
        ]);

        return redirect()->route('doctors.index')->with('success', 'Doctor added success');
    }

    public function edit($id)
    {
        $doctor = Doctor::find($id);
        $medicalSpecialities = MedicalSpecialty::select('id', 'name_id')->get();
        return view('adminpage.doctor.edit', ['doctor' => $doctor, 'medicalSpecialities' => $medicalSpecialities]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'full_name' => 'required',
            'legal_name' => 'required',
            'medical_specialty_id' => 'required',
            'order_no' => 'required',
            'gender' => 'required|in:male,female'
        ]);

        $doctor = Doctor::find($id);
        $image = $request->file('image');
        $imagePath = $doctor->photo_path; // default: image lama

        if ($request->hasFile('image') && $image->isValid()) {
            // Hapus image lama (jika ada)
            if ($doctor->photo_path && file_exists($_SERVER['DOCUMENT_ROOT'] . $doctor->photo_path)) {
                unlink($_SERVER['DOCUMENT_ROOT'] . $doctor->photo_path);
            }
            $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/doctors/';
            $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageFile);
            $imagePath = '/files/doctors/' . $imageFile;
        } elseif ($request->has('remove_image') && $request->remove_image == 1) {
            if ($doctor->photo_path && file_exists($_SERVER['DOCUMENT_ROOT'] . $doctor->photo_path)) {
                unlink(file_exists($_SERVER['DOCUMENT_ROOT'] . $doctor->photo_path));
            }
            $imagePath = null;
        }

        $isActive = $request->is_active == null ? Doctor::INACTIVE : Doctor::ACTIVE;

        $doctor->update([
            'full_name' => $request->full_name,
            'legal_name' => $request->legal_name,
            'description' => $request->description,
            'medical_specialty_id' => $request->medical_specialty_id,
            'photo_path' => $imagePath,
            'order_no' => $request->order_no,
            'is_active' => $isActive,
            'profile_detail' => $request->profile_detail,
            'gender' => $request->gender,
            'slug' => Str::slug($request->full_name, '-'),
            'medinfras_doctor_code' => $request->medinfras_doctor_code,
            'is_available_online_appointment' => $request->has('is_available_online_appointment') ? 1 : 0,
            'last_updated_by' => Auth::user()->id
        ]);

        return redirect()->route('doctors.index')->with('success', 'Doctor update success');
    }

    public function destroy($id)
    {
        $doctor = Doctor::find($id);
        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', 'Delete image success!');
    }

    public function getSchedule($doctorId)
    {
        $doctorSchedule = DoctorSchedule::with('doctor')
            ->where('doctor_id', $doctorId)
            ->get();

        $doctor = Doctor::find($doctorId); // Ambil data dokter meskipun jadwal kosong

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'Get Schedule Doctor',
            'data' => $doctorSchedule,
            'doctor' => $doctor
        ]);
    }

    public function storeSchedule(Request $request)
    {
        DoctorSchedule::create([
            'doctor_id' => $request->doctor_id,
            'day_of_week' => $request->day_of_week,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_open_ended' => $request->is_open_ended,
            'location' => $request->location,
            'note' => $request->note,
            'is_active' => $request->is_active,
            'medinfras_operational_time_code' => $request->medinfras_operational_time_code,
            'order_no' => $request->order_no,
            'session' => $request->session
        ]);

        return response()->json([
            'status' => 'success',
            'code' => 201,
            'message' => 'Store Schedule Doctor',
        ]);
    }

    public function editSchedule($id)
    {
        $doctorSchedule = DoctorSchedule::select(
            'doctor_id',
            'day_of_week',
            'start_time',
            'end_time',
            'is_open_ended',
            'location',
            'note',
            'is_active',
            'medinfras_operational_time_code',
            'order_no',
            'session',
        )
            ->with('doctor')
            ->where('id', $id)
            ->first();

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'Edit Schedule Doctor',
            'data' => $doctorSchedule
        ]);
    }

    public function updateSchedule(Request $request, $id)
    {
        $doctorSchedule = DoctorSchedule::find($id);
        $doctorSchedule->update([
            'day_of_week' => $request->day_of_week,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_open_ended' => $request->is_open_ended,
            'location' => $request->location,
            'medinfras_operational_time_code' => $request->medinfras_operational_time_code,
            'note' => $request->note,
            'is_active' => $request->is_active,
            'is_active' => $request->is_active,
            'order_no' => $request->order_no,
            'session' => $request->session
        ]);

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'Update Schedule Doctor',
            'data' => $doctorSchedule
        ]);
    }

    public function deleteSchedule($id)
    {
        $doctorSchedule = DoctorSchedule::find($id);

        if (!$doctorSchedule) {
            return response()->json(['error' => ['message' => 'Schedule not found']], 404);
        }

        $doctorSchedule->delete();

        return response()->json([
            'success' => true,
            'message' => 'Delete doctor schedule success'
        ], 200);
    }

    public function uploadImage(Request $request)
    {
        if ($request->hasFile('upload')) {
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;
            $request->file('upload')->move(public_path('files/doctors/profile'), $fileName);
            $url = asset('files/doctors/profile/' . $fileName);

            return response()->json(['fileName' => $fileName, 'uploaded' => 1, 'url' => $url]);
        }

        return response()->json([
            'error' => [
                'message' => 'Upload gagal'
            ]
        ], 400);
    }
}
