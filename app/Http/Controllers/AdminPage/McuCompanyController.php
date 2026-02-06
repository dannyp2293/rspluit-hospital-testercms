<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class McuCompanyController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $companies = \App\Models\Company::select('id', 'name', 'is_active', 'created_at');
            return datatables()->of($companies)
                ->addIndexColumn()
                ->editColumn('is_active', function ($row) {
                    return $row->is_active
                        ? '<span class="badge bg-success text-white">Active</span>'
                        : '<span class="badge bg-danger text-white">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    return '
                    <a href="' . route('mcu-company.edit', $row->id) . '"
                       class="btn btn-sm btn-primary">Edit</a>
                    <button class="btn btn-sm btn-danger btn-delete"
                            data-id="' . $row->id . '">Delete</button>
                ';
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        return view('adminpage.mcu-company.index');
    }

    public function create()
    {
        return view('adminpage.mcu-company.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        Company::create($request->only('name', 'is_active'));

        return redirect()
            ->route('mcu-company.index')
            ->with('success', 'Data perusahaan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $company = Company::findOrFail($id);

        return view('adminpage.mcu-company.edit', compact('company'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $company = Company::findOrFail($id);
        $company->update($request->only('name', 'is_active'));

        return redirect()
            ->route('mcu-company.index')
            ->with('success', 'Data perusahaan berhasil diupdate');
    }

    public function destroy($id)
    {
        $company = Company::findOrFail($id);
        $company->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data perusahaan berhasil dihapus'
        ]);
    }

    public function data(Request $request)
    {
        $companies = Company::select('id', 'name', 'is_active', 'created_at');
        return DataTables::of($companies)
            ->addIndexColumn()
            ->editColumn('is_active', function ($row) {
                return $row->is_active
                    ? '<span class="badge bg-success text-white ">Active</span>'
                    : '<span class="badge bg-danger text-white">Inactive</span>';
            })
            ->addColumn('action', function ($row) {
                return '
                <a href="' . route('mcu-company.edit', $row->id) . '" class="btn btn-sm btn-primary">Edit</a>
                <button class="btn btn-sm btn-danger btn-delete" data-id="' . $row->id . '">Delete</button>
            ';
            })
            ->rawColumns(['is_active', 'action'])
            ->make(true);
    }
}
