<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class SliderController extends Controller
{
    public function index()
    {
        if (request()->ajax())
        {
            $sliders = Slider::select('id', 'path', 'mobile_path', 'title', 'subtitle', 'url_link', 'order_no', 'is_active')
                        ->orderBy('order_no', 'asc');

            return DataTables::eloquent($sliders)
                ->addColumn('action', function ($slider) {
                    return '<a href="'.route("sliders.edit", $slider->id).'" class="btn btn-info btn-sm text-white">
                                Edit
                            </a>
                            <a class="btn btn-danger btn-sm text-white button-delete" data-id="'.$slider->id.'">Delete</a>';
                })
                ->addColumn('status', function ($slider){
                    $badge = $slider->is_active == 1 ? 'badge-success' : 'badge-danger';
                    $status = $slider->is_active == 1 ? 'Publish' : 'Draft';
                    return "<span class=\"badge $badge\">$status</span>";
                })
                ->addColumn('title', function ($slider){
                    $title = $slider->title == "" ? '<< Empty >>' : $slider->title;
                    return $title;
                })
                ->addColumn('subtitle', function ($slider){
                    $subtitle = $slider->subtitle == "" ? '<< Empty >>' : $slider->subtitle;
                    return $subtitle;
                })
                ->addIndexColumn()
            ->rawColumns(['action', 'status'])
            ->make();
        }

        return view('adminpage.slider.index');
    }

    public function create()
    {
        return view('adminpage.slider.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|mimes:jpg,jpeg,png,bmp,tiff',
            'mobile_image' => 'required|mimes:jpg,jpeg,png,bmp,tiff',
            'order_no' => 'numeric|required|unique:sliders',
        ]);

        $image = $request->file('image');

        if ($request->hasFile('image')) {
            if ($image->isValid())
            {
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/sliders/';
                $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageFile);
                $imagePath = '/files/sliders/'.$imageFile;
            }
        } else {
            $imagePath = '/assets/frontpage/img/no-image.png';
        }

        $mobileImage = $request->file('mobile_image');

        if ($request->hasFile('mobile_image')) {
            if ($mobileImage->isValid())
            {
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/sliders/';
                $mobileImageFile = time() . '-' . Str::random(15) . '.' . $mobileImage->getClientOriginalExtension();
                $mobileImage->move($destinationPath, $mobileImageFile);
                $mobileImagePath = '/files/sliders/'.$mobileImageFile;
            }
        } else {
            $mobileImagePath = '/assets/frontpage/img/no-image.png';
        }


        Slider::create([
            'path' => $imagePath,
            'mobile_path' => $mobileImagePath,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'url_link' => $request->url_link,
            'order_no' => $request->order_no,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'created_by' => Auth::user()->id,
            'last_updated_by' => Auth::user()->id
        ]);

        return redirect()->route('sliders.index')->with('success', 'Add new image success!');
    }

    public function edit($id)
    {
        $slider = Slider::find($id);
        return view('adminpage.slider.edit', ['slider' => $slider]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => 'mimes:jpg,jpeg,png,bmp,tiff',
            'mobile_image' => 'mimes:jpg,jpeg,png,bmp,tiff',
            'order_no' => 'numeric|required',
        ]);

        $slider = Slider::find($id);
        $image = $request->file('image');

        if ($request->hasFile('image')) {
            if ($image->isValid() && !is_null($image))
            {
                if (file_exists($_SERVER['DOCUMENT_ROOT'].'/files'.$slider->path)) {
                    unlink($_SERVER['DOCUMENT_ROOT'].'/files'.$slider->path);
                }
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/sliders/';
                $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageFile);
                $imagePath = '/files/sliders/'.$imageFile;
            }
        } else {
            $imagePath = $slider->path;
        }

        $mobileImage = $request->file('mobile_image');

        if ($request->hasFile('mobile_image')) {
            if ($mobileImage->isValid() && !is_null($mobileImage))
            {
                if (file_exists($_SERVER['DOCUMENT_ROOT'].'/files'.$slider->path)) {
                    unlink($_SERVER['DOCUMENT_ROOT'].'/files'.$slider->path);
                }
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/sliders/';
                $mobileImageFile = time() . '-' . Str::random(15) . '.' . $mobileImage->getClientOriginalExtension();
                $mobileImage->move($destinationPath, $mobileImageFile);
                $mobileImagePath = '/files/sliders/'.$mobileImageFile;
            }
        } else {
            $mobileImagePath = $slider->mobile_path;
        }

        $isActive = $request->is_active == null ? Slider::INACTIVE : Slider::ACTIVE;

        $slider->update([
            'path' => $imagePath,
            'mobile_path' => $mobileImagePath,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'url_link' => $request->url_link,
            'order_no' => $request->order_no,
            'is_active' => $isActive,
            'last_updated_by' => Auth::user()->id
        ]);

        return redirect()->route('sliders.index')->with('success', 'Update image success!');
    }

    public function destroy($id)
    {
        $slider = Slider::find($id);
        $slider->delete();

        return redirect()->route('sliders.index')->with('success', 'Delete image success!');
    }
}
