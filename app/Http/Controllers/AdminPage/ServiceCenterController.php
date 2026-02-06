<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\ServiceCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ServiceCenterController extends Controller
{
    public function index()
    {
        if (request()->ajax())
        {
            $serviceCenters = ServiceCenter::select('id', 'name', 'order_no', 'is_active')
                        ->orderBy('order_no', 'asc');

            return DataTables::eloquent($serviceCenters)
                ->addColumn('action', function ($serviceCenter) {
                    return '<a href="'.route("service-centers.edit", $serviceCenter->id).'" class="btn btn-info btn-sm text-white">
                                Edit
                            </a>
                            <a class="btn btn-danger btn-sm text-white button-delete" data-id="'.$serviceCenter->id.'">Delete</a>';
                })
                ->addColumn('status', function ($serviceCenter){
                    $badge = $serviceCenter->is_active == 1 ? 'badge-success' : 'badge-danger';
                    $status = $serviceCenter->is_active == 1 ? 'Publish' : 'Draft';
                    return "<span class=\"badge $badge\">$status</span>";
                })
                ->addIndexColumn()
            ->rawColumns(['action', 'status'])
            ->make();
        }

        return view('adminpage.service-center.index');
    }

    public function create()
    {
        return view('adminpage.service-center.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'required|mimes:jpg,jpeg,png,bmp,tiff',
            'notes' => 'required',
            'url_link' => 'required|url',
            'order_no' => 'required|numeric'
        ]);

        $image = $request->file('image');

        if ($request->hasFile('image')) {
            if ($image->isValid())
            {
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/service-centers/';
                $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageFile);
                $imagePath = '/files/service-centers/'.$imageFile;
            }
        } else {
            $imagePath = '/assets/frontpage/img/no-image.png';
        }

        ServiceCenter::create([
            'name' => $request->name,
            'img_path' => $imagePath,
            'notes' => $request->notes,
            'content' => $request->content,
            'url_link' => $request->url_link,
            'order_no' => $request->order_no,
            'slug' => Str::slug($request->name, '-'),
            'is_active' => $request->has('is_active') ? 1 : 0,
            'created_by' => Auth::user()->id
        ]);

        return redirect()->route('service-centers.index')->with('success', 'Service added success!');
    }

    public function edit($id)
    {
        $serviceCenter = ServiceCenter::find($id);
        return view('adminpage.service-center.edit', ['serviceCenter' => $serviceCenter]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'mimes:jpg,jpeg,png,bmp,tiff',
            'notes' => 'required',
            'url_link' => 'required|url',
            'order_no' => 'required|numeric'
        ]);

        $serviceCenter = ServiceCenter::find($id);

        $image = $request->file('image');

        if ($request->hasFile('image')) {
            if ($image->isValid() && !is_null($image))
            {
                if (file_exists($_SERVER['DOCUMENT_ROOT'].'/files'.$serviceCenter->img_path)) {
                    unlink($_SERVER['DOCUMENT_ROOT'].'/files'.$serviceCenter->img_path);
                }
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/service-centers/';
                $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageFile);
                $imagePath = '/files/service-centers/'.$imageFile;
            }
        } else {
            $imagePath = $serviceCenter->img_path;
        }

        $isActive = $request->is_active == null ? ServiceCenter::INACTIVE : ServiceCenter::ACTIVE;

        $serviceCenter->update([
            'name' => $request->name,
            'content' => $request->content,
            'img_path' => $imagePath,
            'notes' => $request->notes,
            'content' => $request->content,
            'url_link' => $request->url_link,
            'order_no' => $request->order_no,
            'slug' => Str::slug($request->name, '-'),
            'is_active' => $isActive,
            'last_updated_by' => Auth::user()->id,
        ]);

        return redirect()->route('service-centers.index')->with('success', 'Update service success!');
    }

    public function destroy($id)
    {
        $slider = ServiceCenter::find($id);
        $slider->delete();

        return redirect()->route('service-centers.index')->with('success', 'Delete service success!');
    }

    public function uploadImage(Request $request)
    {
        if ($request->hasFile('upload')) {
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;
            $request->file('upload')->move(public_path('files/service-centers/media'), $fileName);
            $url = asset('files/service-centers/media/' . $fileName);

            return response()->json(['fileName' => $fileName, 'uploaded'=> 1, 'url' => $url]);
        }

        return response()->json([
            'error' => [
                'message' => 'Upload gagal'
            ]
        ], 400);
    }
}
