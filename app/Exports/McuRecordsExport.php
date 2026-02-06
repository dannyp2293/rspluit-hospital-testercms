<?php

namespace App\Exports;

use App\Models\McuPatient;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class McuRecordsExport implements FromView, ShouldAutoSize
{
    protected $from;
    protected $to;

    public function __construct($from = null, $to = null)
    {
        $this->from = $from;
        $this->to   = $to;
    }

    public function view(): View
    {
        // === QUERY SAMA PERSIS DENGAN DATATABLES (basis: mcu_patients) ===
        $query = McuPatient::with([
            'company',
            'mcuPackage',
            'latestRecord.examination',
            'latestRecord.summary.doctor',
            'patientHistory',
        ])->orderBy('created_at', 'desc');

        // === FILTER TANGGAL (SAMA PERSIS) ===
        if ($this->from && $this->to) {
            $query->whereBetween('created_at', [
                Carbon::parse($this->from)->startOfDay(),
                Carbon::parse($this->to)->endOfDay(),
            ]);
        }

        $patients = $query->get();

        return view('adminpage.mcu-record.excel', [
            'patients' => $patients,
            'from'     => $this->from,
            'to'       => $this->to,
        ]);
    }
}
