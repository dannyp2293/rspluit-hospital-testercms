<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class LogViewerController extends Controller
{
    protected function parseLog()
    {
        $file = storage_path('logs/laravel.log');

        if (!File::exists($file)) return collect([]);

        $lines = explode("\n", File::get($file));

        $logs = [];
        $current = null;

        foreach ($lines as $line) {
            if (preg_match('/^\[(.*?)\]\s(\w+)\.(\w+):\s(.*)/', $line, $matches)) {
                // Baris baru log
                if ($current) {
                    $logs[] = $current;
                }
                $current = [
                    'time' => $matches[1],
                    'level' => strtolower($matches[3]),
                    'message' => $matches[4],
                    'full' => $line
                ];
            } elseif ($current) {
                // Baris lanjutan (stack trace)
                $current['full'] .= "\n" . $line;
            }
        }

        if ($current) {
            $logs[] = $current;
        }

        return collect($logs)->reverse()->take(200)->values();
    }

    public function index()
    {
        return view('adminpage.log-dashboard.index');
    }

    public function data(Request $request)
    {
        $logs = $this->parseLog();

        // Filter level
        if ($request->filled('level')) {
            $logs = $logs->where('level', strtolower($request->level));
        }

        // Filter tanggal
        if ($request->filled('date')) {
            $logs = $logs->filter(function ($log) use ($request) {
                $logDate = \Carbon\Carbon::parse($log['time'])->format('Y-m-d');
                return $logDate === $request->date;
            })->values();
        }

         if ($request->filled('search')) {
            $logs = $logs->filter(function ($log) use ($request) {
                return stripos($log['message'], $request->search) !== false ||
                    stripos($log['full'], $request->search) !== false;
            });
        }

        // Pagination manual
        $perPage = 20;
        $page = (int) $request->page ?: 1;
        $total = $logs->count();
        $data = $logs->forPage($page, $perPage)->values();

        return response()->json([
            'data' => $data,
            'pagination' => [
                'total' => $total,
                'per_page' => $perPage,
                'current_page' => $page,
                'last_page' => ceil($total / $perPage),
            ]
        ]);
    }

    public function clear()
    {
        File::put(storage_path('logs/laravel.log'), '');
        return response()->json(['success' => true]);
    }

    public function indexApiLogs()
    {
        return view('adminpage.log-dashboard.api');
    }

    /**
     * 🔥 Ambil log dari API eksternal Pluit Hospital API
     */
    public function apiLogs(Request $request)
    {
        $query = [
            'page' => $request->get('page', 1),
            'level' => $request->get('level'),
            'date' => $request->get('date'),
            'search' => $request->get('search'),
        ];

        // \Log::info('API Logs query', $query);

        $response = Http::withHeaders([
            'X-API-SECRET' => env('PLUIT_API_SECRET_KEY'),
        ])->get('https://api.pluit-hospital.com:8443/api/v1/logs/index', $query);

        // \Log::info('API Logs response', $response->json()); // 🔎 dump isi respons

        if ($response->failed()) {
            return response()->json([
                'data' => [],
                'pagination' => [],
                'error' => 'Failed to fetch logs from API',
                'status' => $response->status()
            ], $response->status());
        }

        return response()->json($response->json());
    }
}
