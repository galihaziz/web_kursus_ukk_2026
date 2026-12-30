<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalKursus;
use App\Models\Log;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    // Tampilkan dashboard admin
    public function index(): View
    {
        return view('pages.admin.dashboard', [
            'totalUsers' => User::count(),
            'totalCourses' => Product::count(),
            'activeCourses' => Product::where('status', 'aktif')->count(),
            'totalBatches' => JadwalKursus::count(),
            'openBatches' => JadwalKursus::where('status_jadwal', 'BUKA')->count(),
            'recentActivities' => Log::with('user')->latest('created_at')->take(8)->get(),
        ]);
    }
}
