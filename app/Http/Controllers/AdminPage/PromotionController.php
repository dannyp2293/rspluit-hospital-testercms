<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Promotion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class PromotionController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $promotions = Promotion::select('id', 'path', 'title', 'subtitle', 'url_link', 'order_no', 'is_active', 'start_date', 'end_date',)
                ->orderBy('order_no', 'desc');

            return DataTables::eloquent($promotions)
                ->addColumn('action', function ($promotions) {
                    return '<a href="' . route("promotions.edit", $promotions->id) . '" class="btn btn-info btn-sm text-white">
                                Edit
                            </a>
                            <a class="btn btn-danger btn-sm text-white button-delete" data-id="' . $promotions->id . '">Delete</a>';
                })
                ->addColumn('status', function ($promotions) {
                    $badge = $promotions->is_active == 1 ? 'badge-success' : 'badge-danger';
                    $status = $promotions->is_active == 1 ? 'Publish' : 'Draft';
                    return "<span class=\"badge $badge\">$status</span>";
                })
                ->addIndexColumn()
                ->rawColumns(['action', 'status'])
                ->make();
        }

        return view('adminpage.promotion.index');
    }

    public function create()
    {
        $promotions = Promotion::select('id', 'title')->get();
        return view('adminpage.promotion.create', ['promotions' => $promotions]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'subtitle' => 'required',
            'image' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'url_link' => 'required',
            'order_no' => 'required|unique:promotions',
            'is_active' => 'required',
        ]);

        $image = $request->file('image');

        if ($request->hasFile('image')) {
            if ($image->isValid()) {
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/promotions/';
                $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageFile);
                $imagePath = '/files/promotions/' . $imageFile;
            }
        } else {
            $imagePath = 'assets/adminpage/img/user-photo.png';
        }

        Promotion::create([
            'path' => $imagePath,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'url_link' => $request->url_link,
            'order_no' => $request->order_no,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'slug' => Str::slug($request->title, '-'),
            'created_by' => Auth::user()->id,

        ]);

        return redirect()->route('promotions.index')->with('success', 'Promotion added success');
    }

    public function edit($id) {
        $promotion = Promotion::find($id);
        $promotions = Promotion::select('id', 'title')->get();
        return view('adminpage.promotion.edit', ['promotion' => $promotion, 'promotions' => $promotions]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'subtitle' => 'required',
            'image' => 'nullable|image',
            'start_date' => 'required',
            'end_date' => 'required',
            'url_link' => 'required',
            'is_active' => 'required',
        ]);

        $promotion = Promotion::find($id);

        $image = $request->file('image');

        if ($request->hasFile('image')) {
            if ($image->isValid() && !is_null($image))
            {
                if (file_exists($_SERVER['DOCUMENT_ROOT'].$promotion->path)) {
                    unlink($_SERVER['DOCUMENT_ROOT'].$promotion->path);
                }
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/promotions/';
                $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageFile);
                $imagePath = '/files/promotions/'.$imageFile;
            }
        } else {
            $imagePath = $promotion->path;
        }

        $isActive = $request->is_active == null ? Promotion::INACTIVE : Promotion::ACTIVE;

        $promotion->update([
            'path' => $imagePath,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'url_link' => $request->url_link,
            'order_no' => $request->order_no,
            'is_active' => $isActive,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'slug' => Str::slug($request->title, '-'),
            'last_updated_by'  => Auth::user()->id,
        ]);

        return redirect()->route('promotions.index')->with('success', 'promotion update success');
    }

    public function destroy($id) {
        $promotion = Promotion::find($id);
        $promotion->delete();

        return redirect()->route('promotions.index')->with('success', 'Delete promotions success!');
    }

    public function uploadImage(Request $request)
    {
        if ($request->hasFile('upload')) {
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;
            $request->file('upload')->move(public_path('files/promotions/media'), $fileName);
            $url = asset('files/promotions/media/' . $fileName);

            return response()->json(['fileName' => $fileName, 'uploaded'=> 1, 'url' => $url]);
        }

        return response()->json([
            'error' => [
                'message' => 'Upload gagal'
            ]
        ], 400);
    }
}
