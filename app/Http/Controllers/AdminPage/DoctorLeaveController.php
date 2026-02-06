<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\DoctorLeave;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DoctorLeaveController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $doctorLeaves = DoctorLeave::select(
                'id',
                'doctor_id',
                'start_date',
                'end_date',
                'description',
                'is_active'
            )
                ->with('doctor')
                ->orderBy('created_at', 'desc');

            return DataTables::eloquent($doctorLeaves)
             ->filter(function ($query) {
                $search = request('search.value'); // dari DataTables

                if ($search) {
                    $query->where(function ($q) use ($search) {

                        // cari di nama dokter (relasi)
                        $q->whereHas('doctor', function ($qq) use ($search) {
                            $qq->where('full_name', 'like', "%{$search}%");
                        })

                        // optional: boleh juga cari di kolom lain
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('start_date', 'like', "%{$search}%")
                        ->orWhere('end_date', 'like', "%{$search}%");
                    });
                }
            })

                ->addColumn('doctor_name', function ($row) {
                    return optional($row->doctor)->full_name ?? '-';
                })
                ->addColumn('action', function ($doctorLeave) {
                    return '<a href="' . route("doctor-leaves.edit", $doctorLeave->id) . '" class="btn btn-info btn-sm text-white">
                                Edit
                            </a>
                            <a class="btn btn-danger btn-sm text-white button-delete" data-id="' . $doctorLeave->id . '">Delete</a>';
                })
                ->addColumn('status', function ($doctorLeave) {
                    $badge = $doctorLeave->is_active == 1 ? 'badge-success' : 'badge-danger';
                    $status = $doctorLeave->is_active == 1 ? 'Publish' : 'Draft';
                    return "<span class=\"badge $badge\">$status</span>";
                })
                ->addIndexColumn()
                ->rawColumns(['action', 'status'])
                ->make();
        }

        return view('adminpage.doctor-leave.index');
    }

    public function create()
    {
        $doctors = Doctor::select('id', 'full_name')->get();
        return view('adminpage.doctor-leave.create', ['doctors' => $doctors]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'description' => 'required',
        ]);

        DoctorLeave::create([
            'doctor_id' => $request->doctor_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'created_by' => Auth::id() ?? null
        ]);

        return redirect()->route('doctor-leaves.index')->with('success', 'Doctor leave added success');
    }

    public function edit($id)
    {
        $doctorLeave = DoctorLeave::find($id);
        $doctors = Doctor::select('id', 'full_name')->get();
        return view('adminpage.doctor-leave.edit', ['doctorLeave' => $doctorLeave, 'doctors' => $doctors]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'doctor_id' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'description' => 'required',
        ]);

        $doctorLeave = DoctorLeave::find($id);
        $doctorLeave->update([
            'doctor_id' => $request->doctor_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'created_by' => Auth::id() ?? null,
            'last_updated_by' => Auth::id() ?? null
        ]);

        return redirect()->route('doctor-leaves.index')->with('success', 'Doctor leave update success');
    }

    public function destroy($id)
    {
        $doctor = DoctorLeave::find($id);
        $doctor->delete();

        return redirect()->route('doctor-leaves.index')->with('success', 'Delete doctor leave success!');
    }
}
