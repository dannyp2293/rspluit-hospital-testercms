<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\NationalHoliday;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class NationalHolidayController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $holidays = NationalHoliday::select('id', 'holiday_date', 'description', 'is_active')
                ->orderBy('created_at', 'desc');

            return DataTables::eloquent($holidays)
                ->addColumn('date', function ($row) {
                    return \Carbon\Carbon::parse($row->holiday_date)->format('d M Y');
                })
                ->addColumn('status', function ($row) {
                    $badge = $row->is_active == 1 ? 'badge-success' : 'badge-danger';
                    $status = $row->is_active == 1 ? 'Publish' : 'Draft';
                    return "<span class=\"badge {$badge}\">{$status}</span>";
                })
                ->addColumn('action', function ($row) {
                    return '
                    <a href="' . route("holidays.edit", $row->id) . '" class="btn btn-info btn-sm text-white">Edit</a>
                    <button class="btn btn-danger btn-sm text-white button-delete" data-id="' . $row->id . '">Delete</button>
                ';
                })
                ->addIndexColumn()
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return view('adminpage.holidays.index');
    }

    public function create()
    {
        return view('adminpage.holidays.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'holiday_date' => 'required|date',
            'description'  => 'required|string|max:255',
            'is_active'    => 'nullable|boolean',
        ]);

        NationalHoliday::create([
            'holiday_date' => $validated['holiday_date'],
            'description'  => $validated['description'],
            'is_active'    => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('holidays.index')
            ->with('success', 'Holiday created successfully.');
    }


    public function edit(NationalHoliday $nationalholiday)
    {
        return view('adminpage.holidays.edit', compact('nationalholiday'));
    }

    public function update(Request $request, $id)
    {
        $nationalholiday = NationalHoliday::findOrFail($id);

        $request->validate([
            'holiday_date' => 'required|date',
            'description' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $nationalholiday->update([
            'holiday_date' => $request->holiday_date,
            'description'  => $request->description,
            'is_active'    => $request->has('is_active'),
        ]);

        return redirect()->route('holidays.index')->with('success', 'Holiday updated successfully.');
    }

    public function destroy(NationalHoliday $nationalholiday)
    {
        $nationalholiday->delete();
        return redirect()->route('holidays.index')->with('success', 'Holiday deleted successfully.');
    }
}
