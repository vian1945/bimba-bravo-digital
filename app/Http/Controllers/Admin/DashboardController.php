<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Invoice;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Tutor;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $todayIndoDay = match (Carbon::now()->dayOfWeekIso) {
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
            default => 'Senin',
        };

        $totalActiveStudents = Student::where('status', 'active')->count();
        $totalActiveTutors = Tutor::where('is_active', true)->count();
        $pendingEnrollments = Student::where('status', 'pending')->count();
        $schedulesToday = Schedule::where('day_of_week', $todayIndoDay)->where('is_published', true)->count();

        $paidInvoicesCount = Invoice::where('status', 'paid')->count();
        $totalPaidAmount = Invoice::where('status', 'paid')->sum('amount');
        $pendingInvoicesCount = Invoice::whereIn('status', ['unpaid', 'pending'])->count();
        $totalPendingAmount = Invoice::whereIn('status', ['unpaid', 'pending'])->sum('amount');

        // Attendance stats this month
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;
        $totalAttendancesThisMonth = Attendance::whereMonth('date', $thisMonth)->whereYear('date', $thisYear)->count();
        $presentCountThisMonth = Attendance::whereMonth('date', $thisMonth)->whereYear('date', $thisYear)->where('status', 'hadir')->count();
        $attendanceRate = $totalAttendancesThisMonth > 0 ? round(($presentCountThisMonth / $totalAttendancesThisMonth) * 100, 1) : 100;

        // Recent registrations
        $recentStudents = Student::with(['parent', 'program'])->latest()->take(5)->get();

        // Recent invoices
        $recentInvoices = Invoice::with(['user', 'student'])->latest()->take(5)->get();

        // Today's schedule list
        $todaySchedulesList = Schedule::where('day_of_week', $todayIndoDay)
            ->where('is_published', true)
            ->with(['program', 'tutor.user', 'bimbaClass'])
            ->orderBy('start_time')
            ->take(6)
            ->get();

        // Monthly chart data (Last 6 months)
        $months = [];
        $enrollmentChartData = [];
        $revenueChartData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthLabel = $date->translatedFormat('M Y');
            $months[] = $monthLabel;

            $m = $date->month;
            $y = $date->year;

            $enrollmentCount = Student::whereMonth('created_at', $m)->whereYear('created_at', $y)->count();
            $enrollmentChartData[] = $enrollmentCount;

            $revSum = Invoice::where('status', 'paid')
                ->whereMonth('paid_at', $m)
                ->whereYear('paid_at', $y)
                ->sum('amount');
            $revenueChartData[] = (float) $revSum;
        }

        return view('admin.dashboard', compact(
            'totalActiveStudents',
            'totalActiveTutors',
            'pendingEnrollments',
            'schedulesToday',
            'paidInvoicesCount',
            'totalPaidAmount',
            'pendingInvoicesCount',
            'totalPendingAmount',
            'attendanceRate',
            'recentStudents',
            'recentInvoices',
            'todaySchedulesList',
            'todayIndoDay',
            'months',
            'enrollmentChartData',
            'revenueChartData'
        ));
    }
}
