<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $presentToday = Attendance::whereDate('scanned_at', Carbon::today())->count();
        $lateToday = Attendance::whereDate('scanned_at', Carbon::today())
            ->where('status', 'late')
            ->count();

        $recentActivity = Attendance::with('student')->latest()->take(5)->get();

        return view('dashboard.index', compact('totalStudents', 'presentToday', 'lateToday', 'recentActivity'));
    }
}
