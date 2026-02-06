<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\McuSuggestionTemplate;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class McuSuggestionTemplateController extends Controller
{
    public function index()
    {
        return view('adminpage.mcu-suggestions.index');
    }

    public function data(Request $request)
    {
        if ($request->ajax()) {
            $data = McuSuggestionTemplate::select(['id', 'name', 'description', 'created_at']);

            return DataTables::of($data)
                ->addIndexColumn() // otomatis bikin DT_RowIndex
                ->addColumn('action', function ($row) {

                    $btn  = '<button class="btn btn-info btn-sm text-white btn-edit"
                                data-id="' . $row->id . '"
                                data-name="' . $row->name . '"
                                data-description="' . $row->description . '">
                                <i class="bi bi-pencil"></i> Edit
                             </button> ';
                    $btn .= '<button class="btn btn-sm btn-danger btn-delete"
                                data-id="' . $row->id . '">
                                <i class="bi bi-trash"></i> Delete
                             </button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }


    public function store(Request $request)
    {
        $request->validate([
            'suggest_name' => 'required|string|max:255',
            'Descriptions' => 'nullable|string',
        ]);

        McuSuggestionTemplate::create([
            'name' => $request->suggest_name,
            'description' => $request->Descriptions,
        ]);

        return response()->json(['message' => 'Data berhasil ditambahkan']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'suggest_name' => 'required|string|max:255',
            'Descriptions' => 'nullable|string',
        ]);

        $mcu = McuSuggestionTemplate::findOrFail($id);
        $mcu->update([
            'name' => $request->suggest_name,
            'description' => $request->Descriptions,
        ]);

        return response()->json(['message' => 'Data berhasil diupdate']);
    }

    public function destroy($id)
    {
        $mcu = McuSuggestionTemplate::findOrFail($id);
        $mcu->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }

    public function search(Request $request)
    {
        $q = $request->get('q');

        $data = McuSuggestionTemplate::when($q, function ($query) use ($q) {
            $query->where('name', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%");
        })->limit(20)->get();

        return response()->json(
            $data->map(function ($row) {
                return [
                    'id'          => $row->id,
                    'name'        => $row->name,
                    'description' => $row->description,
                ];
            })
        );
    }
}
