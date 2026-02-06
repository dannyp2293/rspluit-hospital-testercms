<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class PartnerController extends Controller
{
    public function index()
    {
        if (request()->ajax())
        {
            $partners = Partner::select('id', 'partner_name', 'partner_image', 'order_no')
                            ->orderBy('created_at', 'desc');

            return DataTables::eloquent($partners)
                ->addColumn('action', function ($partner) {
                    return '<a href="'.route("partners.edit", $partner->id).'" class="btn btn-info btn-sm text-white">
                                Edit
                            </a>
                            <a class="btn btn-danger btn-sm text-white button-delete" data-id="'.$partner->id.'">Delete</a>';
                })
                ->addIndexColumn()
            ->rawColumns(['action', 'status'])
            ->make();
        }

        return view('adminpage.partner.index');
    }

    public function create()
    {
        return view('adminpage.partner.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'partner_name' => 'required',
            'partner_image' => 'required|mimes:jpg,jpeg,png,bmp,tiff,svg',
        ]);

        $image = $request->file('partner_image');

        if ($request->hasFile('partner_image')) {
            if ($image->isValid())
            {
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/partners/';
                $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageFile);
                $imagePath = '/files/partners/'.$imageFile;
            }
        } else {
            $imagePath = '/assets/frontpage/img/no-image.png';
        }

        Partner::create([
            'partner_name' => $request->partner_name,
            'partner_image' => $imagePath,
            'partner_type' => Partner::GUARANTOR,
            'order_no' => $request->order_no,
            'created_by' => Auth::user()->id,
            'last_updated_by' => Auth::user()->id
        ]);

        return redirect()->route('partners.index')->with('success', 'Add new partner success!');
    }

    public function edit($id)
    {
        $partner = Partner::find($id);
        return view('adminpage.partner.edit', ['partner' => $partner]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
          'partner_name' => 'required',
          'partner_image' => 'mimes:jpg,jpeg,png,bmp,tiff,svg',
        ]);

        $partner = Partner::find($id);

        $image = $request->file('partner_image');

        if ($request->hasFile('partner_image')) {
            if ($image->isValid())
            {
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/partners/';
                $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageFile);
                $imagePath = '/files/partners/'.$imageFile;
            }
        } else {
            $imagePath = '/assets/frontpage/img/no-image.png';
        }

        $partner->update([
            'partner_name' => $request->partner_name,
            'partner_image' => $imagePath,
            'partner_type' => 'PENJAMIN',
            'order_no' => $request->order_no,
            'last_updated_by' => Auth::user()->id
        ]);

        return redirect()->route('partners.index')->with('success', 'Update partner success!');
    }

    public function destroy($id)
    {
        $partner = Partner::find($id);
        $partner->delete();

        return redirect()->route('partners.index')->with('success', 'Delete partner success!');
    }
}
