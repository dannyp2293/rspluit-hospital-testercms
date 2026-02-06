<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\MedicalSpecialty;

class MedicalSpecialtyController extends Controller
{
    public function index()
    {
        if (request()->ajax())
        {
            $medicalSpecialties = MedicalSpecialty::select('id', 'name_id', 'name_en', 'medinfras_service_unit_code')
                            ->orderBy('created_at', 'desc');

            return DataTables::eloquent($medicalSpecialties)
                ->addColumn('action', function ($medicalSpecialty) {
                    return '<a href="'.route("medical-specialties.edit", $medicalSpecialty->id).'" class="btn btn-info btn-sm text-white">
                                Edit
                            </a>
                            <a class="btn btn-danger btn-sm text-white button-delete" data-id="'.$medicalSpecialty->id.'">Delete</a>';
                })
                  ->addColumn('medinfras_service_unit_code', function ($medicalSpecialty){
                    $medinfras_service_unit_code = $medicalSpecialty->medinfras_service_unit_code == "" ? '<< Empty >>' : $medicalSpecialty->medinfras_service_unit_code;
                    return $medinfras_service_unit_code;
                })
                ->addIndexColumn()
            ->rawColumns(['action'])
            ->make();
        }

        return view('adminpage.medical-specialties.index');
    }

    public function create()
    {
        return view('adminpage.medical-specialties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_id' => 'required',
            'name_en' => 'required',
            'medinfras_service_unit_code' => 'required',
        ]);

        MedicalSpecialty::create([
            'name_id' => $request->name_id,
            'name_en' => $request->name_en,
            'medinfras_service_unit_code' => $request->medinfras_service_unit_code
        ]);

        return redirect()->route('medical-specialties.index')->with('success', 'Add medical specialty success!');
    }

    public function edit($id)
    {
        $medicalSpecialty = MedicalSpecialty::find($id);
        return view('adminpage.medical-specialties.edit', ['medicalSpecialty' => $medicalSpecialty]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name_id' => 'required',
            'name_en' => 'required',
            'medinfras_service_unit_code' => 'required',
        ]);

        $medicalSpecialty = MedicalSpecialty::find($id);
        $medicalSpecialty->update([
            'name_id' => $request->name_id,
            'name_en' => $request->name_en,
            'medinfras_service_unit_code' => $request->medinfras_service_unit_code
        ]);

        return redirect()->route('medical-specialties.index')->with('success', 'Update medical specialty success!');
    }

    public function destroy($id)
    {
        $medicalSpecialty = MedicalSpecialty::find($id);
        $medicalSpecialty->delete();

        return redirect()->route('medical-specialties.index')->with('success', 'Delete medical specialty success!');
    }
}
