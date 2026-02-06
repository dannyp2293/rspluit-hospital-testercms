<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class TestimonialController extends Controller
{
    public function index()
    {
        if (request()->ajax())
        {
            $testimonials = Testimonial::select('id', 'patient_name',
                            'patient_comment', 'diagnose', 'url_link',
                            'order_no', 'is_active')
                        ->orderBy('order_no', 'asc');

            return DataTables::eloquent($testimonials)
                ->addColumn('action', function ($testimonial) {
                    return '<a href="'.route("testimonials.edit", $testimonial->id).'" class="btn btn-info btn-sm text-white">
                                Edit
                            </a>
                            <a class="btn btn-danger btn-sm text-white button-delete" data-id="'.$testimonial->id.'">Delete</a>';
                })
                ->addColumn('status', function ($testimonial){
                    $badge = $testimonial->is_active == 1 ? 'badge-success' : 'badge-danger';
                    $status = $testimonial->is_active == 1 ? 'Publish' : 'Draft';
                    return "<span class=\"badge $badge\">$status</span>";
                })
                ->addIndexColumn()
            ->rawColumns(['action', 'status'])
            ->make();
        }

        return view('adminpage.testimonial.index');
    }

    public function create()
    {
        return view('adminpage.testimonial.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_name' => 'required',
            'patient_comment' => 'required',
            'diagnose' => 'required',
            'order_no' => 'required|unique:testimonials',
        ]);

        $image = $request->file('image');

        if ($request->hasFile('image')) {
            if ($image->isValid())
            {
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/testimonials/';
                $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageFile);
                $imagePath = '/files/testimonials/'.$imageFile;
            }
        } else {
            $imagePath = 'assets/adminpage/img/user-photo.png';
        }

        Testimonial::create([
            'patient_name' => $request->patient_name,
            'patient_img_path' => $imagePath,
            'patient_comment' => $request->patient_comment,
            'diagnose' => $request->diagnose,
            'url_link' => $request->url_link,
            'slug' => Str::slug($request->patient_name, '-'),
            'order_no' => $request->order_no,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'created_by' => Auth::user()->id
        ]);

        return redirect()->route('testimonials.index')->with('success', 'Testimonial added success');
    }

    public function edit($id)
    {
        $testimonial = Testimonial::find($id);
        return view('adminpage.testimonial.edit', ['testimonial' => $testimonial]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'patient_name' => 'required',
            'patient_comment' => 'required',
            'diagnose' => 'required',
            'order_no' => 'required',
        ]);

        $testimonial = Testimonial::find($id);
        $image = $request->file('image');
        $imagePath = $testimonial->patient_img_path; // default: image lama


        if ($request->hasFile('image') && $image->isValid()) {

                // Hapus image lama (jika ada)
                if ($testimonial->patient_img_path && file_exists($_SERVER['DOCUMENT_ROOT'].$testimonial->patient_img_path)) {
                  unlink($_SERVER['DOCUMENT_ROOT'].$testimonial->patient_img_path);
                }

                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/testimonials/';
                $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageFile);
                $imagePath = '/files/testimonials/'.$imageFile;

        } // Case 2: Tidak upload, tapi centang "hapus foto"
        elseif ($request->has('remove_image') && $request->remove_image == 1) {
            if ($testimonial->patient_img_path && file_exists($_SERVER['DOCUMENT_ROOT'].$testimonial->patient_img_path)) {
                unlink(file_exists($_SERVER['DOCUMENT_ROOT'].$testimonial->patient_img_path));
            }
            $imagePath = null;
        }

        $isActive = $request->is_active == null ? Testimonial::INACTIVE : Testimonial::ACTIVE;

        $testimonial->update([
            'patient_name' => $request->patient_name,
            'patient_img_path' => $imagePath,
            'patient_comment' => $request->patient_comment,
            'diagnose' => $request->diagnose,
            'url_link' => $request->url_link,
            'slug' => Str::slug($request->patient_name, '-'),
            'order_no' => $request->order_no,
            'is_active' => $isActive,
            'last_updated_by' => Auth::user()->id
        ]);

        return redirect()->route('testimonials.index')->with('success', 'Update testimonial success!');
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::find($id);
        $testimonial->delete();

        return redirect()->route('testimonials.index')->with('success', 'Delete image success!');
    }

    public function uploadImage(Request $request)
    {
        if ($request->hasFile('upload')) {
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;
            $request->file('upload')->move(public_path('files/testimonial/media'), $fileName);
            $url = asset('files/testimonial/media/' . $fileName);

            return response()->json(['fileName' => $fileName, 'uploaded'=> 1, 'url' => $url]);
        }

        return response()->json([
            'error' => [
                'message' => 'Upload gagal'
            ]
        ], 400);
    }
}
