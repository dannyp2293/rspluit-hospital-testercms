<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ArticleController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $articles = Article::select('id', 'title', 'content', 'image_path', 'is_active')
                        ->orderBy('created_at', 'desc');

            return DataTables::eloquent($articles)
                ->addColumn('action', function ($article) {
                    return '<a href="' . route("articles.edit", $article->id) . '" class="btn btn-info btn-sm text-white">
                            Edit
                        </a>
                        <a class="btn btn-danger btn-sm text-white button-delete" data-id="' . $article->id . '">Delete</a>';
                })
                ->addColumn('status', function ($article) {
                    $badge = $article->is_active == 1 ? 'badge-success' : 'badge-danger';
                    $status = $article->is_active == 1 ? 'Publish' : 'Draft';
                    return "<span class=\"badge $badge\">$status</span>";
                })
                ->addIndexColumn()
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('adminpage.article.index');
    }

    public function create()
    {
        return view('adminpage.article.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'required|mimes:jpg,jpeg,png,bmp,tiff',
        ]);

        $image = $request->file('image');

        if ($request->hasFile('image')) {
            if ($image->isValid()) {
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/articles/';
                $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageFile);
                $imagePath = '/files/articles/' . $imageFile;
            }
        } else {
            $imagePath = '/assets/frontpage/img/no-image.png';
        }

        Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'image_path' => $imagePath,
            'slug' => Str::slug($request->title, '-'),
            'is_active' => $request->has('is_active') ? 1 : 0,
            'created_by' => Auth::user()->id,
            'last_updated_by' => Auth::user()->id
        ]);

        return redirect()->route('articles.index')->with('success', 'Add new article success!');
    }

    public function edit($id)
    {
        $article = Article::find($id);
        return view('adminpage.article.edit', ['article' => $article]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'mimes:jpg,jpeg,png,bmp,tiff',
        ]);

        $article = Article::find($id);

        $image = $request->file('image');

        if ($request->hasFile('image')) {
            if ($image->isValid() && !is_null($image)) {
                if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/files' . $article->image_path)) {
                    unlink($_SERVER['DOCUMENT_ROOT'] . '/files' . $article->image_path);
                }
                $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/files/articles/';
                $imageFile = time() . '-' . Str::random(15) . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageFile);
                $imagePath = '/files/articles/' . $imageFile;
            }
        } else {
            $imagePath = $article->image_path;
        }

        $isActive = $request->is_active == null ? Article::INACTIVE : Article::ACTIVE;

        $article->update([
            'title' => $request->title,
            'content' => $request->content,
            'image_path' => $imagePath,
            'slug' => Str::slug($request->title, '-'),
            'is_active' => $isActive
        ]);

        return redirect()->route('articles.index')->with('success', 'Update article success!');
    }

    public function destroy($id)
    {
        $article = Article::find($id);
        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Delete article success!');
    }

    public function uploadImage(Request $request)
    {
        if ($request->hasFile('upload')) {
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;
            $request->file('upload')->move(public_path('files/articles/media'), $fileName);
            $url = asset('files/articles/media/' . $fileName);

            return response()->json(['fileName' => $fileName, 'uploaded' => 1, 'url' => $url]);
        }

        return response()->json([
            'error' => [
                'message' => 'Upload gagal'
            ]
        ], 400);
    }
}
