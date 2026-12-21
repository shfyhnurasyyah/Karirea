<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlagiatCek;
use App\Models\PlagiatReferensi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dasbor admin.
     */
    public function index(): View
    {
        try {
            $totalCv = DB::table('cvs')->count();
            $totalPlagiatCek = PlagiatCek::count();
            $totalReferensi = PlagiatReferensi::count();

            $recentPlagiat = PlagiatCek::latest()->take(5)->get();
            $recentCvs = DB::table('cvs')->latest()->take(5)->get();
        } catch (Throwable $exception) {
            Log::error('Failed to load admin dashboard data', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            $totalCv = 0;
            $totalPlagiatCek = 0;
            $totalReferensi = 0;
            $recentPlagiat = collect();
            $recentCvs = collect();
        }

        return view('admin.dashboard', compact(
            'totalCv',
            'totalPlagiatCek',
            'totalReferensi',
            'recentPlagiat',
            'recentCvs'
        ));
    }
}

