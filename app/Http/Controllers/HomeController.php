<?php

namespace App\Http\Controllers;

use App\Models\DoctorAppointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $from = $request->from_date;
        $to = $request->to_date;

        // ---------------------
        // Chart 1: Appointment per Bulan
        // ---------------------
        $query = DoctorAppointment::select(
            DB::raw('YEAR(visit_date) as tahun'),
            DB::raw('MONTH(visit_date) as bulan_angka'),
            DB::raw('COUNT(*) as total')
        );

        if ($from && $to) {
            $query->whereBetween('visit_date', [$from, $to]);
        }

        $appointments = $query
            ->groupBy(DB::raw('YEAR(visit_date)'), DB::raw('MONTH(visit_date)'))
            ->orderByRaw('YEAR(visit_date), MONTH(visit_date)')
            ->get();

        $labels = $appointments->map(function ($item) {
            return Carbon::createFromDate($item->tahun, $item->bulan_angka, 1)->isoFormat('MMMM YYYY');
        });

        $data = $appointments->pluck('total');

        // ---------------------
        // Chart 2: Top 10 Dokter by Appointment
        // ---------------------
        $doctorQuery = DoctorAppointment::join('doctors', 'doctor_appointments.doctor_id', '=', 'doctors.id')
            ->select('doctors.full_name as doctor_name', DB::raw('COUNT(*) as total'));

        if ($from && $to) {
            $doctorQuery->whereBetween('visit_date', [$from, $to]);
        }

        $doctorCounts = $doctorQuery
            ->groupBy('doctor_name')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        $doctorLabels = $doctorCounts->pluck('doctor_name');
        $doctorData = $doctorCounts->pluck('total');

        // ---------------------
        // Chart 3: Top 10 Medical Specialty by Appointment
        // ---------------------
        $specialtyQuery = DoctorAppointment::join('doctors', 'doctor_appointments.doctor_id', '=', 'doctors.id')
            ->join('medical_specialties', 'doctors.medical_specialty_id', '=', 'medical_specialties.id')
            ->select('medical_specialties.name_id as specialty_name', DB::raw('COUNT(*) as total'));

        if ($from && $to) {
            $specialtyQuery->whereBetween('visit_date', [$from, $to]);
        }

        $specialtyCounts = $specialtyQuery
            ->groupBy('specialty_name')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        $specialtyLabels = $specialtyCounts->pluck('specialty_name');
        $specialtyData = $specialtyCounts->pluck('total');

        return view('adminpage.home-adminpage', [
            'labels' => $labels,
            'data' => $data,
            'from' => $from,
            'to' => $to,
            'doctorLabels' => $doctorLabels,
            'doctorData' => $doctorData,
            'specialtyLabels' => $specialtyLabels,
            'specialtyData' => $specialtyData
        ]);
    }

    public function show()
    {
        // Contoh isi struk (bisa diganti dengan data transaksi asli)
        $struk = "=== TOKO ABC ===\nTanggal : " . date('d/m/Y H:i') . "\nKasir   : Admin\n----------------------\nProduk A 2x Rp10.000\nProduk B 1x Rp5.000\n----------------------\nTotal: Rp25.000\n";

        return view('print-struk', compact('struk'));
    }
}
