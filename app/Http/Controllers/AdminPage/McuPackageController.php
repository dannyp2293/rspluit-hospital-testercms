<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\McuPackage;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class McuPackageController extends Controller
{
    public function index()
    {
        $packages = McuPackage::orderBy('created_at', 'desc')
            ->paginate(10);

        return view('adminpage.mcu-package.index', compact('packages'));
    }

    public function data(Request $request)
    {
        if ($request->ajax()) {
            $data = McuPackage::select([
                'id', 'name', 'description', 'price', 'user_id', 'is_active', 'created_at'
            ]);

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('price', fn($row) => number_format($row->price, 0, ',', '.'))
                ->editColumn('is_active', fn($row) =>
                    $row->is_active
                        ? '<span class="badge bg-success text-white">Active</span>'
                        : '<span class="badge bg-danger text-white">Inactive</span>'
                )
                ->rawColumns(['is_active'])
                ->make(true);
        }
    }

    public function create()
    {
        return view('adminpage.mcu-package.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:225',
            'description' => 'nullable|string',
            'price'       => 'required|numeric',
            'is_active'   => 'required',
        ]);

        McuPackage::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'is_active'   => $request->is_active,
            'user_id'     => auth()->id(), // otomatis ambil dari user yang login
        ]);

        return redirect()
            ->route('mcu-packages.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $mcuPackage = McuPackage::findOrFail($id);

        return view('adminpage.mcu-package.edit', compact('mcuPackage'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'        => 'required|string|max:225',
            'description' => 'nullable|string',
            'price'       => 'required|numeric',
            'is_active'   => 'required',
        ]);

        $mcuPackage = McuPackage::findOrFail($id);

        $mcuPackage->update([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'is_active'   => $request->is_active,
            // jangan update user_id, biarkan tetap yang buat pertama kali
        ]);

        return redirect()
            ->route('mcu-packages.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $mcuPackage = McuPackage::findOrFail($id);
        $mcuPackage->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil dihapus',
        ]);
    }
}
