<?php

namespace App\Http\Controllers\AdminPage;

use Illuminate\Http\Request;
use App\Models\PatientQuestion;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class PatientQuestionController extends Controller
{
    public function index()
    {
        return view('adminpage.patient-questions.index');
    }

    public function data(Request $request)
    {
        if ($request->ajax()) {
            $questions = PatientQuestion::orderBy('created_at', 'desc');

            return DataTables::of($questions)
                ->addIndexColumn()
                ->addColumn('checkbox', function ($q) {
                    return '<input type="checkbox" class="update-checkbox" data-id="'.$q->id.'" data-field="questions" '.($q->is_allow_published ? 'checked' : '').'>';
                })
                ->addColumn('allow_by_admin', function ($q) {
                    return '<input type="checkbox" class="update-checkbox" data-id="'.$q->id.'" data-field="allow_by_admin" '.($q->is_allow_publish_by_admin ? 'checked' : '').'>';
                })
                ->editColumn('created_at', function ($q) {
                    return $q->created_at ? Carbon::parse($q->created_at)->format('d-m-Y H:i') : '-';
                })
                ->addColumn('status', function ($q) {
                    if ($q->is_allow_published && $q->is_allow_publish_by_admin) {
                        return '<span class="badge bg-success text-white">Published</span>';
                    }
                    return '<span class="badge bg-secondary text-white">Draft</span>';
                })
                ->rawColumns(['checkbox', 'allow_by_admin', 'status'])
                ->make(true);
        }
    }

    public function updateCheckbox(Request $request)
    {
        // Bulk update (dari Select All)
        if ($request->has('ids')) {
            $column = $request->field === 'questions'
                ? 'is_allow_published'
                : 'is_allow_publish_by_admin';

            PatientQuestion::whereIn('id', $request->ids)
                ->update([$column => $request->checked ? 1 : 0]);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diperbarui (bulk).'
            ]);
        }

        // Single update
        $question = PatientQuestion::findOrFail($request->id);

        if ($request->field === 'questions') {
            $question->is_allow_published = $request->checked ? 1 : 0;
        }
        if ($request->field === 'allow_by_admin') {
            $question->is_allow_publish_by_admin = $request->checked ? 1 : 0;
        }

        $question->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil diperbarui.'
        ]);
    }
}
